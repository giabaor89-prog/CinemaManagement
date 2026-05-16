<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DailyRevenue;
use App\Models\CinemaBranch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RevenueController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // Theo RoleManager.txt:
        // manager → xem DT của rạp mình | owner → xem toàn hệ thống
        if ($user->isStaff()) {
            abort(403, 'Bạn không có quyền xem doanh thu.');
        }

        $query = DailyRevenue::with('branch')
            ->orderByDesc('date');

        if ($user->isManager()) {
            $query->where('branch_id', $user->branch_id);
        }

        $revenues = $query->paginate(30)->withQueryString();
        $branches = $user->isOwner()
            ? CinemaBranch::orderBy('name')->get()
            : collect();

        // Tổng hợp
        $totalRevenue = $user->isOwner()
            ? CinemaBranch::sum('total_revenue')
            : CinemaBranch::find($user->branch_id)?->total_revenue ?? 0;

        return view('admin.revenue.index', compact('revenues', 'branches', 'totalRevenue'));
    }
}