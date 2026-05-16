<?php

namespace App\Http\Controllers;

use App\Repositories\MovieRepository;
use App\Services\BookingService;
use App\Services\ServiceManager;
use App\Models\Movie;

class MovieController extends Controller
{
    public function __construct(
        private readonly MovieRepository $movieRepo,
        private readonly BookingService  $bookingService,
        private readonly ServiceManager  $serviceManager,
    ) {}

    // ════════════════════════════════════════════════════════
    // CHI TIẾT PHIM
    // ════════════════════════════════════════════════════════
    public function show(string $slug)
    {
        $movie = $this->movieRepo->findBySlug($slug);
        $movie = $movie->formatForView();

        return view('movies.show', compact('movie'));
    }

    // ════════════════════════════════════════════════════════
    // TRANG ĐẶT VÉ
    // ════════════════════════════════════════════════════════
    public function booking(string $slug)
    {
        $movie   = $this->movieRepo->findBySlug($slug);
        $movie   = $movie->formatForView();

        $context = $this->bookingService->getBookingContext($movie['id']);

        // Pricing: base_price từ showtime đầu tiên + multipliers từ seat_tiers DB
        $pricing = $this->buildPricing($movie['id']);

        // Branches: từ DB thật
        $branches = \App\Models\CinemaBranch::orderBy('name')->get();

        // Services: dịch vụ khả dụng từ ServiceManager
        $services = $this->serviceManager->getAvailableServices();

        return view('movies.booking', [
            'movie'      => $movie,
            'showtimeId' => $context['showtimeId'],
            'seatIdMap'  => $context['seatIdMap'],
            'seatMap'    => $context['seatMap'],
            'showtimes'  => $context['showtimes'],
            'branches'   => $branches,
            'pricing'    => $pricing,
            'services'   => $services,
        ]);
    }

    // ════════════════════════════════════════════════════════
    // PRIVATE HELPERS
    // ════════════════════════════════════════════════════════

    /**
     * Tách YouTube video ID từ URL đầy đủ
     * Hỗ trợ: youtube.com/watch?v=ID và youtu.be/ID
     */
    private function extractYoutubeId(?string $url): ?string
    {
        if (!$url) return null;

        // Format: youtube.com/watch?v=XYZ
        parse_str(parse_url($url, PHP_URL_QUERY) ?? '', $params);
        if (!empty($params['v'])) {
            return $params['v'];
        }

        // Format: youtu.be/XYZ
        $path = parse_url($url, PHP_URL_PATH);
        if ($path && str_contains($url, 'youtu.be')) {
            return ltrim($path, '/');
        }

        return null;
    }

    /**
     * Build pricing từ seat_tiers DB và base_price từ showtime đầu tiên
     */
    private function buildPricing(int $movieId): array
    {
        $tiers = \App\Models\SeatTier::all()->keyBy('id');
        $firstShowtime = \App\Models\Showtime::where('movie_id', $movieId)
                           ->orderBy('start_time')
                           ->first();

        return [
            'base_price'  => $firstShowtime?->base_price ?? 85000,
            'multipliers' => $tiers->map(fn($t) => [
                'label'      => $t->name,
                'multiplier' => $t->price_multiplier,
            ])->toArray(),
        ];
    }
}