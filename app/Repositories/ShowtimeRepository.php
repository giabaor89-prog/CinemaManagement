<?php

namespace App\Repositories;

use App\Models\Showtime;
use Illuminate\Support\Facades\DB;

class ShowtimeRepository
{
    /**
     * Lấy showtime đầu tiên của phim để build seatIdMap
     * Chỉ cần phim và phòng — không cần eager load ticket_seats
     * (vì buildSeatIdMap sẽ lấy từ room.seats template)
     */
    public function firstByMovieId(int $movieId): ?Showtime
    {
        return Showtime::where('movie_id', $movieId)
            ->with(['room'])
            ->first();
    }

    /**
     * Lấy tất cả showtimes của phim, group theo branch_id → date
     * Dùng để render lịch chiếu thật trên trang booking
     * Eager load đầy đủ để tính seat count thực trong blade
     */
    public function getByMovieId(int $movieId): \Illuminate\Support\Collection
    {
        return Showtime::where('movie_id', $movieId)
            ->with([
                'room.branch',
                'room.seats',           // để đếm tổng ghế thực
                'ticketSeats',          // để đếm đã bán/holding
            ])
            ->orderBy('start_time')
            ->get()
            ->groupBy([
                fn($s) => $s->room->branch_id,   // level 1: branch
                fn($s) => $s->start_time->format('Y-m-d'), // level 2: date
            ]);
    }

    /**
     * Giảm available_seats sau khi bán vé
     * Được gọi từ CheckoutService khi finalizeTransaction
     * ✅ Validation: Không cho phép giảm xuống dưới 0 (unsigned)
     */
    public function decrementAvailableSeats(int $showtimeId, int $count): void
    {
        // Kiểm tra xem còn đủ ghế không trước khi giảm
        $showtime = DB::table('showtimes')
            ->where('id', $showtimeId)
            ->select('available_seats')
            ->first();

        if (!$showtime) {
            throw new \Exception('Suất chiếu không tồn tại.');
        }

        if ($showtime->available_seats < $count) {
            throw new \Exception(
                "Không đủ ghế trống. Còn lại: {$showtime->available_seats}, yêu cầu: {$count}"
            );
        }

        DB::table('showtimes')
            ->where('id', $showtimeId)
            ->decrement('available_seats', $count);
    }

    /**
     * Tăng available_seats khi hủy vé (không dùng để book mà là hủy)
     */
    public function incrementAvailableSeats(int $showtimeId, int $count): void
    {
        DB::table('showtimes')
            ->where('id', $showtimeId)
            ->increment('available_seats', $count);
    }
}