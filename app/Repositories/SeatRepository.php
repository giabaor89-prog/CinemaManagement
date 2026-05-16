<?php

namespace App\Repositories;

use App\Models\Seat;
use App\Models\TicketSeat;
use Illuminate\Database\Eloquent\Collection;

class SeatRepository
{
    /**
     * Validate seat Ids — check if they can be booked
     * 
     * Strategy (Option B):
     *   1. Load all TicketSeats for this showtime (only booked/held seats exist)
     *   2. For each requested seat: try to INSERT into ticket_seats
     *      - If INSERT succeeds → seat locked
     *      - If UNIQUE constraint fails → seat already taken
     *   3. This happens in CheckoutService's try-catch block
     * 
     * This method validates that all seat_ids exist and belong to the showtime's room
     */
    public function validateSeats(array $seatIds, int $showtimeId): Collection
    {
        // First fetch the showtime to get its room_id
        $showtime = \App\Models\Showtime::find($showtimeId);
        if (!$showtime) {
            return collect();
        }

        // Then fetch seats: must exist and belong to this showtime's room
        return Seat::whereIn('id', $seatIds)
            ->with('seatTier')
            ->where('room_id', $showtime->room_id)
            ->get();
    }

    /**
     * Cập nhật trạng thái các ticket_seat (convert holding → sold)
     */
    public function updateStatus(array $ticketSeatIds, string $status): void
    {
        TicketSeat::whereIn('id', $ticketSeatIds)
            ->update(['status' => $status]);
    }

    /**
     * Build seatIdMap: "ROW-colIdx" => seat_id
     * 
     * Key format khớp với Alpine _makeKey(): `${rowKey}-${colIdx}`
     * colIdx bắt đầu từ 0 = col_number - 1 trong DB
     * 
     * Now returns physical seat IDs (not ticket_seat IDs) because
     * in Option B, ghế trống không có ticket_seat row
     * 
     * VD: seat(row_label='A', col_number=1) → key "A-0" → seat id 15
     */
    public function buildSeatIdMap(int $showtimeId): array
    {
        // Load the showtime's room to get all seats in that room
        $room = \App\Models\Showtime::find($showtimeId)?->room;
        if (!$room) {
            return [];
        }

        return $room->seats()
            ->get()
            ->mapWithKeys(function (Seat $seat): array {
                $key = $seat->row_label . '-' . ($seat->col_number - 1);
                return [$key => $seat->id];
            })
            ->toArray();
    }

    /**
     * Lấy sơ đồ ghế với trạng thái thật từ DB
     * 
     * Cách B strategy:
     *   1. Load tất cả seats của room (template tĩnh)
     *   2. Load ticket_seats của showtime (dynamic, only booked/held)
     *   3. Merge: seat có ticket_seat row → status từ ticket_seat
     *            seat không có → status = 'available'
     *
     * Trả về mảng 2 chiều: ['A' => [...seats], 'B' => [...seats]]
     * Mỗi seat: ['rank', 'type', 'status', 'ticket_seat_id' (nullable)]
     */
    public function getSeatMapByShowtime(int $showtimeId): array
    {
        $showtime = \App\Models\Showtime::find($showtimeId);
        if (!$showtime) {
            return [];
        }

        // Step 1: Load template seats (tĩnh, cache-able)
        $allSeats = $showtime->room->seats()
            ->with(['seatType', 'seatTier'])
            ->get()
            ->sortBy([
                ['row_label', 'asc'],
                ['col_number', 'asc'],
            ]);

        // Step 2: Load booked/held seats for this showtime
        $bookedSeats = $showtime->ticketSeats()
            ->get()
            ->keyBy('seat_id');

        // Step 3: Merge — build map
        $map = [];
        foreach ($allSeats as $seat) {
            $row = $seat->row_label;
            $ticketSeat = $bookedSeats->get($seat->id);

            // Determine status:
            // - If ticket_seat exists → use its status
            // - Else → available
            // - If physical seat broken → broken (blocks booking)
            $status = match (true) {
                $seat->status === 'broken' => 'broken',
                $ticketSeat?->status => $ticketSeat->status,
                default => 'available',
            };

            $map[$row][] = [
                'rank'           => $seat->seat_tier_id,
                'type'           => $seat->seatType->name,
                'status'         => $status,
                'seat_id'        => $seat->id,
                'ticket_seat_id' => $ticketSeat?->id,
                'price'          => $ticketSeat?->price_at_booking ?? null,
            ];
        }

        return $map;
    }

    /**
     * Fetch multiple seats with their relationships
     * Used in CheckoutService to get seat objects for invoice details
     */
    public function getByIds(array $seatIds): Collection
    {
        return Seat::whereIn('id', $seatIds)
            ->with(['seatTier', 'seatType', 'room'])
            ->get();
    }

    /**
     * Lấy danh sách ghế đang occupied (holding/sold) cho showtime
     * Dùng cho polling real-time trên frontend
     * 
     * Trả về: ['seat_ids' => [1, 5, 12, ...], 'occupied_keys' => ['A-0' => 'holding', ...]]
     */
    public function getOccupiedSeats(int $showtimeId): array
    {
        $showtime = \App\Models\Showtime::find($showtimeId);
        if (!$showtime) {
            return ['seat_ids' => [], 'occupied_keys' => []];
        }

        // Load toàn bộ ghế + ticket_seats của showtime
        $allSeats = $showtime->room->seats()->get()->keyBy('id');
        $bookedSeats = $showtime->ticketSeats()
            ->whereIn('status', ['holding', 'sold'])
            ->get();

        // Build output: key format "A-0" (row_label + colIdx)
        $occupiedKeys = [];
        foreach ($bookedSeats as $ticketSeat) {
            $seat = $allSeats->get($ticketSeat->seat_id);
            if ($seat) {
                $key = $seat->row_label . '-' . ($seat->col_number - 1);
                $occupiedKeys[$key] = $ticketSeat->status; // 'holding' or 'sold'
            }
        }

        return [
            'seat_ids' => $bookedSeats->pluck('seat_id')->toArray(),
            'occupied_keys' => $occupiedKeys,
        ];
    }
}