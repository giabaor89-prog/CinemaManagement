<?php

namespace App\Repositories;

use App\Models\Movie;
use Illuminate\Database\Eloquent\Collection;

class MovieRepository
{
    /**
     * Tìm phim theo slug, eager load đầy đủ quan hệ cho trang show
     * Tự động abort(404) nếu không tìm thấy
     */
    public function findBySlug(string $slug): Movie
    {
        return Movie::where('slug', $slug)
            ->with([
                'genres',
                'actors',        // pivot: role_name, display_order
                'mediaGalleries',
                'showtimes.room.branch',
            ])
            ->firstOrFail();
    }

    /**
     * Danh sách phim đang chiếu — dùng cho Home + Hero Slider
     */
    public function getNowShowing(int $limit = 8): Collection
    {
        return Movie::nowShowing()
            ->with(['genres'])
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Danh sách phim sắp chiếu — dùng cho Home
     */
    public function getComingSoon(int $limit = 4): Collection
    {
        return Movie::comingSoon()
            ->with(['genres'])
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Phim đang chiếu có filter + sort + phân trang
     */
    public function getNowShowingPaginated(
        int    $perPage  = 12,
        ?int   $genreId  = null,
        string $sortBy   = 'latest'
    ): \Illuminate\Pagination\LengthAwarePaginator {
        return $this->buildFilteredQuery('now_showing', $genreId, $sortBy)
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Phim sắp chiếu có filter + sort + phân trang
     */
    public function getComingSoonPaginated(
        int    $perPage  = 12,
        ?int   $genreId  = null,
        string $sortBy   = 'release'
    ): \Illuminate\Pagination\LengthAwarePaginator {
        return $this->buildFilteredQuery('coming_soon', $genreId, $sortBy)
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Query builder dùng chung — tránh lặp code
     */
    private function buildFilteredQuery(
        string $status,
        ?int   $genreId,
        string $sortBy
    ): \Illuminate\Database\Eloquent\Builder {
        $query = Movie::where('status', $status)
            ->with(['genres']);

        // Filter theo thể loại
        if ($genreId) {
            $query->whereHas('genres', fn($q) => $q->where('genres.id', $genreId));
        }

        // Sắp xếp
        return match($sortBy) {
            'score'   => $query->orderByDesc('score'),
            'release' => $query->orderBy('release_date'),
            'popular' => $query->orderByDesc('vote_count'),
            default   => $query->orderByDesc('id'), // latest by id descending
        };
    }

    /**
     * Live search — trả về tối đa 5 gợi ý nhanh cho dropdown
     * Tìm theo: title, original_title, director
     */
    public function searchSuggestions(string $keyword, int $limit = 5): Collection
    {
        return Movie::where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                ->orWhere('original_title', 'like', "%{$keyword}%")
                ->orWhere('director', 'like', "%{$keyword}%");
            })
            ->whereIn('status', ['now_showing', 'coming_soon'])
            ->with(['genres'])
            ->orderByRaw("
                CASE
                    WHEN title LIKE ? THEN 1
                    WHEN title LIKE ? THEN 2
                    ELSE 3
                END, score DESC
            ", ["{$keyword}%", "%{$keyword}%"])
            ->limit($limit)
            ->get();
    }

    /**
     * Full search — có phân trang, tìm rộng hơn gồm cả diễn viên
     */
    public function searchFull(
        string $keyword,
        int    $perPage = 12
    ): \Illuminate\Pagination\LengthAwarePaginator {
        return Movie::where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                ->orWhere('original_title', 'like', "%{$keyword}%")
                ->orWhere('director', 'like', "%{$keyword}%")
                ->orWhereHas('actors', fn($a) =>
                        $a->where('name', 'like', "%{$keyword}%")
                );
            })
            ->with(['genres'])
            ->orderByRaw("
                CASE
                    WHEN title LIKE ? THEN 1
                    WHEN title LIKE ? THEN 2
                    ELSE 3
                END, score DESC
            ", ["{$keyword}%", "%{$keyword}%"])
            ->paginate($perPage)
            ->withQueryString();
    }
}