<div class="flex flex-col items-center justify-center py-24 text-center">
    <div class="w-20 h-20 rounded-3xl flex items-center justify-center mb-6"
         style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08)">
        <svg class="w-10 h-10 text-white/20" fill="none" stroke="currentColor"
             stroke-width="1.2" viewBox="0 0 24 24">
            <rect x="2" y="2" width="20" height="20" rx="2.18" ry="2.18"/>
            <line x1="7" y1="2" x2="7" y2="22"/>
            <line x1="17" y1="2" x2="17" y2="22"/>
            <line x1="2" y1="12" x2="22" y2="12"/>
            <line x1="2" y1="7" x2="7" y2="7"/>
            <line x1="2" y1="17" x2="7" y2="17"/>
            <line x1="17" y1="17" x2="22" y2="17"/>
            <line x1="17" y1="7" x2="22" y2="7"/>
        </svg>
    </div>

    <h3 class="font-['Playfair_Display'] text-xl font-black text-white/60 mb-2">
        Không có phim nào
    </h3>
    <p class="text-sm text-white/30 max-w-sm mb-6">
        {{ $message ?? 'Không tìm thấy phim phù hợp với bộ lọc hiện tại.' }}
    </p>

    <a href="{{ request()->url() }}"
       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-2xl text-sm font-semibold
              text-white/50 border border-white/10 bg-white/4
              hover:text-white/75 hover:border-white/20 transition-all duration-200">
        <svg class="w-4 h-4" fill="none" stroke="currentColor"
             stroke-width="2" viewBox="0 0 24 24">
            <path d="M18 6 6 18M6 6l12 12"/>
        </svg>
        Xóa bộ lọc
    </a>
</div>