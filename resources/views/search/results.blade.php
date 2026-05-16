@extends('layouts.app')

@section('title', $keyword ? "Tìm kiếm: {$keyword} — Lycoria" : 'Tìm kiếm — Lycoria')

@push('styles')
<style>
    .search-bg {
        position: fixed; inset: 0; z-index: -1;
        background:
            radial-gradient(ellipse 60% 40% at 50% 0%,
                rgba(232,184,75,.05) 0%, transparent 55%),
            #080810;
    }
</style>
@endpush

@section('content')

<div class="search-bg" aria-hidden="true"></div>

<div class="min-h-screen pt-10 pb-20 px-4 sm:px-8 lg:px-16">
<div class="max-w-7xl mx-auto">

    {{-- ── Header ── --}}
    <div class="mb-10">
        <nav class="flex items-center gap-2 text-sm text-white/35 mb-5">
            <a href="{{ route('home') }}"
               class="hover:text-white/60 transition-colors duration-200">
                Trang chủ
            </a>
            <span>/</span>
            <span class="text-white/55">Tìm kiếm</span>
        </nav>

        {{-- Search box to ở trang results --}}
        <form action="{{ route('search.results') }}" method="GET">
            <div class="flex gap-3 max-w-7xl">
                <div class="flex-1 flex items-center gap-3 px-5 py-3.5 rounded-2xl
                            border border-white/12 bg-white/5"
                     style="backdrop-filter:blur(20px)">
                    <svg width="18" height="18" fill="none" stroke="currentColor"
                         stroke-width="2" class="text-white/30 flex-shrink-0"
                         viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.35-4.35"/>
                    </svg>
                    <input type="text"
                           name="q"
                           value="{{ $keyword }}"
                           placeholder="Tìm phim, đạo diễn, diễn viên..."
                           autofocus
                           class="flex-1 bg-transparent outline-none text-base
                                  text-white/85 placeholder-white/25"
                           autocomplete="off">
                    @if($keyword)
                        <a href="{{ route('search.results') }}"
                           class="text-white/25 hover:text-white/55 transition-colors">
                            <svg width="14" height="14" fill="none" stroke="currentColor"
                                 stroke-width="2.5" viewBox="0 0 24 24">
                                <path d="M18 6 6 18M6 6l12 12"/>
                            </svg>
                        </a>
                    @endif
                </div>
                <button type="submit"
                        class="px-6 py-3.5 rounded-2xl font-bold text-sm text-[#080810]
                               transition-all duration-200 hover:opacity-90 flex-shrink-0"
                        style="background:var(--accent,#e8b84b)">
                    Tìm kiếm
                </button>
            </div>
        </form>
    </div>

    {{-- ── Nội dung kết quả ── --}}
    @if($tooShort)
        {{-- Chưa nhập đủ ký tự --}}
        <div class="flex flex-col items-center justify-center py-24 text-center">
            <div style="font-size:48px;margin-bottom:16px;">🔍</div>
            <h2 class="font-['Playfair_Display'] text-2xl font-black text-white/50 mb-3">
                Nhập từ khóa để tìm kiếm
            </h2>
            <p class="text-sm text-white/30">
                Vui lòng nhập ít nhất 2 ký tự.
            </p>
        </div>

    @elseif($movies->isEmpty())
        {{-- Không có kết quả --}}
        <div class="flex flex-col items-center justify-center py-24 text-center">
            <div style="font-size:48px;margin-bottom:16px;">😕</div>
            <h2 class="font-['Playfair_Display'] text-2xl font-black text-white/50 mb-3">
                Không tìm thấy kết quả
            </h2>
            <p class="text-sm text-white/30 max-w-sm mb-6">
                Không có phim nào khớp với
                "<strong class="text-white/50">{{ $keyword }}</strong>".
                Thử tìm với từ khóa khác.
            </p>
            <div class="flex gap-3">
                <a href="{{ route('movies.now-showing') }}"
                   class="px-5 py-2.5 rounded-2xl text-sm font-semibold
                          border border-white/10 bg-white/4 text-white/55
                          hover:text-white/80 hover:border-white/20 transition-all duration-200">
                    Xem phim đang chiếu
                </a>
                <a href="{{ route('movies.coming-soon') }}"
                   class="px-5 py-2.5 rounded-2xl text-sm font-semibold
                          border border-white/10 bg-white/4 text-white/55
                          hover:text-white/80 hover:border-white/20 transition-all duration-200">
                    Xem phim sắp chiếu
                </a>
            </div>
        </div>

    @else
        {{-- Có kết quả --}}
        <div class="mb-6 flex items-center justify-between">
            <p class="text-sm text-white/40">
                Tìm thấy
                <span class="font-semibold text-white/70">{{ $movies->total() }}</span>
                kết quả cho
                "<span class="font-semibold text-white/70">{{ $keyword }}</span>"
            </p>
        </div>

        <div class="movie-grid">
            @foreach($movies as $movie)
                <x-movie-card
                    :movie="$movie"
                    :badge="$movie->status === 'now_showing' ? 'Đang chiếu' : 'Sắp chiếu'"
                    :badge-color="$movie->status === 'now_showing' ? 'green' : 'amber'"
                    :show-release-date="$movie->status === 'coming_soon'"
                />
            @endforeach
        </div>

        @if($movies->hasPages())
            <div class="mt-10 flex justify-center">
                @include('movies._partials.pagination', ['paginator' => $movies])
            </div>
        @endif
    @endif

</div>
</div>

@endsection