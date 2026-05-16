{{--
    Component: x-forgot-password-modal
    ─────────────────────────────────────────────────────────
    Props:
      $showVar   — tên biến Alpine để bind open/close
                   (default: 'showForgot')
      $emailVar  — tên biến Alpine chứa email
                   (default: 'forgotEmail')

    Yêu cầu Alpine scope cha khai báo:
      - biến showVar     (bool)
      - biến emailVar    (string)
      - method closeForgot() hoặc tự bind @click.self

    Route:
      - forgot.send    (POST) — gửi mã, dùng cho cả guest & auth
      - forgot.verify  (POST) — xác nhận mã & đặt MK mới

    Notes:
      - Khi user đã đăng nhập, email field bị hidden,
        server tự lấy từ Auth::user()->email
      - Khi guest, email field hiển thị để nhập
    ─────────────────────────────────────────────────────────
--}}

@props([
    'showVar'  => 'showForgot',
    'emailVar' => 'forgotEmail',
])

<div x-show="{{ $showVar }}"
     x-cloak
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     @click.self="{{ $showVar }} = false; forgotStep = 'email'; codeSent = false"
     @keydown.escape.window="{{ $showVar }} = false; forgotStep = 'email'; codeSent = false"
     class="fixed inset-0 z-[9999] flex items-center justify-center p-4"
     style="background:rgba(4,4,10,.88);backdrop-filter:blur(16px)">

    <div x-show="{{ $showVar }}"
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         x-data="{
             forgotStep: '{{ session('forgot_step', 'email') }}',
             codeSent:   {{ session('forgot_code_sent') ? 'true' : 'false' }},
         }"
         class="w-full max-w-sm rounded-3xl border border-white/10 p-7 relative"
         style="background:rgba(18,18,30,.97);backdrop-filter:blur(40px);
                box-shadow:0 24px 64px rgba(0,0,0,.7)">

        {{-- Close --}}
        <button @click="{{ $showVar }} = false; forgotStep = 'email'; codeSent = false"
                class="absolute top-4 right-4 w-8 h-8 rounded-xl flex items-center
                       justify-center text-white/35 hover:text-white/65
                       hover:bg-white/6 transition-all duration-150">
            <svg width="14" height="14" fill="none" stroke="currentColor"
                 stroke-width="2.5" viewBox="0 0 24 24">
                <path d="M18 6 6 18M6 6l12 12"/>
            </svg>
        </button>

        {{-- Icon + Title --}}
        <div style="font-size:32px;margin-bottom:10px;">🔐</div>
        <h3 class="font-['Playfair_Display'] text-xl font-black text-white mb-1">
            Quên mật khẩu?
        </h3>

        {{-- ── Bước 1: Nhập email (chỉ hiện với guest) ── --}}
        <div x-show="forgotStep === 'email'">
            <p class="text-sm text-white/40 mb-5">
                @auth
                    Chúng tôi sẽ gửi mã 6 số về email
                    <strong class="text-white/60">{{ Auth::user()->email }}</strong>.
                @else
                    Nhập email đã đăng ký. Chúng tôi sẽ gửi mã 6 số để xác nhận.
                @endauth
            </p>

            <form method="POST" 
                  action="@auth{{ route('profile.send-reset-code') }}@else{{ route('forgot.send') }}@endauth" 
                  class="space-y-4">
                @csrf

                @auth
                    {{-- Authenticated: email ẩn, server tự lấy từ Auth::user() --}}
                    <input type="hidden" name="_authenticated" value="1">
                @else
                    {{-- Guest: hiển thị input email --}}
                    <div>
                        <input type="email"
                               name="email"
                               x-bind:value="{{ $emailVar }}"
                               x-on:input="{{ $emailVar }} = $event.target.value"
                               placeholder="Email đã đăng ký"
                               autocomplete="email"
                               class="w-full px-4 py-3 rounded-2xl border text-sm
                                      text-white/85 placeholder-white/25 outline-none
                                      transition-all duration-200 focus:ring-2
                                      {{ $errors->has('email') && session('forgot_step')
                                          ? 'border-red-500/60 bg-red-500/5 focus:ring-red-500/20'
                                          : 'border-white/10 bg-white/5 focus:border-[rgba(232,184,75,.6)] focus:ring-[rgba(232,184,75,.15)]' }}">

                        @if($errors->has('email') && session('forgot_step'))
                            <p class="text-xs text-red-400 mt-1.5 flex items-center gap-1">
                                <svg class="w-3 h-3 flex-shrink-0" fill="currentColor"
                                     viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                          d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/>
                                </svg>
                                {{ $errors->first('email') }}
                            </p>
                        @endif
                    </div>
                @endauth

                <button type="submit"
                        class="w-full py-3.5 rounded-2xl font-bold text-sm text-[#080810]
                               hover:opacity-90 transition-all duration-200"
                        style="background:var(--accent,#e8b84b)">
                    📨 Gửi mã xác nhận
                </button>

                <button type="button"
                        @click="forgotStep = 'verify'; codeSent = false"
                        class="w-full text-center text-xs text-white/30
                               hover:text-white/55 transition-colors py-1">
                    Tôi đã có mã →
                </button>
            </form>
        </div>

        {{-- ── Bước 2: Nhập mã + mật khẩu mới ── --}}
        <div x-show="forgotStep === 'verify'">
            <p class="text-sm text-white/40 mb-5">
                @auth
                    Nhập mã 6 số đã gửi về
                    <strong class="text-white/60">{{ Auth::user()->email }}</strong>
                    và đặt mật khẩu mới.
                @else
                    Nhập mã 6 số đã gửi về
                    <strong class="text-white/60" x-text="{{ $emailVar }}"></strong>
                    và đặt mật khẩu mới.
                @endauth
            </p>

            {{-- Thông báo đã gửi --}}
            <div x-show="codeSent"
                 class="flex items-center gap-2 px-3.5 py-2.5 rounded-xl mb-4
                        bg-sky-500/10 border border-sky-500/20">
                <svg class="w-3.5 h-3.5 text-sky-400 flex-shrink-0" fill="none"
                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07
                             19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.18
                             2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81
                             2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27
                             a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                </svg>
                <span class="text-xs text-sky-400">Mã đã được gửi về email!</span>
            </div>

            <form method="POST" 
                  action="@auth{{ route('profile.verify-reset-code') }}@else{{ route('forgot.verify') }}@endauth" 
                  class="space-y-4">
                @csrf

                {{-- Email: ẩn với guest (hidden), không gửi với auth (server tự lấy) --}}
                @guest
                    <input type="hidden" name="email"
                           x-bind:value="{{ $emailVar }}">
                @endguest

                {{-- Mã 6 số --}}
                <div>
                    <label class="text-xs font-semibold text-white/40
                                  uppercase tracking-wide block mb-1.5">
                        Mã xác nhận (6 số)
                    </label>
                    <input type="text"
                           name="forgot_code"
                           maxlength="6"
                           inputmode="numeric"
                           pattern="[0-9]{6}"
                           placeholder="000000"
                           value="{{ old('forgot_code') }}"
                           autocomplete="one-time-code"
                           class="w-full px-4 py-3 rounded-2xl border text-center
                                  text-xl font-black tracking-[0.4em] text-white/85
                                  outline-none transition-all duration-200 focus:ring-2
                                  {{ $errors->has('forgot_code') && session('forgot_step')
                                      ? 'border-red-500/60 bg-red-500/5 focus:ring-red-500/20'
                                      : 'border-white/10 bg-white/5 focus:border-[rgba(232,184,75,.6)] focus:ring-[rgba(232,184,75,.15)]' }}">
                    @if($errors->has('forgot_code') && session('forgot_step'))
                        <p class="text-xs text-red-400 mt-1.5">
                            {{ $errors->first('forgot_code') }}
                        </p>
                    @endif
                </div>

                {{-- Mật khẩu mới --}}
                <div x-data="{ showPw: false }">
                    <label class="text-xs font-semibold text-white/40
                                  uppercase tracking-wide block mb-1.5">
                        Mật khẩu mới
                    </label>
                    <div class="relative">
                        <input :type="showPw ? 'text' : 'password'"
                               name="password"
                               placeholder="Tối thiểu 6 ký tự"
                               class="w-full px-4 py-3 pr-11 rounded-2xl border text-sm
                                      text-white/85 placeholder-white/25 outline-none
                                      transition-all duration-200 focus:ring-2
                                      border-white/10 bg-white/5
                                      focus:border-[rgba(232,184,75,.6)]
                                      focus:ring-[rgba(232,184,75,.15)]
                                      {{ $errors->has('password') && session('forgot_step')
                                          ? 'border-red-500/60 bg-red-500/5' : '' }}">
                        <button type="button" @click="showPw = !showPw"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2
                                       text-white/30 hover:text-white/60 transition-colors">
                            <svg x-show="!showPw" class="w-4 h-4" fill="none"
                                 stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                            <svg x-show="showPw" class="w-4 h-4" fill="none"
                                 stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8
                                         a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24
                                         A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8
                                         a18.5 18.5 0 0 1-2.16 3.19
                                         m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                                <line x1="1" y1="1" x2="23" y2="23"/>
                            </svg>
                        </button>
                    </div>
                    @if($errors->has('password') && session('forgot_step'))
                        <p class="text-xs text-red-400 mt-1.5">
                            {{ $errors->first('password') }}
                        </p>
                    @endif
                </div>

                {{-- Xác nhận mật khẩu --}}
                <div>
                    <label class="text-xs font-semibold text-white/40
                                  uppercase tracking-wide block mb-1.5">
                        Xác nhận mật khẩu mới
                    </label>
                    <input type="password"
                           name="password_confirmation"
                           placeholder="Nhập lại mật khẩu mới"
                           class="w-full px-4 py-3 rounded-2xl border text-sm
                                  text-white/85 placeholder-white/25 outline-none
                                  transition-all duration-200 focus:ring-2
                                  border-white/10 bg-white/5
                                  focus:border-[rgba(232,184,75,.6)]
                                  focus:ring-[rgba(232,184,75,.15)]">
                </div>

                <button type="submit"
                        class="w-full py-3.5 rounded-2xl font-bold text-sm text-[#080810]
                               hover:opacity-90 transition-all duration-200"
                        style="background:var(--accent,#e8b84b)">
                    ✅ Đặt mật khẩu mới
                </button>

                {{-- Footer actions --}}
                <div class="flex items-center justify-between pt-1">
                    @guest
                        <button type="button"
                                @click="forgotStep = 'email'"
                                class="text-xs text-white/30 hover:text-white/55
                                       transition-colors">
                            ← Thay đổi email
                        </button>
                    @else
                        <span></span>
                    @endguest

                    {{-- Gửi lại mã --}}
                    <form method="POST" action="{{ route('forgot.send') }}"
                          style="display:inline" @submit="codeSent = true">
                        @csrf
                        @auth
                            <input type="hidden" name="_authenticated" value="1">
                        @else
                            <input type="hidden" name="email"
                                   x-bind:value="{{ $emailVar }}">
                        @endauth
                        <button type="submit"
                                class="text-xs text-white/30 hover:text-white/55
                                       transition-colors underline underline-offset-2">
                            Gửi lại mã
                        </button>
                    </form>
                </div>

            </form>
        </div>

    </div>
</div>