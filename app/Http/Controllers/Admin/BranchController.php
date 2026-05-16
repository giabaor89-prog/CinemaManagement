<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CinemaBranch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BranchController extends Controller
{
    // Chỉ owner được quản lý chi nhánh
    public function index()
    {
        if (!Auth::user()->isOwner()) {
            abort(403, 'Chỉ Owner mới có quyền quản lý chi nhánh.');
        }

        $branches = CinemaBranch::withCount(['rooms', 'staff'])->get();
        return view('admin.branches.index', compact('branches'));
    }

    public function create()
    {
        if (!Auth::user()->isOwner()) {
            abort(403);
        }

        return view('admin.branches.create');
    }

    public function store(Request $request)
    {
        if (!Auth::user()->isOwner()) {
            abort(403);
        }

        $request->validate([
            'name'    => 'required|string|max:255',
            'slug'    => 'nullable|string|max:255|unique:cinema_branches,slug',
            'address' => 'nullable|string',
        ]);

        $slug = $request->slug ?: Str::slug($request->name);

        CinemaBranch::create([
            'name'    => $request->name,
            'slug'    => $slug,
            'address' => $request->address,
        ]);

        return redirect()->route('admin.branches.index')
            ->with('success', 'Thêm chi nhánh thành công.');
    }

    public function edit(CinemaBranch $branch)
    {
        if (!Auth::user()->isOwner()) {
            abort(403);
        }

        return view('admin.branches.edit', compact('branch'));
    }

    public function update(Request $request, CinemaBranch $branch)
    {
        if (!Auth::user()->isOwner()) {
            abort(403);
        }

        $request->validate([
            'name'    => 'required|string|max:255',
            'slug'    => 'nullable|string|max:255|unique:cinema_branches,slug,' . $branch->id,
            'address' => 'nullable|string',
        ]);

        $slug = $request->slug ?: Str::slug($request->name);

        $branch->update([
            'name'    => $request->name,
            'slug'    => $slug,
            'address' => $request->address,
        ]);

        return redirect()->route('admin.branches.index')
            ->with('success', 'Cập nhật chi nhánh thành công.');
    }
}