@extends('layouts.app')

@section('title', 'Đăng ký — Lycoria')

@push('styles')
<style>
    [x-cloak] { display: none !important; }
    #mainNav, .site-footer { display: none !important; }
</style>
@endpush

@section('content')

<x-auth-card
    title="Tạo tài khoản mới"
    subtitle="Tham gia Lycoria để đặt vé và nhận ưu đãi độc quyền"
    max-width="max-w-lg">

    <form method="POST"
          action="{{ route('register.post') }}"
          x-data="{
              name:     '',
              email:    '',
              password: '',
              confirm:  '',
              isLoading: false,
              agreed: false,
              errors: {
                  name:    false,
                  email:   false,
                  password: false,
                  confirm: false,
                  agreed:  false,
              },
              get passwordStrength() {
                  if (!this.password) return 0;
                  let s = 0;
                  if (this.password.length >= 6)                    s++;
                  if (/[A-Z]/.test(this.password))                  s++;
                  if (/[0-9]/.test(this.password))                  s++;
                  if (/[^A-Za-z0-9]/.test(this.password))           s++;
                  return s;
              },
              get strengthLabel() {
                  return ['', 'Yếu', 'Trung bình', 'Tốt', 'Mạnh'][this.passwordStrength] || '';
              },
              get strengthColor() {
                  return ['','#ef4444','#f59e0b','#60a5fa','#34d399'][this.passwordStrength] || '';
              },
              validate() {
                  this.errors.name     = !this.name.trim();
                  this.errors.email    = !this.email.trim();
                  this.errors.password = !this.password.trim();
                  this.errors.confirm  = !this.confirm.trim() || this.confirm !== this.password;
                  this.errors.agreed   = !this.agreed;
                  return Object.values(this.errors).every(v => !v);
              },
              submit() {
                  if (!this.validate()) return;
                  this.isLoading = true;
                  this.$el.submit();
              }
          }"
          @submit.prevent="submit()"
          novalidate>

        @csrf

        <div class="flex flex-col gap-5">

            {{-- Tên --}}
            <x-auth-input
                label="Họ và tên"
                type="text"
                name="name"
                placeholder="Nguyễn Văn A"
                autocomplete="name"
                model="name"
                error-model="errors.name"
                error-msg="Vui lòng nhập họ và tên của bạn."
            />

            {{-- Email --}}
            <x-auth-input
                label="Địa chỉ Email"
                type="email"
                name="email"
                placeholder="you@example.com"
                autocomplete="email"
                model="email"
                error-model="errors.email"
                error-msg="Vui lòng nhập địa chỉ Email của bạn."
            />

            {{-- Password với strength indicator --}}
            <div class="flex flex-col gap-1.5">
                <x-auth-input
                    label="Mật khẩu"
                    type="password"
                    name="password"
                    placeholder="Tối thiểu 6 ký tự"
                    autocomplete="new-password"
                    model="password"
                    error-model="errors.password"
                    error-msg="Vui lòng nhập mật khẩu (tối thiểu 6 ký tự)."
                    :show-toggle="true"
                />

                {{-- Password strength bar --}}
                <div x-show="password.length > 0" x-cloak class="mt-1">
                    <div class="flex items-center gap-2">
                        <div class="flex-1 h-1 bg-white/8 rounded-full overflow-hidden">
                            <div class="h-full rounded-full transition-all duration-300"
                                 :style="`width: ${passwordStrength * 25}%;
                                          background: ${strengthColor}`">
                            </div>
                        </div>
                        <span class="text-xs font-medium transition-colors duration-300"
                              :style="`color: ${strengthColor}`"
                              x-text="strengthLabel">
                        </span>
                    </div>
                </div>
            </div>

            {{-- Confirm password --}}
            <div class="flex flex-col gap-1.5">
                <x-auth-input
                    label="Xác nhận mật khẩu"
                    type="password"
                    name="password_confirmation"
                    placeholder="Nhập lại mật khẩu"
                    autocomplete="new-password"
                    model="confirm"
                    error-model="errors.confirm"
                    error-msg="Mật khẩu xác nhận không khớp."
                    :show-toggle="true"
                />

                {{-- Match indicator --}}
                <p x-show="confirm.length > 0 && confirm === password"
                   x-cloak
                   class="flex items-center gap-1.5 text-xs text-emerald-400 font-medium">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor"
                         stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4"/>
                        <circle cx="12" cy="12" r="10"/>
                    </svg>
                    Mật khẩu khớp
                </p>
            </div>

            {{-- Terms checkbox --}}
            <div>
                <label class="flex items-start gap-3 cursor-pointer group select-none">
                    <div class="relative flex-shrink-0 mt-0.5">
                        <input type="checkbox"
                               x-model="agreed"
                               @change="errors.agreed = !agreed"
                               class="sr-only peer">
                        <div class="w-5 h-5 rounded-lg border border-white/15 bg-white/5
                                    peer-checked:bg-[rgba(232,184,75,.2)]
                                    peer-checked:border-[rgba(232,184,75,.6)]
                                    transition-all duration-200 flex items-center justify-center">
                            <svg x-show="agreed" x-cloak
                                 class="w-3 h-3" style="color:var(--accent)"
                                 fill="none" stroke="currentColor" stroke-width="3"
                                 viewBox="0 0 24 24">
                                <path d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                    </div>
                    <span class="text-sm text-white/45 leading-relaxed
                                 group-hover:text-white/60 transition-colors duration-200">
                        Tôi đồng ý với
                        <a href="{{ route('pages.terms') }}"
                            class="font-semibold hover:opacity-80 transition-opacity"
                            style="color:var(--accent)">Điều khoản sử dụng</a>
                        và
                        <a href="{{ route('pages.privacy') }}"
                            class="font-semibold hover:opacity-80 transition-opacity"
                            style="color:var(--accent)">Chính sách bảo mật</a>
                        của Lycoria.
                    </span>
                </label>

                <p x-show="errors.agreed" x-cloak
                   x-transition:enter="transition ease-out duration-200"
                   x-transition:enter-start="opacity-0 -translate-y-1"
                   x-transition:enter-end="opacity-100 translate-y-0"
                   class="flex items-center gap-1.5 text-xs text-red-400 font-medium mt-2">
                    <svg class="w-3 h-3 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                              d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                              clip-rule="evenodd"/>
                    </svg>
                    Bạn phải đồng ý với điều khoản để tiếp tục.
                </p>
            </div>

            {{-- Submit --}}
            <x-auth-button loading="isLoading" load-text="Đang tạo tài khoản...">
                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                     stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <line x1="19" y1="8" x2="19" y2="14"/>
                    <line x1="22" y1="11" x2="16" y2="11"/>
                </svg>
                Tạo tài khoản
            </x-auth-button>

        </div>

    </form>

    <x-slot name="footer">
        <p class="text-sm text-white/35">
            Đã có tài khoản?
            <a href="{{ route('login') }}"
               class="font-semibold transition-colors duration-200 hover:opacity-80"
               style="color: var(--accent)">
                Đăng nhập ngay
            </a>
        </p>
    </x-slot>

</x-auth-card>

@endsection