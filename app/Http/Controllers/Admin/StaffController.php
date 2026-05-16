<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\CinemaBranch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = User::with(['role', 'branch'])
            ->whereIn('role_id', [Role::MANAGER, Role::STAFF]);

        // Manager chỉ xem staff trong rạp mình, không xem manager khác
        if ($user->isManager()) {
            $query->where('branch_id', $user->branch_id)
                  ->where('role_id', Role::STAFF); // manager không xem manager khác
        }

        // Filter theo role nếu có (dùng cho link Manager trong sidebar owner)
        if ($request->filled('role') && $user->isOwner()) {
            $roleMap = ['manager' => Role::MANAGER, 'staff' => Role::STAFF];
            if (isset($roleMap[$request->role])) {
                $query->where('role_id', $roleMap[$request->role]);
            }
        }

        $staff    = $query->paginate(20)->withQueryString();
        $branches = $user->isOwner() ? CinemaBranch::orderBy('name')->get() : collect();

        return view('admin.staff.index', compact('staff', 'branches'));
    }

    public function create()
    {
        $user     = Auth::user();
        $branches = $user->isOwner()
            ? CinemaBranch::orderBy('name')->get()
            : CinemaBranch::where('id', $user->branch_id)->get();

        // Owner tạo được staff và manager; manager chỉ tạo staff
        $availableRoles = $user->isOwner()
            ? Role::whereIn('id', [Role::MANAGER, Role::STAFF])->get()
            : Role::where('id', Role::STAFF)->get();

        return view('admin.staff.create', compact('branches', 'availableRoles'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name'      => 'required|min:2|max:100',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|min:6',
            'role_id'   => 'required|integer',
            'branch_id' => 'required|exists:cinema_branches,id',
        ]);

        $targetRoleId = (int) $request->role_id;

        // Không được tạo tài khoản có chức vụ cao hơn hoặc bằng mình
        // Manager (role_id=2) không được tạo manager hoặc owner
        if ($user->isManager() && $targetRoleId !== Role::STAFF) {
            abort(403, 'Manager chỉ được tạo tài khoản Staff.');
        }

        // Manager chỉ tạo cho rạp mình
        if ($user->isManager() && (int)$request->branch_id !== $user->branch_id) {
            abort(403, 'Bạn chỉ có thể tạo nhân viên cho rạp của mình.');
        }

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role_id'   => $targetRoleId,
            'branch_id' => $request->branch_id,
        ]);

        return redirect()->route('admin.staff.index')
            ->with('success', 'Tạo tài khoản nhân viên thành công.');
    }

    public function edit(User $user)
    {
        $authUser = Auth::user();
        
        // Authorize the action
        $this->authorizeStaffAction($user, $authUser);
        
        $branches = $authUser->isOwner()
            ? CinemaBranch::orderBy('name')->get()
            : CinemaBranch::where('id', $authUser->branch_id)->get();
        
        // Owner can edit staff and manager; manager can only edit staff
        $availableRoles = $authUser->isOwner()
            ? Role::whereIn('id', [Role::MANAGER, Role::STAFF])->get()
            : Role::where('id', Role::STAFF)->get();
        
        return view('admin.staff.edit', compact('user', 'branches', 'availableRoles'));
    }

    public function update(Request $request, User $user)
    {
        $authUser = Auth::user();
        
        // Authorize the action
        $this->authorizeStaffAction($user, $authUser);
        
        $request->validate([
            'name'      => 'required|min:2|max:100',
            'email'     => 'required|email|unique:users,email,' . $user->id,
            'password'  => 'nullable|min:6',
            'role_id'   => 'required|integer',
            'branch_id' => 'required|exists:cinema_branches,id',
        ]);
        
        $targetRoleId = (int) $request->role_id;
        
        // Manager can only assign to STAFF
        if ($authUser->isManager() && $targetRoleId !== Role::STAFF) {
            abort(403, 'Manager chỉ được gán chức vụ Staff.');
        }
        
        // Cannot assign a role higher than the editor's own role
        if ($targetRoleId < $authUser->role_id) {
            abort(403, 'Bạn không thể gán chức vụ cao hơn chức vụ của bạn.');
        }
        
        // Manager can only assign to their own branch
        if ($authUser->isManager() && (int)$request->branch_id !== $authUser->branch_id) {
            abort(403, 'Bạn chỉ có thể chỉnh sửa nhân viên trong rạp của mình.');
        }
        
        $updateData = [
            'name'      => $request->name,
            'email'     => $request->email,
            'role_id'   => $targetRoleId,
            'branch_id' => $request->branch_id,
        ];
        
        // Only update password if provided
        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }
        
        $user->update($updateData);
        
        return redirect()->route('admin.staff.index')
            ->with('success', 'Cập nhật thông tin nhân viên thành công.');
    }

    public function destroy(User $user)
    {
        $authUser = Auth::user();

        // Manager chỉ xóa staff của rạp mình, không xóa manager khác
        if ($authUser->isManager()) {
            if ($user->role_id !== Role::STAFF || $user->branch_id !== $authUser->branch_id) {
                abort(403);
            }
        }

        // Không ai xóa được owner
        if ($user->isOwner()) {
            abort(403, 'Không thể xóa tài khoản Owner.');
        }

        $user->delete();
        return back()->with('success', 'Đã xóa tài khoản nhân viên.');
    }

    /**
     * Authorize staff action (edit/update)
     * 
     * Rules:
     * - Nobody can edit an Owner account
     * - Manager can only edit Staff within their own branch
     * - Owner can edit both Staff and Manager
     */
    private function authorizeStaffAction(User $user, User $authUser)
    {
        // Nobody can edit an Owner account
        if ($user->isOwner()) {
            abort(403, 'Không thể chỉnh sửa tài khoản Owner.');
        }
        
        // Manager can only edit Staff within their own branch
        if ($authUser->isManager()) {
            if ($user->role_id !== Role::STAFF || $user->branch_id !== $authUser->branch_id) {
                abort(403, 'Bạn chỉ có thể chỉnh sửa Staff trong rạp của mình.');
            }
        }
    }
}