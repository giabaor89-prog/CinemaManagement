{{--
    Partial: movie-hero
    Nhận: $movie (array)
    Yêu cầu Alpine scope cha có: openTrailer(), trailerOpen
--}}
<div class="max-w-6xl mx-auto">
    <div class="mica-card rounded-3xl overflow-hidden border border-white/8">
        <div class="flex flex-col lg:flex-row">

            {{-- ── Poster (click để xem trailer) ── --}}
            <div class="flex-shrink-0 lg:w-72 xl:w-80">
                <div class="relative aspect-[2/3] lg:h-full lg:aspect-auto
                            group cursor-pointer">
                    <img src="{{ $movie['poster'] }}"
                         alt="{{ $movie['title'] }}"
                         class="w-full h-full object-cover
                                transition-transform duration-500 group-hover:scale-105">
                </div>
            </div>

            {{-- ── Nội dung chính ── --}}
            <div class="flex-1 p-7 lg:p-10 flex flex-col gap-6">

                {{-- Badges --}}
                <div class="flex items-center gap-2.5 flex-wrap">
                    @if($movie['status'] === 'now_showing')
                        <span class="text-xs font-bold tracking-widest uppercase px-3 py-1.5
                                     rounded-xl bg-emerald-500/15 border border-emerald-500/30
                                     text-emerald-400">
                            Đang chiếu
                        </span>
                    @else
                        <span class="text-xs font-bold tracking-widest uppercase px-3 py-1.5
                                     rounded-xl bg-amber-500/15 border border-amber-500/30
                                     text-amber-400">
                            Sắp chiếu
                        </span>
                    @endif

                    <span class="text-xs font-bold tracking-wider uppercase px-3 py-1.5
                                 rounded-xl bg-white/5 border border-white/10 text-white/50">
                        {{ $movie['rating'] }}
                    </span>

                    @if($movie['genres'])
                        @foreach($movie['genres']->take(3) as $genre)
                            <span class="text-xs px-2.5 py-1 rounded-lg
                                         bg-white/5 border border-white/8 text-white/45">
                                {{ $genre->name }}
                            </span>
                        @endforeach
                    @endif
                </div>

                {{-- Tiêu đề --}}
                <div>
                    <h1 class="font-['Playfair_Display'] text-3xl lg:text-4xl font-black
                               leading-tight tracking-tight text-white mb-1">
                        {{ $movie['title'] }}
                    </h1>
                    <p class="text-sm text-white/35 font-medium italic">
                        {{ $movie['original'] }}
                    </p>
                </div>

                {{-- Stats --}}
                <div class="flex items-center gap-6 flex-wrap">
                    {{-- Score --}}
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center p-0.5"
                             style="background: conic-gradient(
                                 var(--accent) calc({{ $movie['score'] }} / 10 * 360deg),
                                 rgba(255,255,255,.1) 0deg)">
                            <div class="w-full h-full rounded-full bg-[#12121c]
                                        flex items-center justify-center">
                                <span class="text-sm font-black" style="color:var(--accent)">
                                    {{ $movie['score'] }}
                                </span>
                            </div>
                        </div>
                        <div>
                            <div class="text-xs text-white/40">Điểm IMDb</div>
                            <div class="text-xs text-white/25">{{ $movie['votes'] }} lượt</div>
                        </div>
                    </div>

                    <div class="h-8 w-px bg-white/8 hidden sm:block"></div>

                    <div>
                        <div class="text-xs text-white/40 mb-0.5">Thời lượng</div>
                        <div class="text-sm font-semibold">{{ $movie['duration'] }} phút</div>
                    </div>

                    <div class="h-8 w-px bg-white/8 hidden sm:block"></div>

                    <div>
                        <div class="text-xs text-white/40 mb-0.5">Khởi chiếu</div>
                        <div class="text-sm font-semibold">{{ $movie['release_date'] }}</div>
                    </div>

                    <div class="h-8 w-px bg-white/8 hidden sm:block"></div>

                    <div>
                        <div class="text-xs text-white/40 mb-0.5">Đạo diễn</div>
                        <div class="text-sm font-semibold">{{ $movie['director'] }}</div>
                    </div>
                </div>

                {{-- Mô tả --}}
                <p class="text-sm leading-[1.9] text-white/55 max-w-2xl">
                    {{ $movie['desc'] }}
                </p>

                {{-- Actions --}}
                <div class="flex items-center gap-4 flex-wrap pt-2">
                    <a href="{{ route('movies.booking', $movie['slug']) }}"
                       class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-2xl
                              font-bold text-sm text-[#080810]
                              transition-all duration-200 hover:opacity-90
                              hover:-translate-y-0.5"
                       style="background: var(--accent);
                              box-shadow: 0 4px 24px rgba(232,184,75,.4)">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20 12v-2h-2V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v10a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-3h2v-2zM14 17H4V7h10z"/>
                        </svg>
                        Mua Vé Ngay
                    </a>

                    <button @click="openTrailer()"
                            class="inline-flex items-center gap-2.5 px-7 py-3.5 rounded-2xl
                                   bg-white/5 border border-white/12 text-white/80
                                   font-semibold text-sm backdrop-blur-sm
                                   transition-all duration-200 hover:bg-white/9
                                   hover:border-white/22">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor"
                             stroke-width="2" viewBox="0 0 24 24">
                            <polygon points="5 3 19 12 5 21 5 3"/>
                        </svg>
                        Xem Trailer
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>