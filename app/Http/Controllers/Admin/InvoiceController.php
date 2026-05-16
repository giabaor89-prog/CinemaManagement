<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = Invoice::with([
            'customer',
            'transaction',
            'branch',
            'invoiceDetails.ticketSeat.showtime.movie',
        ])->latest('created_at');

        // Phân quyền theo RoleManager.txt:
        // owner → tất cả | manager → trong rạp mình | staff → do mình tạo
        if ($user->isManager()) {
            $query->where('branch_id', $user->branch_id);
        } elseif ($user->isStaff()) {
            $query->where('staff_id', $user->id);
        }

        $invoices = $query->paginate(20)->withQueryString();

        return view('admin.invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $user = Auth::user();

        // Kiểm tra quyền xem theo RoleManager.txt
        if ($user->isManager() && $invoice->branch_id !== $user->branch_id) {
            abort(403, 'Bạn không có quyền xem hóa đơn này.');
        }
        if ($user->isStaff() && $invoice->staff_id !== $user->id) {
            abort(403, 'Bạn không có quyền xem hóa đơn này.');
        }

        $invoice->load([
            'customer', 'staff', 'voucher', 'branch',
            'invoiceDetails.ticketSeat.seat.seatTier',
            'invoiceDetails.ticketSeat.showtime.movie',
            'invoiceDetails.ticketSeat.showtime.room.branch',
            'invoiceDetails.service',
            'transaction',
        ]);

        return view('admin.invoices.show', compact('invoice'));
    }

    /**
     * Cập nhật trạng thái thanh toán (chỉ 1 lần) theo RoleManager.txt:
     * pending → success : staff, manager, owner
     * success → refunded : manager, owner
     */
    public function updateStatus(Request $request, Invoice $invoice)
    {
        $user = Auth::user();
        $transaction = $invoice->transaction;

        if (!$transaction) {
            return back()->withErrors(['Hóa đơn này chưa có giao dịch.']);
        }

        $newStatus = $request->input('status');
        $current   = $transaction->status;

        // Kiểm tra quyền theo trạng thái đích
        if ($newStatus === 'success' && !in_array($user->role_id, [
            \App\Models\Role::OWNER,
            \App\Models\Role::MANAGER,
            \App\Models\Role::STAFF,
        ])) {
            abort(403);
        }

        if ($newStatus === 'refunded' && !in_array($user->role_id, [
            \App\Models\Role::OWNER,
            \App\Models\Role::MANAGER,
        ])) {
            abort(403, 'Chỉ Manager hoặc Owner mới có thể hoàn tiền.');
        }

        // Chỉ cho phép chuyển 1 lần: pending→success hoặc success→refunded
        $allowed = [
            'pending' => ['success'],
            'success' => ['refunded'],
        ];

        if (!isset($allowed[$current]) || !in_array($newStatus, $allowed[$current])) {
            return back()->withErrors(['Không thể chuyển từ ' . $current . ' sang ' . $newStatus]);
        }

        $transaction->update([
            'status'     => $newStatus,
            'updated_by' => $user->id,
        ]);

        return back()->with('success', 'Cập nhật trạng thái thành công.');
    }
}