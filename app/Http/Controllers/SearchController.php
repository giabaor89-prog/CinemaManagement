<?php

namespace App\Http\Controllers;

use App\Repositories\MovieRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SearchController extends Controller
{
    public function __construct(
        private readonly MovieRepository $movieRepo,
    ) {}

    // ════════════════════════════════════════════════════════
    // LIVE SEARCH — trả về JSON cho dropdown Alpine
    // GET /api/search/suggestions?q=dune
    // ════════════════════════════════════════════════════════
    public function suggestions(Request $request): JsonResponse
    {
        $keyword = trim($request->string('q'));

        if (mb_strlen($keyword) < 2) {
            return response()->json([]);
        }

        $movies = $this->movieRepo->searchSuggestions($keyword);

        return response()->json(
            $movies->map(fn($m) => [
                'id'          => $m->id,
                'title'       => $m->title,
                'slug'        => $m->slug,
                'poster'      => $m->poster_url,
                'year'        => $m->release_date?->format('Y'),
                'score'       => $m->score,
                'status'      => $m->status,
                'status_text' => $m->status === 'now_showing' ? 'Đang chiếu' : 'Sắp chiếu',
                'genre'       => $m->genres->first()?->name,
                'director'    => $m->director,
                'url'         => route('movies.show', $m->slug),
                'booking_url' => $m->status === 'now_showing'
                                    ? route('movies.booking', $m->slug)
                                    : null,
            ])
        );
    }

    // ════════════════════════════════════════════════════════
    // FULL SEARCH — trang kết quả đầy đủ
    // GET /tim-kiem?q=dune
    // ════════════════════════════════════════════════════════
    public function results(Request $request)
    {
        $keyword = trim($request->string('q'));

        if (mb_strlen($keyword) < 2) {
            return view('search.results', [
                'movies'  => null,
                'keyword' => $keyword,
                'tooShort'=> true,
            ]);
        }

        $movies = $this->movieRepo->searchFull($keyword);

        return view('search.results', [
            'movies'  => $movies,
            'keyword' => $keyword,
            'tooShort'=> false,
        ]);
    }
}