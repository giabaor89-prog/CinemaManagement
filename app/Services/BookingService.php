<?php

namespace App\Services;

use App\Repositories\SeatRepository;
use App\Repositories\ShowtimeRepository;

class BookingService
{
    public function __construct(
        private readonly SeatRepository     $seatRepo,
        private readonly ShowtimeRepository $showtimeRepo,
    ) {}

    /**
     * Lấy toàn bộ context cần thiết cho trang booking
     * Trả về dữ liệu thật từ DB — không có mock
     */
    public function getBookingContext(int $movieId): array
    {
        $showtime = $this->showtimeRepo->firstByMovieId($movieId);

        if (!$showtime) {
            return [
                'showtimeId' => null,
                'seatIdMap'  => [],
                'seatMap'    => [],
                'showtimes'  => collect(),
            ];
        }

        return [
            // ID suất chiếu thật để gửi lên server khi checkout
            'showtimeId' => $showtime->id,

            // Map "A-0" => 15 để Alpine JS biết DB id khi chọn ghế
            'seatIdMap'  => $this->seatRepo->buildSeatIdMap($showtime->id),

            // Sơ đồ ghế thật — trạng thái available/sold/holding từ DB
            'seatMap'    => $this->seatRepo->getSeatMapByShowtime($showtime->id),

            // Tất cả suất chiếu của phim, group theo ngày
            'showtimes'  => $this->showtimeRepo->getByMovieId($movieId),
        ];
    }
}