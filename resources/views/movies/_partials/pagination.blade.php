@php
    $currentPage = $paginator->currentPage();
    $lastPage    = $paginator->lastPage();
    $window      = 2; // Số trang hiện mỗi bên trang hiện tại
@endphp

<nav class="flex items-center gap-2" aria-label="Phân trang">

    {{-- Prev --}}
    @if($paginator->onFirstPage())
        <span class="px-3 py-2 rounded-xl text-sm text-white/20 cursor-not-allowed
                     border border-white/6 bg-white/3">
            ←
        </span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}"
           class="px-3 py-2 rounded-xl text-sm text-white/55 border border-white/10 bg-white/4
                  hover:text-white/85 hover:border-white/20 transition-all duration-200">
            ←
        </a>
    @endif

    {{-- Trang đầu --}}
    @if($currentPage > $window + 2)
        <a href="{{ $paginator->url(1) }}"
           class="px-3.5 py-2 rounded-xl text-sm font-semibold text-white/55
                  border border-white/10 bg-white/4
                  hover:text-white/85 hover:border-white/20 transition-all duration-200">
            1
        </a>
        @if($currentPage > $window + 3)
            <span class="text-white/25 px-1">…</span>
        @endif
    @endif

    {{-- Window xung quanh trang hiện tại --}}
    @for($i = max(1, $currentPage - $window); $i <= min($lastPage, $currentPage + $window); $i++)
        @if($i === $currentPage)
            <span class="px-3.5 py-2 rounded-xl text-sm font-bold text-[#080810]"
                  style="background:var(--accent,#e8b84b)">
                {{ $i }}
            </span>
        @else
            <a href="{{ $paginator->url($i) }}"
               class="px-3.5 py-2 rounded-xl text-sm font-semibold text-white/55
                      border border-white/10 bg-white/4
                      hover:text-white/85 hover:border-white/20 transition-all duration-200">
                {{ $i }}
            </a>
        @endif
    @endfor

    {{-- Trang cuối --}}
    @if($currentPage < $lastPage - $window - 1)
        @if($currentPage < $lastPage - $window - 2)
            <span class="text-white/25 px-1">…</span>
        @endif
        <a href="{{ $paginator->url($lastPage) }}"
           class="px-3.5 py-2 rounded-xl text-sm font-semibold text-white/55
                  border border-white/10 bg-white/4
                  hover:text-white/85 hover:border-white/20 transition-all duration-200">
            {{ $lastPage }}
        </a>
    @endif

    {{-- Next --}}
    @if($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}"
           class="px-3 py-2 rounded-xl text-sm text-white/55 border border-white/10 bg-white/4
                  hover:text-white/85 hover:border-white/20 transition-all duration-200">
            →
        </a>
    @else
        <span class="px-3 py-2 rounded-xl text-sm text-white/20 cursor-not-allowed
                     border border-white/6 bg-white/3">
            →
        </span>
    @endif

</nav>