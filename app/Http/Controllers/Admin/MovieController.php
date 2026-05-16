<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class MovieController extends Controller
{
    // Chỉ owner được quản lý phim (thêm/xóa phim áp dụng mọi rạp)
    public function index()
    {
        if (!Auth::user()->isOwner()) {
            abort(403, 'Chỉ Owner mới có quyền quản lý phim.');
        }

        $movies = Movie::with('genres')->orderByDesc('id')->paginate(20);
        return view('admin.movies.index', compact('movies'));
    }

    public function create()
    {
        if (!Auth::user()->isOwner()) {
            abort(403);
        }

        $genres = Genre::orderBy('name')->get();
        $statuses = ['now_showing' => 'Đang chiếu', 'coming_soon' => 'Sắp ra mắt'];
        $ratings = ['P' => 'P', 'K' => 'K', 'K13' => 'K13', 'K16' => 'K16', 'K18' => 'K18'];

        return view('admin.movies.create', compact('genres', 'statuses', 'ratings'));
    }

    public function store(Request $request)
    {
        if (!Auth::user()->isOwner()) {
            abort(403);
        }

        $request->validate([
            'title'           => 'required|string|max:255',
            'original_title'  => 'nullable|string|max:255',
            'slug'            => 'nullable|string|max:255|unique:movies,slug',
            'release_date'    => 'nullable|date',
            'status'          => 'required|in:now_showing,coming_soon',
            'duration'        => 'nullable|integer|min:1',
            'rating_age'      => 'nullable|in:P,K,K13,K16,K18',
            'score'           => 'nullable|numeric|min:0|max:10',
            'description'     => 'nullable|string',
            'language'        => 'nullable|string|max:100',
            'country'         => 'nullable|string|max:100',
            'director'        => 'nullable|string|max:255',
            'poster_url'      => 'nullable|url',
            'trailer_url'     => 'nullable|url',
            'backdrop_url'    => 'nullable|url',
            'genres'          => 'nullable|array',
            'genres.*'        => 'exists:genres,id',
        ]);

        $slug = $request->slug ?: Str::slug($request->title);

        $movie = Movie::create([
            'title'           => $request->title,
            'original_title'  => $request->original_title,
            'slug'            => $slug,
            'release_date'    => $request->release_date,
            'status'          => $request->status,
            'duration'        => $request->duration,
            'rating_age'      => $request->rating_age,
            'score'           => $request->score,
            'description'     => $request->description,
            'language'        => $request->language,
            'country'         => $request->country,
            'director'        => $request->director,
            'poster_url'      => $request->poster_url,
            'trailer_url'     => $request->trailer_url,
            'backdrop_url'    => $request->backdrop_url,
        ]);

        // Attach genres
        if ($request->has('genres')) {
            $movie->genres()->attach($request->input('genres'));
        }

        return redirect()->route('admin.movies.index')
            ->with('success', 'Thêm phim thành công.');
    }

    public function edit(Movie $movie)
    {
        if (!Auth::user()->isOwner()) {
            abort(403);
        }

        $genres = Genre::orderBy('name')->get();
        $statuses = ['now_showing' => 'Đang chiếu', 'coming_soon' => 'Sắp ra mắt'];
        $ratings = ['P' => 'P', 'K' => 'K', 'K13' => 'K13', 'K16' => 'K16', 'K18' => 'K18'];

        return view('admin.movies.edit', compact('movie', 'genres', 'statuses', 'ratings'));
    }

    public function update(Request $request, Movie $movie)
    {
        if (!Auth::user()->isOwner()) {
            abort(403);
        }

        $request->validate([
            'title'           => 'required|string|max:255',
            'original_title'  => 'nullable|string|max:255',
            'slug'            => 'nullable|string|max:255|unique:movies,slug,' . $movie->id,
            'release_date'    => 'nullable|date',
            'status'          => 'required|in:now_showing,coming_soon',
            'duration'        => 'nullable|integer|min:1',
            'rating_age'      => 'nullable|in:P,K,K13,K16,K18',
            'score'           => 'nullable|numeric|min:0|max:10',
            'description'     => 'nullable|string',
            'language'        => 'nullable|string|max:100',
            'country'         => 'nullable|string|max:100',
            'director'        => 'nullable|string|max:255',
            'poster_url'      => 'nullable|url',
            'trailer_url'     => 'nullable|url',
            'backdrop_url'    => 'nullable|url',
        ]);

        $slug = $request->slug ?: Str::slug($request->title);

        $movie->update([
            'title'           => $request->title,
            'original_title'  => $request->original_title,
            'slug'            => $slug,
            'release_date'    => $request->release_date,
            'status'          => $request->status,
            'duration'        => $request->duration,
            'rating_age'      => $request->rating_age,
            'score'           => $request->score,
            'description'     => $request->description,
            'language'        => $request->language,
            'country'         => $request->country,
            'director'        => $request->director,
            'poster_url'      => $request->poster_url,
            'trailer_url'     => $request->trailer_url,
            'backdrop_url'    => $request->backdrop_url,
        ]);

        return redirect()->route('admin.movies.index')
            ->with('success', 'Cập nhật phim thành công.');
    }

    public function destroy(Movie $movie)
    {
        if (!Auth::user()->isOwner()) {
            abort(403);
        }

        $movie->delete();
        return back()->with('success', 'Đã xóa phim.');
    }
}