<?php

namespace App\Services;

use App\Models\Voucher;
use Illuminate\Support\Collection;

class PriceCalculationService
{
    /**
     * Tính tổng tiền ghế từ danh sách ticket_seat records
     * 
     * TicketSeat.price_at_booking là giá snapshot lúc user chọn ghế
     */
    public function calculateSeatTotal(Collection $ticketSeats): int
    {
        return $ticketSeats->sum('price_at_booking');
    }

    /**
     * Tính tổng tiền dịch vụ
     */
    public function calculateServiceTotal(array $serviceItems, Collection $services): int
    {
        $total = 0;
        foreach ($serviceItems as $item) {
            $service = $services->get($item['service_id']);
            if ($service) {
                // Service.price là giá hiện tại (updated_at không giới hạn)
                $total += $service->current_price * (int) $item['quantity'];
            }
        }
        return $total;
    }

    /**
     * Tính số tiền giảm từ voucher
     */
    public function calculateVoucherDiscount(?Voucher $voucher, int $subTotal): int
    {
        if (!$voucher || !$voucher->isValid()) {
            return 0;
        }
        return $voucher->calculateDiscount($subTotal);
    }

    /**
     * Tổng hợp: trả về breakdown đầy đủ
     */
    public function breakdown(
        Collection $ticketSeats,
        array $serviceItems,
        Collection $services,
        ?Voucher $voucher
    ): array {
        $seatTotal    = $this->calculateSeatTotal($ticketSeats);
        $serviceTotal = $this->calculateServiceTotal($serviceItems, $services);
        $subTotal     = $seatTotal + $serviceTotal;
        $discount     = $this->calculateVoucherDiscount($voucher, $subTotal);
        $grandTotal   = max(0, $subTotal - $discount);

        return [
            'seat_total'       => $seatTotal,
            'service_total'    => $serviceTotal,
            'sub_total'        => $subTotal,
            'voucher_discount' => $discount,
            'grand_total'      => $grandTotal,
        ];
    }
}