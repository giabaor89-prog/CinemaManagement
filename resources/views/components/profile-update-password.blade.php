{{--
    Component: x-profile-update-password
    ─────────────────────────────────────────────────────────
    Card collapsible để đổi mật khẩu (yêu cầu MK hiện tại)
    + nút "Quên mật khẩu?" → mở x-forgot-password-modal

    Dùng trong: profile/show.blade.php
    Phụ thuộc: x-forgot-password-modal (gọi riêng bên ngoài
                component này, truyền qua Alpine store hoặc
                biến parent scope)
    ─────────────────────────────────────────────────────────
--}}

<div class="mica rounded-3xl border border-white/8 p-6"
     x-data="{
         open:          {{ session('open_password_form') || $errors->hasAny(['current_password','password']) || session('password_success') ? 'true' : 'false' }},
         showCurrentPw: false,
         showNewPw:     false,
         showConfirmPw: false,
     }">

    {{-- Toggle header --}}
    <button @click="open = !open"
            class="w-full flex items-center justify-between group">
        <h2 class="font-semibold text-base text-white/85 flex items-center gap-2">
            <svg class="w-4 h-4 text-white/40" fill="none" stroke="currentColor"
                 stroke-width="2" viewBox="0 0 24 24">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
            Đổi mật khẩu
        </h2>
        <svg class="w-4 h-4 text-white/30 transition-transform duration-200"
             :class="open ? 'rotate-180' : ''"
             fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M6 9l6 6 6-6"/>
        </svg>
    </button>

    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="mt-5">

        {{-- Success --}}
        @if(session('password_success'))
            <div class="flex items-center gap-2.5 px-4 py-3 rounded-2xl mb-4
                        bg-emerald-500/10 border border-emerald-500/25">
                <svg class="w-4 h-4 text-emerald-400 flex-shrink-0" fill="none"
                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="text-sm text-emerald-400">{{ session('password_success') }}</span>
            </div>
        @endif

        <form method="POST" action="{{ route('profile.update-password') }}"
              class="space-y-4">
            @csrf
            @method('PATCH')

            {{-- Mật khẩu hiện tại --}}
            <div>
                <label class="text-xs font-semibold text-white/45
                              uppercase tracking-wide block mb-1.5">
                    Mật khẩu hiện tại
                </label>
                <div class="relative">
                    <input :type="showCurrentPw ? 'text' : 'password'"
                           name="current_password"
                           placeholder="Nhập mật khẩu hiện tại"
                           class="w-full px-4 py-3 pr-11 rounded-2xl border text-sm
                                  text-white/85 placeholder-white/25 outline-none
                                  transition-all duration-200 focus:ring-2
                                  {{ $errors->has('current_password')
                                      ? 'border-red-500/60 bg-red-500/5 focus:ring-red-500/20'
                                      : 'border-white/10 bg-white/5 focus:border-[rgba(232,184,75,.6)] focus:ring-[rgba(232,184,75,.15)]' }}">
                    <button type="button" @click="showCurrentPw = !showCurrentPw"
                            class="absolute right-3.5 top-1/2 -translate-y-1/2
                                   text-white/30 hover:text-white/60 transition-colors">
                        <svg x-show="!showCurrentPw" class="w-4 h-4" fill="none"
                             stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg x-show="showCurrentPw" class="w-4 h-4" fill="none"
                             stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8
                                     a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24
                                     A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8
                                     a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07
                                     a3 3 0 1 1-4.24-4.24"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
                @error('current_password')
                    <p class="text-xs text-red-400 mt-1.5 flex items-center gap-1">
                        <svg class="w-3 h-3 flex-shrink-0" fill="currentColor"
                             viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Mật khẩu mới --}}
            <div>
                <label class="text-xs font-semibold text-white/45
                              uppercase tracking-wide block mb-1.5">
                    Mật khẩu mới
                </label>
                <div class="relative">
                    <input :type="showNewPw ? 'text' : 'password'"
                           name="password"
                           placeholder="Tối thiểu 6 ký tự"
                           class="w-full px-4 py-3 pr-11 rounded-2xl border text-sm
                                  text-white/85 placeholder-white/25 outline-none
                                  transition-all duration-200 focus:ring-2
                                  {{ $errors->has('password')
                                      ? 'border-red-500/60 bg-red-500/5 focus:ring-red-500/20'
                                      : 'border-white/10 bg-white/5 focus:border-[rgba(232,184,75,.6)] focus:ring-[rgba(232,184,75,.15)]' }}">
                    <button type="button" @click="showNewPw = !showNewPw"
                            class="absolute right-3.5 top-1/2 -translate-y-1/2
                                   text-white/30 hover:text-white/60 transition-colors">
                        <svg x-show="!showNewPw" class="w-4 h-4" fill="none"
                             stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg x-show="showNewPw" class="w-4 h-4" fill="none"
                             stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8
                                     a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24
                                     A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8
                                     a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07
                                     a3 3 0 1 1-4.24-4.24"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="text-xs text-red-400 mt-1.5 flex items-center gap-1">
                        <svg class="w-3 h-3 flex-shrink-0" fill="currentColor"
                             viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- Xác nhận --}}
            <div>
                <label class="text-xs font-semibold text-white/45
                              uppercase tracking-wide block mb-1.5">
                    Xác nhận mật khẩu mới
                </label>
                <div class="relative">
                    <input :type="showConfirmPw ? 'text' : 'password'"
                           name="password_confirmation"
                           placeholder="Nhập lại mật khẩu mới"
                           class="w-full px-4 py-3 pr-11 rounded-2xl border text-sm
                                  text-white/85 placeholder-white/25 outline-none
                                  transition-all duration-200 focus:ring-2
                                  border-white/10 bg-white/5
                                  focus:border-[rgba(232,184,75,.6)]
                                  focus:ring-[rgba(232,184,75,.15)]">
                    <button type="button" @click="showConfirmPw = !showConfirmPw"
                            class="absolute right-3.5 top-1/2 -translate-y-1/2
                                   text-white/30 hover:text-white/60 transition-colors">
                        <svg x-show="!showConfirmPw" class="w-4 h-4" fill="none"
                             stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                        <svg x-show="showConfirmPw" class="w-4 h-4" fill="none"
                             stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8
                                     a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24
                                     A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8
                                     a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07
                                     a3 3 0 1 1-4.24-4.24"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between gap-3 pt-2">
                {{-- Quên mật khẩu → mở modal --}}
                <button type="button"
                        @click="showForgot = true"
                        class="text-xs transition-colors duration-200
                               hover:opacity-75 underline underline-offset-2"
                        style="color:var(--accent,#e8b84b)">
                    Quên mật khẩu?
                </button>

                <button type="submit"
                        class="px-6 py-3 rounded-2xl text-sm font-bold text-[#080810]
                               hover:opacity-90 transition-all duration-200"
                        style="background:var(--accent,#e8b84b)">
                    Đổi mật khẩu
                </button>
            </div>
        </form>

    </div>

</div>