@extends('layouts.app')

@section('title', $pageTitle . ' — Lycoria')

@push('styles')
<style>
    .movies-bg {
        position: fixed; inset: 0; z-index: -1;
        background:
            radial-gradient(ellipse 70% 40% at 10% 0%,
                rgba(232,184,75,.06) 0%, transparent 55%),
            radial-gradient(ellipse 50% 35% at 90% 100%,
                rgba(96,165,250,.04) 0%, transparent 50%),
            #080810;
    }
</style>
@endpush

@section('content')

<div class="movies-bg" aria-hidden="true"></div>

<div class="min-h-screen pt-10 pb-20 px-4 sm:px-8 lg:px-16">
<div class="max-w-7xl mx-auto">

    {{-- ── Page Header ── --}}
    <div class="mb-10">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-sm text-white/35 mb-5">
            <a href="{{ route('home') }}"
               class="hover:text-white/60 transition-colors duration-200">
                Trang chủ
            </a>
            <span>/</span>
            <span class="text-white/55">{{ $pageTitle }}</span>
        </nav>

        {{-- Title + subtitle --}}
        <div class="flex items-end justify-between gap-4 flex-wrap">
            <div>
                <h1 class="font-['Playfair_Display'] text-3xl lg:text-4xl font-black
                           text-white leading-tight mb-2">
                    {{ $pageTitle }}
                </h1>
                <p class="text-sm text-white/40 max-w-lg">{{ $pageSubtitle }}</p>
            </div>

            {{-- Tab chuyển đổi Đang chiếu / Sắp chiếu --}}
            <div class="flex gap-1 p-1 rounded-2xl"
                 style="background:rgba(18,18,28,.8);border:1px solid rgba(255,255,255,.08)">
                <a href="{{ route('movies.now-showing') }}"
                   class="px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200
                          {{ $status === 'now_showing'
                              ? 'text-[#080810]'
                              : 'text-white/45 hover:text-white/70' }}"
                   @style(['background: var(--accent, #e8b84b)' => $status === 'now_showing'])>
                    Đang chiếu
                </a>
                <a href="{{ route('movies.coming-soon') }}"
                   class="px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200
                          {{ $status === 'coming_soon'
                              ? 'text-[#080810]'
                              : 'text-white/45 hover:text-white/70' }}"
                   @style(['background: var(--accent, #e8b84b)' => $status === 'coming_soon'])>
                    Sắp chiếu
                </a>
            </div>
        </div>
    </div>

    {{-- ── Filter bar ── --}}
    @include('movies._partials.filter-bar', [
        'genres'      => $genres,
        'activeGenre' => $activeGenre,
        'activeSort'  => $activeSort,
        'status'      => $status,
    ])

    {{-- ── Kết quả ── --}}
    <div class="mt-6 mb-4 flex items-center justify-between">
        <p class="text-sm text-white/35">
            <span class="font-semibold text-white/65">{{ $movies->total() }}</span>
            phim được tìm thấy
        </p>
        @if($activeGenre || ($activeSort !== 'latest' && $activeSort !== 'release'))
            <a href="{{ $status === 'now_showing' ? route('movies.now-showing') : route('movies.coming-soon') }}"
               class="text-xs text-white/40 hover:text-white/65 transition-colors duration-200
                      flex items-center gap-1">
                <svg width="12" height="12" fill="none" stroke="currentColor"
                     stroke-width="2" viewBox="0 0 24 24">
                    <path d="M18 6 6 18M6 6l12 12"/>
                </svg>
                Xóa bộ lọc
            </a>
        @endif
    </div>

    {{-- ── Grid phim ── --}}
    @if($movies->isEmpty())
        @include('movies._partials.empty-state', ['message' => $emptyMsg])
    @else
        <div class="movie-grid">
            @foreach($movies as $movie)
                <x-movie-card
                    :movie="$movie"
                    :badge="$status === 'now_showing' ? 'Đang chiếu' : 'Sắp chiếu'"
                    :badge-color="$status === 'now_showing' ? 'green' : 'amber'"
                    :show-release-date="$status === 'coming_soon'"
                />
            @endforeach
        </div>

        {{-- ── Pagination ── --}}
        @if($movies->hasPages())
            <div class="mt-10 flex justify-center">
                @include('movies._partials.pagination', ['paginator' => $movies])
            </div>
        @endif
    @endif

</div>
</div>

@endsection