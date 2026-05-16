{{--
    Partial: trailer-modal
    Yêu cầu Alpine scope cha có: trailerOpen (bool), trailerSrc (string), closeTrailer()
--}}
<div x-show="trailerOpen"
     x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click.self="closeTrailer()"
     @keydown.escape.window="closeTrailer()"
     class="fixed inset-0 z-[500] flex items-center justify-center p-4"
     style="background: rgba(4,4,10,.92); backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);">

    <div x-show="trailerOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="relative w-full max-w-4xl rounded-3xl overflow-hidden
                border border-white/12
                shadow-[0_32px_80px_rgba(0,0,0,.8)]">

        {{-- Close button --}}
        <button @click="closeTrailer()"
                class="absolute top-4 right-4 z-10 w-9 h-9 rounded-xl
                       bg-black/70 border border-white/15
                       flex items-center justify-center
                       text-white/60 hover:text-white
                       transition-all duration-200">
            <svg width="16" height="16" fill="none" stroke="currentColor"
                 stroke-width="2.5" viewBox="0 0 24 24">
                <path d="M18 6 6 18M6 6l12 12"/>
            </svg>
        </button>

        {{-- Iframe: src chỉ set khi modal mở để tránh autoplay ngầm --}}
        <div class="aspect-video bg-black">
            <iframe :src="trailerSrc"
                    class="w-full h-full"
                    allow="autoplay; encrypted-media; fullscreen"
                    allowfullscreen>
            </iframe>
        </div>
    </div>
</div>