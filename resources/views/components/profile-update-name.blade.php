{{--
    Component: x-profile-update-name
    ─────────────────────────────────────────────────────────
    Hiển thị inline trong card thông tin cá nhân:
    - Tên hiện tại + icon bút chì → click mở inline edit
    - Input + nút Lưu + nút Hủy
    - Server error & success message tự xử lý
    ─────────────────────────────────────────────────────────
--}}

<div x-data="{
         editing: {{ $errors->has('name') || session('name_success') ? 'true' : 'false' }},
         name:    '{{ old('name', Auth::user()->name) }}',
     }">

    {{-- ── Chế độ xem ── --}}
    <div x-show="!editing" class="flex items-center gap-2 group">
        <span class="text-sm font-semibold text-white/80"
              x-text="name">
        </span>
        <button @click="editing = true"
                class="opacity-0 group-hover:opacity-100 flex items-center justify-center
                       w-6 h-6 rounded-lg text-white/30 hover:text-white/65
                       hover:bg-white/8 transition-all duration-150"
                title="Đổi tên">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                 stroke-width="2" viewBox="0 0 24 24">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
            </svg>
        </button>
    </div>

    {{-- ── Chế độ chỉnh sửa ── --}}
    <div x-show="editing"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0">

        {{-- Success --}}
        @if(session('name_success'))
            <div class="flex items-center gap-2 px-3 py-2 rounded-xl mb-3
                        bg-emerald-500/10 border border-emerald-500/25">
                <svg class="w-3.5 h-3.5 text-emerald-400 flex-shrink-0" fill="none"
                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="text-xs text-emerald-400">{{ session('name_success') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update-name') }}">
            @csrf
            @method('PATCH')

            <div class="flex items-center gap-2">
                <div class="flex-1">
                    <input type="text"
                           name="name"
                           x-model="name"
                           placeholder="Nhập tên mới"
                           autocomplete="name"
                           class="w-full px-3 py-2 rounded-xl border text-sm text-white/85
                                  placeholder-white/25 outline-none transition-all duration-200
                                  focus:ring-2
                                  {{ $errors->has('name')
                                      ? 'border-red-500/60 bg-red-500/5 focus:ring-red-500/20'
                                      : 'border-white/10 bg-white/5 focus:border-[rgba(232,184,75,.6)] focus:ring-[rgba(232,184,75,.15)]' }}">
                </div>

                {{-- Lưu --}}
                <button type="submit"
                        class="flex-shrink-0 px-3 py-2 rounded-xl text-xs font-bold
                               text-[#080810] hover:opacity-90 transition-all duration-200"
                        style="background:var(--accent,#e8b84b)">
                    Lưu
                </button>

                {{-- Hủy --}}
                <button type="button"
                        @click="editing = false; name = '{{ Auth::user()->name }}'"
                        class="flex-shrink-0 px-3 py-2 rounded-xl text-xs font-semibold
                               text-white/40 bg-white/4 border border-white/10
                               hover:text-white/65 hover:border-white/20
                               transition-all duration-200">
                    Hủy
                </button>
            </div>

            @error('name')
                <p class="text-xs text-red-400 mt-1.5 flex items-center gap-1">
                    <svg class="w-3 h-3 flex-shrink-0" fill="currentColor"
                         viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                              d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/>
                    </svg>
                    {{ $message }}
                </p>
            @enderror
        </form>
    </div>

</div>