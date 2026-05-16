{{--
╔══════════════════════════════════════════════════════════════════════╗
║  PARTIAL: booking-voucher-input.blade.php                           ║
║  Mô tả  : Ô nhập mã voucher trong Step 3 — Booking                 ║
║                                                                      ║
║  Yêu cầu Alpine scope cha (booking.blade.php) có:                   ║
║    voucherCode      : string  — mã user nhập                        ║
║    voucherDiscount  : number  — discount amount (0 nếu chưa apply)  ║
║    voucherMessage   : string  — thông báo thành công/lỗi            ║
║    voucherValid     : bool    — trạng thái sau khi apply            ║
║    voucherLoading   : bool    — đang gọi AJAX                       ║
║    applyVoucher()   : fn      — gọi AJAX check                      ║
║    removeVoucher()  : fn      — xóa voucher đã apply                ║
╚══════════════════════════════════════════════════════════════════════╝
--}}

<div class="mb-6">

    {{-- Label --}}
    <p class="text-xs text-white/40 font-medium tracking-wider uppercase mb-3">
        Mã giảm giá
    </p>

    {{-- Input row — ẩn khi đã apply thành công --}}
    <div x-show="!voucherValid" class="flex gap-2">

        <div class="relative flex-1">
            <input
                type="text"
                x-model="voucherCode"
                @keydown.enter.prevent="applyVoucher()"
                placeholder="Nhập mã giảm giá..."
                maxlength="50"
                :disabled="voucherLoading"
                :class="voucherMessage && !voucherValid && voucherCode
                    ? 'border-red-500/60 bg-red-500/5'
                    : 'border-white/10 bg-white/5'"
                class="w-full px-4 py-3 rounded-2xl border text-sm
                       text-white/85 placeholder-white/25 outline-none
                       transition-all duration-200 focus:ring-2
                       focus:border-[rgba(232,184,75,.6)] focus:ring-[rgba(232,184,75,.15)]
                       uppercase tracking-widest font-semibold
                       disabled:opacity-50 disabled:cursor-not-allowed">

            {{-- Spinner khi loading --}}
            <div x-show="voucherLoading" x-cloak
                 class="absolute right-3.5 top-1/2 -translate-y-1/2">
                <svg class="w-4 h-4 animate-spin text-white/30"
                     fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10"
                            stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
            </div>
        </div>

        {{-- Nút Áp dụng --}}
        <button
            @click="applyVoucher()"
            :disabled="voucherLoading || voucherCode.trim().length < 2"
            class="flex-shrink-0 px-5 py-3 rounded-2xl text-sm font-bold
                   transition-all duration-200
                   disabled:opacity-40 disabled:cursor-not-allowed"
            :style="voucherCode.trim().length >= 2 && !voucherLoading
                ? 'background: rgba(232,184,75,.18); border: 1px solid rgba(232,184,75,.5); color: #e8b84b;'
                : 'background: rgba(255,255,255,.05); border: 1px solid rgba(255,255,255,.1); color: rgba(255,255,255,.35);'">
            Áp dụng
        </button>
    </div>

    {{-- Thông báo lỗi --}}
    <div x-show="voucherMessage && !voucherValid && voucherCode"
         x-cloak
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         class="flex items-center gap-2 mt-2 text-xs text-red-400">
        <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor"
             stroke-width="2" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10"/>
            <line x1="12" y1="8" x2="12" y2="12"/>
            <line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
        <span x-text="voucherMessage"></span>
    </div>

    {{-- Badge voucher đã apply thành công --}}
    <div x-show="voucherValid"
         x-cloak
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         class="flex items-center justify-between gap-3 px-4 py-3 rounded-2xl"
         style="background: rgba(52,211,153,.08);
                border: 1px solid rgba(52,211,153,.25);">

        <div class="flex items-center gap-3 min-w-0">
            {{-- Icon check --}}
            <div class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0"
                 style="background: rgba(52,211,153,.15);">
                <svg class="w-4 h-4 text-emerald-400" fill="none" stroke="currentColor"
                     stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4"/>
                </svg>
            </div>

            <div class="min-w-0">
                <div class="text-sm font-bold text-emerald-400 truncate"
                     x-text="'Mã ' + voucherCode + ' đã được áp dụng'">
                </div>
                <div class="text-xs text-emerald-400/70 mt-0.5"
                     x-text="voucherMessage">
                </div>
            </div>
        </div>

        {{-- Nút xóa --}}
        <button @click="removeVoucher()"
                class="flex-shrink-0 w-7 h-7 rounded-lg flex items-center justify-center
                       text-emerald-400/50 hover:text-red-400 hover:bg-red-500/10
                       transition-all duration-150"
                title="Xóa mã giảm giá">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                 stroke-width="2.5" viewBox="0 0 24 24">
                <path d="M18 6 6 18M6 6l12 12"/>
            </svg>
        </button>
    </div>

</div>