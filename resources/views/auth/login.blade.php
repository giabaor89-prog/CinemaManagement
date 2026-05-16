@extends('layouts.app')

@section('title', 'Đăng nhập — Lycoria')

@push('styles')
<style>
    [x-cloak] { display: none !important; }
    #mainNav, .site-footer { display: none !important; }
</style>
@endpush

@section('content')

<x-auth-card
    title="Chào mừng trở lại"
    subtitle="Đăng nhập để đặt vé và quản lý tài khoản của bạn">

    <div x-data="{
             email:      '{{ old('email') }}',
             password:   '',
             isLoading:  false,
             showForgot: {{ session('forgot_step') ? 'true' : 'false' }},
             forgotEmail:'{{ session('forgot_email', old('email', '')) }}',
             errors: { email: false, password: false },

             validate() {
                 this.errors.email    = !this.email.trim();
                 this.errors.password = !this.password.trim();
                 return !this.errors.email && !this.errors.password;
             },
             submit() {
                 if (!this.validate()) return;
                 this.isLoading = true;
                 document.getElementById('loginForm').submit();
             },
         }">

        {{-- Flash success --}}
        @if(session('success'))
            <div class="mb-5 flex items-start gap-3 px-4 py-3.5 rounded-2xl
                        bg-emerald-500/10 border border-emerald-500/25">
                <svg class="w-4 h-4 text-emerald-400 flex-shrink-0 mt-0.5" fill="none"
                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="text-sm text-emerald-400">{{ session('success') }}</span>
            </div>
        @endif

        {{-- Lỗi credentials --}}
        @if($errors->has('credentials'))
            <div class="mb-5 flex items-start gap-3 px-4 py-3.5 rounded-2xl
                        bg-red-500/10 border border-red-500/25">
                <svg class="w-4 h-4 text-red-400 flex-shrink-0 mt-0.5" fill="none"
                     stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/>
                    <line x1="12" y1="8" x2="12" y2="12"/>
                    <line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span class="text-sm text-red-400">{{ $errors->first('credentials') }}</span>
            </div>
        @endif

        {{-- ── Form đăng nhập ── --}}
        <form id="loginForm"
              method="POST"
              action="{{ route('login.post') }}"
              novalidate>
            @csrf

            <div class="flex flex-col gap-5">

                {{-- Email --}}
                <div class="flex flex-col gap-1.5">
                    <label class="text-xs font-semibold text-white/55 tracking-wide uppercase">
                        Địa chỉ Email
                    </label>
                    <input type="email"
                           name="email"
                           x-model="email"
                           placeholder="you@example.com"
                           autocomplete="email"
                           @blur="errors.email = !email.trim()"
                           :class="errors.email
                               ? 'border-red-500/60 bg-red-500/5 focus:ring-red-500/20'
                               : 'border-white/10 bg-white/5 focus:border-[rgba(232,184,75,.6)] focus:ring-[rgba(232,184,75,.15)]'"
                           class="w-full px-4 py-3.5 rounded-2xl border text-sm text-white/85
                                  placeholder-white/25 outline-none transition-all duration-200
                                  focus:ring-2">
                    <p x-show="errors.email" x-cloak
                       x-transition:enter="transition ease-out duration-200"
                       x-transition:enter-start="opacity-0 -translate-y-1"
                       x-transition:enter-end="opacity-100 translate-y-0"
                       class="flex items-center gap-1.5 text-xs text-red-400 font-medium">
                        <svg class="w-3 h-3 flex-shrink-0" fill="currentColor"
                             viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/>
                        </svg>
                        Vui lòng nhập địa chỉ Email của bạn.
                    </p>
                </div>

                {{-- Password --}}
                <div class="flex flex-col gap-1.5" x-data="{ showPw: false }">
                    <label class="text-xs font-semibold text-white/55 tracking-wide uppercase">
                        Mật khẩu
                    </label>
                    <div class="relative">
                        <input :type="showPw ? 'text' : 'password'"
                               name="password"
                               x-model="password"
                               placeholder="Nhập mật khẩu"
                               autocomplete="current-password"
                               @blur="errors.password = !password.trim()"
                               :class="errors.password
                                   ? 'border-red-500/60 bg-red-500/5 focus:ring-red-500/20'
                                   : 'border-white/10 bg-white/5 focus:border-[rgba(232,184,75,.6)] focus:ring-[rgba(232,184,75,.15)]'"
                               class="w-full px-4 py-3.5 pr-11 rounded-2xl border text-sm
                                      text-white/85 placeholder-white/25 outline-none
                                      transition-all duration-200 focus:ring-2">
                        <button type="button" @click="showPw = !showPw"
                                class="absolute right-3.5 top-1/2 -translate-y-1/2
                                       text-white/30 hover:text-white/60 transition-colors p-1">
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
                                         a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07
                                         a3 3 0 1 1-4.24-4.24"/>
                                <line x1="1" y1="1" x2="23" y2="23"/>
                            </svg>
                        </button>
                    </div>
                    <p x-show="errors.password" x-cloak
                       x-transition:enter="transition ease-out duration-200"
                       x-transition:enter-start="opacity-0 -translate-y-1"
                       x-transition:enter-end="opacity-100 translate-y-0"
                       class="flex items-center gap-1.5 text-xs text-red-400 font-medium">
                        <svg class="w-3 h-3 flex-shrink-0" fill="currentColor"
                             viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"/>
                        </svg>
                        Vui lòng nhập mật khẩu của bạn.
                    </p>
                </div>

                {{-- Remember + Quên MK --}}
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2.5 cursor-pointer select-none group">
                        <input type="checkbox" name="remember"
                               class="w-4 h-4 rounded accent-[#e8b84b]">
                        <span class="text-sm text-white/45 group-hover:text-white/60
                                     transition-colors duration-200">
                            Ghi nhớ đăng nhập
                        </span>
                    </label>

                    <button type="button"
                            @click="showForgot = true; forgotEmail = email"
                            class="text-sm font-medium hover:opacity-75 transition-opacity"
                            style="color:var(--accent,#e8b84b)">
                        Quên mật khẩu?
                    </button>
                </div>

                {{-- Submit --}}
                <button type="button"
                        @click="submit()"
                        :disabled="isLoading"
                        class="w-full flex items-center justify-center gap-2.5 px-6 py-3.5
                               rounded-2xl font-bold text-sm text-[#080810]
                               transition-all duration-200 hover:opacity-90
                               disabled:opacity-50 disabled:cursor-not-allowed"
                        style="background:var(--accent,#e8b84b);
                               box-shadow:0 4px 20px rgba(232,184,75,.35)">
                    <svg x-show="isLoading" x-cloak
                         class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor"
                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    <span x-show="isLoading" x-cloak>Đang đăng nhập...</span>
                    <span x-show="!isLoading">
                        <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor"
                             stroke-width="2.5" viewBox="0 0 24 24">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                            <polyline points="10 17 15 12 10 7"/>
                            <line x1="15" y1="12" x2="3" y2="12"/>
                        </svg>
                        Đăng nhập
                    </span>
                </button>

            </div>
        </form>

        {{-- ── Modal Quên MK (component dùng chung) ── --}}
        <x-forgot-password-modal show-var="showForgot" email-var="forgotEmail" />

    </div>

    <x-slot name="footer">
        <p class="text-sm text-white/35">
            Chưa có tài khoản?
            <a href="{{ route('register') }}"
               class="font-semibold hover:opacity-80 transition-opacity"
               style="color:var(--accent)">
                Đăng ký ngay
            </a>
        </p>
    </x-slot>

</x-auth-card>

@endsection