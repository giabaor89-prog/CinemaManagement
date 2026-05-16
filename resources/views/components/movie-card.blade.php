@props([
    'movie',
    'badge'           => null,
    'badgeColor'      => 'blue',
    'showReleaseDate' => false,
])

@php
    $slug       = $movie->slug;
    $badgeClass = match($badgeColor) {
        'green' => 'badge-green',
        'amber' => 'badge-amber',
        'red'   => 'badge-red',
        default => 'badge-blue',
    };
@endphp

<div class="movie-card">
    <a href="{{ route('movies.show', $slug) }}" class="mc-poster-wrap">
        <img src="{{ $movie->poster_url }}"
             alt="{{ $movie->title }}"
             class="mc-poster" loading="lazy">
        <div class="mc-overlay" style="pointer-events:none;">
            <span class="mc-rating">{{ $movie->rating_age ?? 'P' }}</span>
            @if($badge)
                <span class="mc-badge {{ $badgeClass }}">{{ $badge }}</span>
            @endif
        </div>
    </a>

    <div class="mc-info">
        <div class="mc-score">
            <svg width="10" height="10" fill="#f59e0b" viewBox="0 0 24 24">
                <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
            </svg>
            {{ $movie->score ?? '—' }}
        </div>
        <h3 class="mc-title">{{ $movie->title }}</h3>
        <div class="mc-meta">
            <span>{{ $movie->genres->first()?->name ?? '' }}</span>
            <span class="dot-sep">·</span>
            <span>{{ $movie->duration ? $movie->duration . ' phút' : '' }}</span>
        </div>

        @if($showReleaseDate && $movie->release_date)
            <div class="mc-release">
                <svg width="10" height="10" fill="none" stroke="currentColor"
                     stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/>
                    <line x1="8"  y1="2" x2="8"  y2="6"/>
                    <line x1="3"  y1="10" x2="21" y2="10"/>
                </svg>
                Khởi chiếu: {{ $movie->release_date->format('d/m/Y') }}
            </div>
        @endif

        <a href="{{ route('movies.booking', $slug) }}" class="mc-book-btn">
            Đặt vé ngay →
        </a>
    </div>
</div>