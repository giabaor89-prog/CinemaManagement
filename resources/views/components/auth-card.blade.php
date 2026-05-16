@props([
    'title'    => '',
    'subtitle' => '',
    'maxWidth' => 'max-w-md',
])

<div class="min-h-screen flex items-center justify-center px-4 py-12 relative">

    {{-- Nền gradient động --}}
    <div class="fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <div class="absolute inset-0 bg-[#080810]"></div>
        <div class="absolute top-0 left-1/4 w-[600px] h-[600px] rounded-full opacity-[0.07]
                    blur-[120px] animate-pulse"
             style="background: radial-gradient(circle, #e8b84b, transparent 70%);">
        </div>
        <div class="absolute bottom-0 right-1/4 w-[500px] h-[500px] rounded-full opacity-[0.05]
                    blur-[100px]"
             style="background: radial-gradient(circle, #60a5fa, transparent 70%);
                    animation: pulse 6s ease-in-out infinite reverse;">
        </div>
    </div>

    <div class="{{ $maxWidth }} w-full">

        {{-- Logo --}}
        <a href="{{ route('home') }}"
           class="flex items-center justify-center gap-2 mb-8 group">
            <span class="font-['Playfair_Display'] text-2xl font-black tracking-tight text-white
                         transition-opacity duration-200 group-hover:opacity-80">
                Lycoria
            </span>
        </a>

        {{-- Card chính --}}
        <div class="rounded-3xl border border-white/10 p-8 sm:p-10"
             style="background: rgba(18,18,30,0.75);
                    backdrop-filter: blur(48px) saturate(180%);
                    -webkit-backdrop-filter: blur(48px) saturate(180%);
                    box-shadow: 0 32px 80px rgba(0,0,0,0.6),
                                inset 0 1px 0 rgba(255,255,255,0.06);">

            {{-- Header --}}
            @if($title)
                <div class="text-center mb-8">
                    <h1 class="font-['Playfair_Display'] text-2xl font-black text-white mb-2">
                        {{ $title }}
                    </h1>
                    @if($subtitle)
                        <p class="text-sm text-white/40">{{ $subtitle }}</p>
                    @endif
                </div>
            @endif

            {{-- Flash messages từ server --}}
            @if(session('success'))
                <div class="mb-6 flex items-start gap-3 px-4 py-3.5 rounded-2xl
                            bg-emerald-500/10 border border-emerald-500/25">
                    <svg class="w-4 h-4 text-emerald-400 flex-shrink-0 mt-0.5"
                         fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="text-sm text-emerald-400">{{ session('success') }}</span>
                </div>
            @endif

            @if(session('register_pending'))
                <div class="mb-6 flex items-start gap-3 px-4 py-3.5 rounded-2xl
                            bg-sky-500/10 border border-sky-500/25">
                    <svg class="w-4 h-4 text-sky-400 flex-shrink-0 mt-0.5"
                         fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 16v-4M12 8h.01"/>
                    </svg>
                    <span class="text-sm text-sky-400">{{ session('register_pending') }}</span>
                </div>
            @endif

            @if($errors->has('credentials'))
                <div class="mb-6 flex items-start gap-3 px-4 py-3.5 rounded-2xl
                            bg-red-500/10 border border-red-500/25">
                    <svg class="w-4 h-4 text-red-400 flex-shrink-0 mt-0.5"
                         fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span class="text-sm text-red-400">{{ $errors->first('credentials') }}</span>
                </div>
            @endif

            {{-- Nội dung slot --}}
            {{ $slot }}

        </div>

        {{-- Footer text --}}
        @isset($footer)
            <div class="text-center mt-6">
                {{ $footer }}
            </div>
        @endisset

    </div>
</div>