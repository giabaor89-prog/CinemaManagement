<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    /**
     * Quyền xem hóa đơn theo role
     */
    public function view(User $user, Invoice $invoice): bool
    {
        return match($user->role?->name) {
            'owner'   => true,
            'manager' => $this->isInUserBranch($user, $invoice),
            'staff'   => $invoice->staff_id === $user->id,
            default   => $invoice->user_id === $user->id,  // customer
        };
    }

    /**
     * Chỉ owner/manager/staff mới được đổi trạng thái
     * Customer không có quyền này
     */
    public function updateStatus(User $user, Invoice $invoice): bool
    {
        return in_array($user->role?->name, ['owner', 'manager', 'staff']);
    }

    /**
     * Không ai được sửa nội dung hóa đơn
     */
    public function update(User $user, Invoice $invoice): bool
    {
        return false;
    }

    /**
     * Không ai được xóa hóa đơn
     */
    public function delete(User $user, Invoice $invoice): bool
    {
        return false;
    }

    private function isInUserBranch(User $user, Invoice $invoice): bool
    {
        // Kiểm tra invoice thuộc branch của manager
        return $invoice->invoiceDetails()
            ->whereHas('ticketSeat.showtime.room.branch',
                fn($q) => $q->where('id', $user->branch_id)
            )->exists();
    }
}