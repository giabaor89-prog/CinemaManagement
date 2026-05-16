@props(['title', 'link' => '#'])

<div class="sec-hd">
    <h2 class="sec-title">{{ $title }}</h2>
    {{-- ✅ Dùng Tailwind thuần để tránh bị purge --}}
    <a href="{{ $link }}"
       class="flex items-center gap-1.5 text-sm font-semibold transition-all duration-200
              hover:gap-2.5 hover:opacity-80"
       style="color: var(--accent);">
        Xem tất cả
        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
            <path d="M5 12h14M12 5l7 7-7 7"/>
        </svg>
    </a>
</div>