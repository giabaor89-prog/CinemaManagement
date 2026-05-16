<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Movie extends Model
{
    protected $fillable = [
        'title', 'original_title', 'slug', 'release_date', 'status',
        'duration', 'rating_age', 'score', 'vote_count', 'description',
        'description_short', 'language', 'country', 'director',
        'poster_url', 'trailer_url', 'backdrop_url',
    ];

    protected $casts = [
        'release_date' => 'date',
    ];

    // ── Relationships ──────────────────────────────────────────────────────

    public function genres(): BelongsToMany
    {
        return $this->belongsToMany(Genre::class, 'movie_genre');
    }

    public function actors(): BelongsToMany
    {
        return $this->belongsToMany(Actor::class, 'movie_actor')
                    ->withPivot('role_name', 'display_order')
                    ->orderByPivot('display_order');
    }

    public function mediaGalleries(): HasMany
    {
        return $this->hasMany(MediaGallery::class)->orderBy('sort_order');
    }

    public function showtimes(): HasMany
    {
        return $this->hasMany(Showtime::class);
    }

    // ── Scopes ─────────────────────────────────────────────────────────────

    public function scopeNowShowing(Builder $query): Builder
    {
        return $query->where('status', 'now_showing');
    }

    public function scopeComingSoon(Builder $query): Builder
    {
        return $query->where('status', 'coming_soon');
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    public function formatForView(): array
    {
        return [
            'id'           => $this->id,
            'title'        => $this->title,
            'original'     => $this->original_title,
            'slug'         => $this->slug,
            'desc'         => $this->description,
            'poster'       => $this->poster_url,
            'backdrop'     => $this->backdrop_url,
            'trailer_id'   => $this->extractYoutubeId($this->trailer_url),
            'rating'       => $this->rating_age ?? 'P',
            'duration'     => $this->duration,
            'score'        => $this->score,
            'votes'        => number_format($this->vote_count, 0, ',', '.'),
            'year'         => $this->release_date?->format('Y'),
            'release_date' => $this->release_date?->format('d/m/Y'),
            'language'     => $this->language,
            'country'      => $this->country,
            'director'     => $this->director,
            'status'       => $this->status,
            'genres'       => $this->genres,
            'cast'         => $this->actors->map(fn($a) => [
                'name' => $a->name,
                'role' => $a->pivot->role_name,
                'img'  => $a->portrait_url,
            ])->toArray(),
            'images' => $this->mediaGalleries->pluck('image_url')->toArray(),
        ];
    }

    private function extractYoutubeId(?string $url): ?string
    {
        if (!$url) return null;
        parse_str(parse_url($url, PHP_URL_QUERY) ?? '', $params);
        if (!empty($params['v'])) return $params['v'];
        $path = parse_url($url, PHP_URL_PATH);
        if ($path && str_contains($url, 'youtu.be')) return ltrim($path, '/');
        return null;
    }
}