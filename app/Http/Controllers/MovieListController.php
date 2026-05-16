<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Repositories\MovieRepository;
use Illuminate\Http\Request;

class MovieListController extends Controller
{
    public function __construct(
        private readonly MovieRepository $movieRepo,
    ) {}

    // ════════════════════════════════════════════════════════
    // ĐANG CHIẾU
    // ════════════════════════════════════════════════════════
    public function nowShowing(Request $request)
    {
        $genreId = $request->integer('genre') ?: null;
        $sortBy  = $request->string('sort', 'latest')->toString();

        $movies = $this->movieRepo->getNowShowingPaginated(
            perPage: 12,
            genreId: $genreId,
            sortBy:  $sortBy,
        );

        $genres = Genre::orderBy('name')->get();

        return view('movies.index', [
            'movies'      => $movies,
            'genres'      => $genres,
            'status'      => 'now_showing',
            'pageTitle'   => 'Phim Đang Chiếu',
            'pageSubtitle'=> 'Những bộ phim đang được chiếu tại các rạp Lycoria',
            'activeGenre' => $genreId,
            'activeSort'  => $sortBy,
            'emptyMsg'    => 'Hiện chưa có phim đang chiếu.',
        ]);
    }

    // ════════════════════════════════════════════════════════
    // SẮP CHIẾU
    // ════════════════════════════════════════════════════════
    public function comingSoon(Request $request)
    {
        $genreId = $request->integer('genre') ?: null;
        $sortBy  = $request->string('sort', 'release')->toString();

        $movies = $this->movieRepo->getComingSoonPaginated(
            perPage: 12,
            genreId: $genreId,
            sortBy:  $sortBy,
        );

        $genres = Genre::orderBy('name')->get();

        return view('movies.index', [
            'movies'      => $movies,
            'genres'      => $genres,
            'status'      => 'coming_soon',
            'pageTitle'   => 'Phim Sắp Chiếu',
            'pageSubtitle'=> 'Những bộ phim sắp ra mắt — đặt lịch nhắc nhở ngay!',
            'activeGenre' => $genreId,
            'activeSort'  => $sortBy,
            'emptyMsg'    => 'Hiện chưa có phim sắp chiếu.',
        ]);
    }
}