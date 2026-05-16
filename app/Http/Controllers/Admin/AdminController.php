<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\TicketSeat;
use App\Models\Showtime;
use App\Models\WorkSchedule;
use App\Models\CinemaBranch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AdminController extends Controller
{
    /**
     * Dashboard chính của trang quản trị.
     *
     * Dữ liệu được lấy từ DB theo role:
     *   - Owner: toàn hệ thống
     *   - Manager: chi nhánh của mình
     *   - Staff: dữ liệu cá nhân
     */
    public function dashboard()
    {
        $user = Auth::user();
        $today = Carbon::today();
        $startMonth = Carbon::now()->startOfMonth();
        $endMonth = Carbon::now()->endOfMonth();

        // ── HOẶC ĐƠN HÔM NAY ──
        $invoicesToday = Invoice::whereDate('created_at', $today)
            ->with(['customer', 'transaction', 'branch']);
        
        if ($user->isManager()) {
            $invoicesToday->where('branch_id', $user->branch_id);
        } elseif ($user->isStaff()) {
            $invoicesToday->where('staff_id', $user->id);
        }
        
        $invoicesToday = $invoicesToday->latest('created_at')->get();
        $invoicesTodayCount = $invoicesToday->count();

        // ── VÉ BÁN RA HÔM NAY ──
        $ticketsSoldQuery = TicketSeat::with('showtime')
            ->where('status', 'sold')
            ->whereDate('created_at', $today);

        if ($user->isManager()) {
            // Lọc vé trong rạp của manager
            $ticketsSoldQuery->whereHas('showtime.room.branch', 
                fn($q) => $q->where('id', $user->branch_id)
            );
        } elseif ($user->isStaff()) {
            // Staff xem toàn bộ vé bán ra
        }

        $ticketsSoldCount = $ticketsSoldQuery->count();

        // ── DOANH THU (THÁNG NÀY) ──
        $revenueQuery = Invoice::with('transaction')
            ->whereBetween('created_at', [$startMonth, $endMonth])
            ->whereHas('transaction', fn($q) => $q->where('status', 'success'));

        if ($user->isManager()) {
            $revenueQuery->where('branch_id', $user->branch_id);
        } elseif ($user->isStaff()) {
            // Staff không xem doanh thu
            $revenueQuery = null;
        }

        $revenue = $revenueQuery ? $revenueQuery->sum('grand_total') : 0;

        // ── CHI NHÁNH HOẠT ĐỘNG (OWNER ONLY) ──
        $activeBranches = 0;
        if ($user->isOwner()) {
            $activeBranches = CinemaBranch::whereHas('invoices', 
                fn($q) => $q->whereDate('created_at', $today)
            )->count();
        }

        // ── NHÂN VIÊN HÔM NAY (MANAGER+ ONLY) ──
        $staffTodayCount = 0;
        if ($user->isManager() || $user->isOwner()) {
            $staffTodayQuery = WorkSchedule::whereDate('work_date', $today);
            
            if ($user->isManager()) {
                $staffTodayQuery->where('branch_id', $user->branch_id);
            }
            
            $staffTodayCount = $staffTodayQuery->distinct('staff_id')->count('staff_id');
        }

        // ── DOANH THU CA LÀM (STAFF ONLY) ──
        $shiftRevenue = 0;
        if ($user->isStaff()) {
            $workToday = WorkSchedule::where('staff_id', $user->id)
                ->whereDate('work_date', $today)
                ->first();

            if ($workToday) {
                $shiftRevenue = Invoice::where('staff_id', $user->id)
                    ->whereDate('created_at', $today)
                    ->whereHas('transaction', fn($q) => $q->where('status', 'success'))
                    ->sum('grand_total');
            }
        }

        // ── HOẶC ĐƠN GẦN NHẤT (5 MỤC) ──
        $recentInvoices = Invoice::with(['customer', 'transaction', 'branch'])
            ->latest('created_at');

        if ($user->isManager()) {
            $recentInvoices->where('branch_id', $user->branch_id);
        } elseif ($user->isStaff()) {
            $recentInvoices->where('staff_id', $user->id);
        }

        $recentInvoices = $recentInvoices->limit(5)->get();

        // ── SUẤT CHIẾU HÔM NAY (MANAGER+) ──
        $showtoday = null;
        if ($user->isManager() || $user->isOwner()) {
            $showtodayQuery = Showtime::with(['movie', 'room.branch'])
                ->whereDate('start_time', $today);

            if ($user->isManager()) {
                $showtodayQuery->whereHas('room.branch', 
                    fn($q) => $q->where('id', $user->branch_id)
                );
            }

            $showtoday = $showtodayQuery->latest('start_time')->limit(5)->get();
        }

        return view('admin.dashboard', compact(
            'invoicesToday', 'invoicesTodayCount',
            'ticketsSoldCount', 'revenue', 'activeBranches',
            'staffTodayCount', 'shiftRevenue', 'recentInvoices',
            'showtoday'
        ));
    }
}