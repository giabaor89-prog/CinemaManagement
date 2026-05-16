<nav class="navbar" id="mainNav">
    <a href="{{ route('home') }}" 
        class="logo"><img src="{{ asset('assets/images/brand/Lycoria-Logo.png') }}" 
        alt="Lycoria Logo" 
        class="h-20" 
        onerror="this.parentElement.textContent='Lycoria'"></a>

    <div class="nav-center">
        <div class="nav-links">
            <a href="{{ route('home') }}"
               class="{{ request()->routeIs('home') ? 'active' : '' }}">
                Trang chủ
            </a>
            <a href="{{ route('movies.now-showing') }}"
               class="{{ request()->routeIs('movies.now-showing') ? 'active' : '' }}">
                Đang chiếu
            </a>
            <a href="{{ route('movies.coming-soon') }}"
               class="{{ request()->routeIs('movies.coming-soon') ? 'active' : '' }}">
                Sắp chiếu
            </a>
        </div>
    </div>

    <div class="nav-right">
        {{-- ── Search Box với Live Dropdown ── --}}
        <div class="relative"
             x-data="{
                 query:       '',
                 results:     [],
                 loading:     false,
                 open:        false,
                 activeIdx:   -1,
                 searchUrl:   '{{ route('search.results') }}',
                 apiUrl:      '{{ route('search.suggestions') }}',
                 debounceTimer: null,

                 get hasResults() { return this.results.length > 0; },

                 // Gọi API với debounce 300ms
                 async fetchSuggestions() {
                     clearTimeout(this.debounceTimer);
                     if (this.query.trim().length < 2) {
                         this.results = [];
                         this.open    = false;
                         return;
                     }
                     this.debounceTimer = setTimeout(async () => {
                         this.loading = true;
                         try {
                             const res  = await fetch(`${this.apiUrl}?q=${encodeURIComponent(this.query)}`);
                             this.results  = await res.json();
                             this.open     = this.results.length > 0;
                             this.activeIdx = -1;
                         } catch (e) {
                             this.results = [];
                         } finally {
                             this.loading = false;
                         }
                     }, 300);
                 },

                 // Điều hướng bằng bàn phím
                 onKeydown(e) {
                     if (!this.open) return;
                     if (e.key === 'ArrowDown') {
                         e.preventDefault();
                         this.activeIdx = Math.min(this.activeIdx + 1, this.results.length - 1);
                     } else if (e.key === 'ArrowUp') {
                         e.preventDefault();
                         this.activeIdx = Math.max(this.activeIdx - 1, -1);
                     } else if (e.key === 'Enter') {
                         if (this.activeIdx >= 0 && this.results[this.activeIdx]) {
                             e.preventDefault();
                             window.location.href = this.results[this.activeIdx].url;
                         }
                         // activeIdx = -1 → submit form bình thường
                     } else if (e.key === 'Escape') {
                         this.open = false;
                         this.activeIdx = -1;
                     }
                 },

                 goToResults() {
                     if (this.query.trim().length < 2) return;
                     window.location.href = `${this.searchUrl}?q=${encodeURIComponent(this.query)}`;
                 },

                 clear() {
                     this.query     = '';
                     this.results   = [];
                     this.open      = false;
                     this.activeIdx = -1;
                 },
             }"
             @click.outside="open = false; activeIdx = -1">

            {{-- Input wrapper --}}
            <div class="search-pill"
                 :class="open ? 'border-white/20' : ''">

                {{-- Icon tìm kiếm --}}
                <button @click="goToResults()"
                        class="flex-shrink-0 text-white/30 hover:text-white/60
                               transition-colors duration-200"
                        aria-label="Tìm kiếm">
                    {{-- Spinner khi loading --}}
                    <svg x-show="loading"
                         class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor"
                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    {{-- Icon search --}}
                    <svg x-show="!loading"
                         width="14" height="14" fill="none" stroke="currentColor"
                         stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="m21 21-4.35-4.35"/>
                    </svg>
                </button>

                {{-- Input --}}
                <input type="text"
                       x-model="query"
                       @input="fetchSuggestions()"
                       @focus="query.length >= 2 && (open = hasResults)"
                       @keydown="onKeydown($event)"
                       placeholder="Tìm phim, đạo diễn..."
                       class="bg-transparent outline-none text-sm text-white/80
                              placeholder-white/25 w-full min-w-0"
                       autocomplete="off"
                       spellcheck="false">

                {{-- Nút clear --}}
                <button x-show="query.length > 0"
                        @click="clear()"
                        class="flex-shrink-0 text-white/25 hover:text-white/55
                               transition-colors duration-200 ml-1"
                        aria-label="Xóa">
                    <svg width="12" height="12" fill="none" stroke="currentColor"
                         stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- ── Dropdown kết quả gợi ý ── --}}
            <div x-show="open"
                 x-cloak
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 translate-y-1 scale-98"
                 x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 class="absolute top-full right-0 mt-2 w-80 rounded-2xl border border-white/10
                        overflow-hidden z-[200] shadow-[0_16px_48px_rgba(0,0,0,.6)]"
                 style="background:rgba(16,16,26,.97);backdrop-filter:blur(32px)">

                {{-- Danh sách gợi ý --}}
                <div class="py-2">
                    <template x-for="(movie, idx) in results" :key="movie.id">
                        <a :href="movie.url"
                           class="flex items-center gap-3 px-4 py-2.5 transition-colors duration-150
                                  cursor-pointer group"
                           :class="activeIdx === idx
                               ? 'bg-white/8'
                               : 'hover:bg-white/5'"
                           @mouseenter="activeIdx = idx">

                            {{-- Poster nhỏ --}}
                            <div class="flex-shrink-0 w-9 h-12 rounded-lg overflow-hidden
                                        border border-white/10 bg-white/5">
                                <img :src="movie.poster"
                                     :alt="movie.title"
                                     class="w-full h-full object-cover"
                                     loading="lazy"
                                     onerror="this.style.display='none'">
                            </div>

                            {{-- Info --}}
                            <div class="flex-1 min-w-0">
                                <div class="text-sm font-semibold text-white/85 truncate
                                            group-hover:text-white transition-colors"
                                     x-text="movie.title">
                                </div>
                                <div class="flex items-center gap-2 mt-0.5">
                                    <span class="text-xs text-white/35"
                                          x-text="movie.director || movie.genre || ''">
                                    </span>
                                    <span x-show="movie.year"
                                          class="text-xs text-white/25"
                                          x-text="'· ' + movie.year">
                                    </span>
                                </div>
                            </div>

                            {{-- Badge trạng thái --}}
                            <div class="flex-shrink-0">
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-md"
                                      :class="movie.status === 'now_showing'
                                          ? 'bg-emerald-500/15 text-emerald-400 border border-emerald-500/25'
                                          : 'bg-amber-500/12 text-amber-400 border border-amber-500/22'"
                                      x-text="movie.status_text">
                                </span>
                            </div>
                        </a>
                    </template>
                </div>

                {{-- Footer: Xem tất cả kết quả --}}
                <div class="border-t border-white/8 px-4 py-3">
                    <button @click="goToResults()"
                            class="w-full flex items-center justify-center gap-2 text-xs
                                   font-semibold transition-colors duration-150"
                            style="color:var(--accent,#e8b84b)">
                        <svg width="12" height="12" fill="none" stroke="currentColor"
                             stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                        Xem tất cả kết quả cho "<span x-text="query"></span>"
                    </button>
                </div>

            </div>
        </div>

        <div class="ndiv"></div>

        {{-- ✅ Dùng @auth/@guest thay vì session() --}}
        @auth
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open"
                        @click.outside="open = false"
                        class="flex items-center gap-2.5 px-3 py-1.5 rounded-xl
                               bg-white/5 border border-white/10 hover:border-white/20
                               transition-all duration-200 group">
                    <div class="w-7 h-7 rounded-lg flex items-center justify-center
                                text-xs font-black text-[#080810]"
                         style="background:var(--accent)">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <span class="text-sm font-medium text-white/70 max-w-[100px] truncate
                                 group-hover:text-white/90">
                        {{ Auth::user()->name }}
                    </span>
                    <svg class="w-3.5 h-3.5 text-white/40 transition-transform duration-200"
                         :class="open ? 'rotate-180' : ''"
                         fill="none" stroke="currentColor" stroke-width="2.5"
                         viewBox="0 0 24 24">
                        <path d="M6 9l6 6 6-6"/>
                    </svg>
                </button>

                {{-- Dropdown --}}
                <div x-show="open"
                     x-cloak
                     x-transition:enter="transition ease-out duration-200"
                     x-transition:enter-start="opacity-0 translate-y-1 scale-95"
                     x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                     x-transition:leave="transition ease-in duration-150"
                     x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                     x-transition:leave-end="opacity-0 translate-y-1 scale-95"
                     class="absolute right-0 top-full mt-2 w-52 rounded-2xl
                            border border-white/10 overflow-hidden z-50"
                     style="background:rgba(18,18,30,.95);backdrop-filter:blur(24px)">

                    {{-- Thông tin user --}}
                    <div class="px-4 py-3 border-b border-white/8">
                        <p class="text-xs font-semibold text-white/85 truncate">
                            {{ Auth::user()->name }}
                        </p>
                        <p class="text-xs text-white/35 truncate mt-0.5">
                            {{ Auth::user()->email }}
                        </p>
                    </div>

                    {{-- Menu items --}}
                    <div class="py-1.5">
                        @foreach([
                            [
                                'label' => 'Tài khoản của tôi',
                                'href'  => route('profile.show'),
                                'icon'  => 'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2 M12 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z',
                            ],
                            [
                                'label' => 'Lịch sử đặt vé',
                                'href'  => route('profile.orders'),
                                'icon'  => 'M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2 M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2 M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2',
                            ],
                        ] as $item)
                            <a href="{{ $item['href'] }}"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm
                                      text-white/60 hover:text-white/85 hover:bg-white/5
                                      transition-colors duration-150">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none"
                                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="{{ $item['icon'] }}"/>
                                </svg>
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </div>

                    {{-- Quản trị (chỉ hiện với admin) --}}
                    @if(Auth::user()->isAdmin())
                        <div class="py-1.5 border-t border-white/8">
                            <a href="{{ route('admin.dashboard') }}"
                               class="flex items-center gap-3 px-4 py-2.5 text-sm
                                      transition-colors duration-150"
                               style="color: rgba(232,184,75,.85);"
                               onmouseover="this.style.background='rgba(232,184,75,.08)'"
                               onmouseout="this.style.background='transparent'">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none"
                                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                                </svg>
                                Trang quản trị
                            </a>
                        </div>
                    @endif

                    {{-- Đăng xuất --}}
                    <div class="py-1.5 border-t border-white/8">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="flex items-center gap-3 w-full px-4 py-2.5
                                           text-sm text-red-400/80 hover:text-red-400
                                           hover:bg-red-500/8 transition-colors duration-150">
                                <svg class="w-4 h-4 flex-shrink-0" fill="none"
                                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                                    <polyline points="16 17 21 12 16 7"/>
                                    <line x1="21" y1="12" x2="9" y2="12"/>
                                </svg>
                                Đăng xuất
                            </button>
                        </form>
                    </div>
                </div>
            </div>

        @else
            {{-- Chưa đăng nhập --}}
            <a href="{{ route('login') }}" class="btn-nav btn-ghost">Đăng nhập</a>
            <a href="{{ route('register') }}" class="btn-nav btn-primary">Đăng ký</a>
        @endauth

    </div>
</nav>