<?php

namespace App\Repositories;

use App\Models\Invoice;
use App\Models\InvoiceDetail;
use App\Models\Transaction;
use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class InvoiceRepository
{
    /**
     * Tạo invoice — chỉ INSERT, không UPDATE (immutable)
     */
    public function create(array $data): Invoice
    {
        return Invoice::create(array_merge($data, [
            'created_at' => now(),
        ]));
    }

    /**
     * Insert nhiều invoice details cùng lúc
     */
    public function insertDetails(array $details): void
    {
        InvoiceDetail::insert($details);
    }

    /**
     * Tạo transaction cho invoice
     */
    public function createTransaction( 
        int $invoiceId,
        string $method,
        string $status
    ): Transaction {
        return Transaction::create([
            'invoice_id'     => $invoiceId,
            'payment_method' => $method,
            'gateway_txn_id' => null,
            'status'         => $status,
            'created_at'     => now(),
        ]);
    }

    /**
     * Lấy invoice theo role:
     * - owner   → tất cả
     * - manager → theo branch_id
     * - staff   → do staff đó tạo
     * - customer→ của customer đó
     */
    public function getByUser(\App\Models\User $user): Collection
    {
        $query = Invoice::with(['transaction', 'invoiceDetails']);

        return match($user->role?->name) {
            'owner'    => $query->latest('created_at')->get(),
            'manager'  => $query->whereHas('invoiceDetails.ticketSeat.showtime.room.branch',
                              fn($q) => $q->where('id', $user->branch_id)
                          )->latest('created_at')->get(),
            'staff'    => $query->where('staff_id', $user->id)
                              ->latest('created_at')->get(),
            default    => $query->where('user_id', $user->id)  // customer
                              ->latest('created_at')->get(),
        };
    }

    /**
     * Lấy hóa đơn của customer đang đăng nhập — có phân trang
     * Sau này mở rộng thêm role manager/staff/owner tại đây
     */
    public function getByCustomer(
        int $userId,
        int $perPage = 10
    ): LengthAwarePaginator {
        return Invoice::where('user_id', $userId)
            ->with([
                'invoiceDetails.ticketSeat.seat.seatTier',
                'invoiceDetails.ticketSeat.showtime.movie',
                'invoiceDetails.ticketSeat.showtime.room.branch',
                'invoiceDetails.service',
                'transaction',
                'voucher',
            ])
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Thống kê tổng quan cho trang profile
     */
    public function getStatsForCustomer(int $userId): array
    {
        $invoices = Invoice::where('user_id', $userId)
            ->with(['invoiceDetails', 'transaction'])
            ->get();

        $paidInvoices = $invoices->filter(
            fn($i) => $i->transaction?->status === 'success'
        );

        // Tổng vé đã mua (số dòng isTicket trong paid invoices)
        $totalTickets = $paidInvoices->sum(
            fn($i) => $i->invoiceDetails->filter(fn($d) => $d->isTicket())->count()
        );

        return [
            'total_orders'  => $invoices->count(),
            'paid_orders'   => $paidInvoices->count(),
            'total_tickets' => $totalTickets,
            'total_spent'   => $paidInvoices->sum('grand_total'),
        ];
    }

    /**
     * Chi tiết 1 hóa đơn — kiểm tra ownership
     */
    public function findForCustomer(int $invoiceId, int $userId): ?Invoice
    {
        return Invoice::where('id', $invoiceId)
            ->where('user_id', $userId)
            ->with([
                'invoiceDetails.ticketSeat.seat.seatTier',
                'invoiceDetails.ticketSeat.showtime.movie',
                'invoiceDetails.ticketSeat.showtime.room.branch',
                'invoiceDetails.service',
                'transaction',
                'voucher',
            ])
            ->first();
    }

    /**
     * 5 hóa đơn gần nhất cho trang profile
     */
    public function getRecentByCustomer(int $userId, int $limit = 5)
    {
        return Invoice::where('user_id', $userId)
            ->with([
                'invoiceDetails.ticketSeat.showtime.movie',
                'transaction',
            ])
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get();
    }

}