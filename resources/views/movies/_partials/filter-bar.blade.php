@php
    $routeName  = $status === 'now_showing' ? 'movies.now-showing' : 'movies.coming-soon';
    $sortOptions = $status === 'now_showing'
        ? [
            'latest'  => 'Mới nhất',
            'score'   => 'Điểm cao nhất',
            'popular' => 'Phổ biến nhất',
          ]
        : [
            'release' => 'Ngày ra mắt',
            'score'   => 'Điểm cao nhất',
            'popular' => 'Phổ biến nhất',
          ];
@endphp

<div class="flex items-start gap-3 flex-wrap">

    {{-- ── Lọc thể loại ── --}}
    <div class="flex items-center gap-2 flex-wrap flex-1">
        <span class="text-xs text-white/35 font-medium mr-1 flex-shrink-0">Thể loại:</span>

        {{-- Tất cả --}}
        <a href="{{ route($routeName, array_filter(['sort' => $activeSort !== ($status === 'now_showing' ? 'latest' : 'release') ? $activeSort : null])) }}"
           class="px-3 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200
                  {{ !$activeGenre
                      ? 'text-[#080810]'
                      : 'text-white/50 hover:text-white/75 border border-white/10 bg-white/4' }}"
           @style(['background: var(--accent, #e8b84b)' => !$activeGenre])>
            Tất cả
        </a>

        @foreach($genres as $genre)
            <a href="{{ route($routeName, array_filter([
                    'genre' => $genre->id,
                    'sort'  => $activeSort !== ($status === 'now_showing' ? 'latest' : 'release')
                                ? $activeSort : null,
               ])) }}"
               class="px-3 py-1.5 rounded-xl text-xs font-semibold transition-all duration-200
                      {{ $activeGenre === $genre->id
                          ? 'text-[#080810]'
                          : 'text-white/50 hover:text-white/75 border border-white/10 bg-white/4' }}"
               @style(['background: var(--accent, #e8b84b)' => $activeGenre === $genre->id])>
                {{ $genre->name }}
            </a>
        @endforeach
    </div>

    {{-- ── Sắp xếp ── --}}
    <div class="flex items-center gap-2 flex-shrink-0">
        <span class="text-xs text-white/35 font-medium">Sắp xếp:</span>
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open"
                    @click.outside="open = false"
                    class="flex items-center gap-2 px-3.5 py-1.5 rounded-xl text-xs font-semibold
                           border border-white/10 bg-white/4 text-white/65
                           hover:border-white/20 hover:text-white/85 transition-all duration-200">
                {{ $sortOptions[$activeSort] ?? reset($sortOptions) }}
                <svg class="w-3 h-3 transition-transform duration-200"
                     :class="open ? 'rotate-180' : ''"
                     fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M6 9l6 6 6-6"/>
                </svg>
            </button>

            <div x-show="open"
                 x-cloak
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="absolute right-0 top-full mt-2 w-44 rounded-2xl border border-white/10
                        overflow-hidden z-30 py-1"
                 style="background:rgba(18,18,30,.97);backdrop-filter:blur(20px)">
                @foreach($sortOptions as $value => $label)
                    <a href="{{ route($routeName, array_filter([
                            'genre' => $activeGenre,
                            'sort'  => $value,
                        ])) }}"
                       @click="open = false"
                       class="flex items-center justify-between px-4 py-2.5 text-xs font-semibold
                              transition-colors duration-150
                              {{ $activeSort === $value
                                  ? 'text-[--accent] bg-white/5'
                                  : 'text-white/55 hover:text-white/85 hover:bg-white/5' }}">
                        {{ $label }}
                        @if($activeSort === $value)
                            <svg class="w-3 h-3" fill="none" stroke="currentColor"
                                 stroke-width="3" viewBox="0 0 24 24">
                                <path d="M5 13l4 4L19 7"/>
                            </svg>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    </div>

</div>