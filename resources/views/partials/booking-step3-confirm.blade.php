{{--
╔══════════════════════════════════════════════════════════════════════╗
║  PARTIAL: booking-step3-confirm.blade.php                           ║
║  Mô tả  : Bước 3 — Xác nhận đặt vé + chọn dịch vụ + thanh toán.   ║
║                                                                      ║
║  Alpine vars cần từ scope cha (booking.blade.php):                   ║
║    step                  : number (=3 khi hiện)                      ║
║    selectedBranchName    : string                                     ║
║    selectedDate          : string                                     ║
║    selectedTime          : string                                     ║
║    selectedFormat        : string                                     ║
║    selectedSeats         : array                                      ║
║    totalPrice            : number (seats only, computed)              ║
║    grandTotal            : number (seats + services, computed)        ║
║    selectedPaymentMethod : string                                     ║
║    openDrawer()          : fn — mở booking-services-drawer           ║
║    selectPayment(method) : fn                                         ║
║    submitCheckout()      : fn                                         ║
║    formatCurrency(n)     : fn                                         ║
║                                                                      ║
║  Alpine vars từ Alpine.store('booking'):                             ║
║    serviceItems          : array                                      ║
║    serviceTotal          : getter (computed)                          ║
║    removeService(id)     : fn                                         ║
║                                                                      ║
║  Blade vars:                                                          ║
║    $movie — array (từ MovieController)                                ║
╚══════════════════════════════════════════════════════════════════════╝
--}}

<div class="max-w-2xl mx-auto"
     x-show="step === 3"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-x-4"
     x-transition:enter-end="opacity-100 translate-x-0">

    <div class="mica-card rounded-3xl border border-white/8 p-8">

        {{-- ── Tiêu đề ── --}}
        <div class="text-center mb-8">
            <div class="w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-4"
                 style="background: rgba(232,184,75,.15); border: 1px solid rgba(232,184,75,.35)">
                <svg class="w-7 h-7" style="color: var(--accent)"
                     fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h2 class="font-['Playfair_Display'] text-2xl font-black mb-1">Xác nhận đặt vé</h2>
            <p class="text-sm text-white/40">Kiểm tra lại thông tin trước khi thanh toán</p>
        </div>

        {{-- ── Tóm tắt vé ── --}}
        <div class="space-y-2.5 mb-6">

            <div class="flex justify-between p-4 bg-white/4 rounded-2xl border border-white/6">
                <span class="text-sm text-white/50">Phim</span>
                <span class="text-sm font-semibold">{{ $movie['title'] }}</span>
            </div>

            <div class="flex justify-between p-4 bg-white/4 rounded-2xl border border-white/6">
                <span class="text-sm text-white/50">Rạp</span>
                <span class="text-sm font-semibold" x-text="selectedBranchName || '—'"></span>
            </div>

            <div class="flex justify-between p-4 bg-white/4 rounded-2xl border border-white/6">
                <span class="text-sm text-white/50">Suất chiếu</span>
                <span class="text-sm font-semibold"
                      x-text="selectedTime
                          ? selectedDate + ' — ' + selectedTime + ' (' + selectedFormat + ')'
                          : '—'">
                </span>
            </div>

            <div class="flex justify-between p-4 bg-white/4 rounded-2xl border border-white/6">
                <span class="text-sm text-white/50">Ghế</span>
                <span class="text-sm font-semibold"
                      x-text="selectedSeats.map(s => s.label).join(', ') || '—'">
                </span>
            </div>

            {{-- Tiền vé --}}
            <div class="flex justify-between p-4 bg-white/4 rounded-2xl border border-white/6">
                <span class="text-sm text-white/50">Tiền vé</span>
                <span class="text-sm font-semibold" x-text="formatCurrency(totalPrice)"></span>
            </div>
        </div>

        {{-- ══════════════════════════════════════════
             SECTION DỊCH VỤ ĐI KÈM
        ══════════════════════════════════════════ --}}
        <div class="mb-6">
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h3 class="text-sm font-bold text-white/80">Dịch vụ đi kèm</h3>
                    <p class="text-xs text-white/35 mt-0.5">Bắp, nước, kính 3D... (tuỳ chọn)</p>
                </div>

                {{-- Nút mở drawer --}}
                <button
                    @click="openDrawer()"
                    class="flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold
                           transition-all duration-200"
                    :style="$store.booking.serviceItems.length > 0
                        ? 'background: rgba(232,184,75,.15); border: 1px solid rgba(232,184,75,.4); color: #e8b84b;'
                        : 'background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12); color: rgba(255,255,255,.6);'">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                         stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 5v14M5 12h14"/>
                    </svg>
                    <span x-text="$store.booking.serviceItems.length > 0 ? 'Sửa dịch vụ' : 'Thêm dịch vụ'"></span>
                </button>
            </div>

            {{-- Hiển thị items đã chọn (hoặc placeholder) --}}
            <div x-show="$store.booking.serviceItems.length === 0"
                 class="flex items-center gap-3 p-4 rounded-2xl border border-dashed border-white/12
                        bg-white/2 text-sm text-white/30 cursor-pointer"
                 @click="openDrawer()">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor"
                     stroke-width="1.5" viewBox="0 0 24 24">
                    <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                Nhấn để chọn bắp rang, nước uống...
            </div>

            <div x-show="$store.booking.serviceItems.length > 0" x-cloak class="space-y-2">
                <template x-for="item in $store.booking.serviceItems" :key="item.id">
                    <div class="flex items-center justify-between p-3.5 rounded-2xl"
                         style="background: rgba(232,184,75,.06);
                                border: 1px solid rgba(232,184,75,.2);">
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-medium text-white/75"
                                  x-text="item.qty + '× ' + item.name">
                            </span>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-semibold" style="color: var(--accent)"
                                  x-text="formatCurrency(item.price * item.qty)">
                            </span>
                            {{-- Nút xoá nhanh không cần mở drawer --}}
                            <button @click.stop="$store.booking.removeService(item.id)"
                                    class="w-6 h-6 rounded-lg flex items-center justify-center
                                           text-white/30 hover:text-red-400 hover:bg-red-500/10
                                           transition-all duration-150">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                                     stroke-width="2.5" viewBox="0 0 24 24">
                                    <path d="M18 6 6 18M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </template>

                {{-- Nút chỉnh sửa khi đã có items --}}
                <button @click="openDrawer()"
                        class="w-full py-2 rounded-xl text-xs font-semibold text-white/35
                               hover:text-white/55 border border-dashed border-white/10
                               hover:border-white/20 transition-all duration-150">
                    + Thêm/sửa dịch vụ
                </button>
            </div>
        </div>

        {{-- ── Tổng cộng (ghế + dịch vụ) ── --}}
        <div class="mb-6">

            {{-- Dòng giảm giá dịch vụ (chỉ hiện khi có) --}}
            <div x-show="$store.booking.serviceTotal > 0" x-cloak
                 class="flex justify-between p-3 mb-2 rounded-xl bg-white/3 text-sm">
                <span class="text-white/45">Dịch vụ</span>
                <span class="font-medium text-white/70"
                      x-text="formatCurrency($store.booking.serviceTotal)">
                </span>
            </div>

            {{-- Dòng voucher discount (chỉ hiện khi đã apply) --}}
            <div x-show="voucherValid" x-cloak
                 class="flex justify-between p-3 mb-2 rounded-xl bg-white/3 text-sm">
                <span class="text-emerald-400 flex items-center gap-1.5">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor"
                         stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M9 12l2 2 4-4"/>
                    </svg>
                    Mã giảm giá
                    (<span class="font-mono font-bold" x-text="voucherCode"></span>)
                </span>
                <span class="font-semibold text-emerald-400"
                      x-text="'- ' + formatCurrency(voucherDiscount)">
                </span>
            </div>

            {{-- Grand total --}}
            <div class="flex justify-between p-4 rounded-2xl"
                 style="background: rgba(232,184,75,.1); border: 1px solid rgba(232,184,75,.3);">
                <span class="text-sm font-bold" style="color: var(--accent)">Tổng cộng</span>
                <span class="text-lg font-black" style="color: var(--accent)"
                      x-text="formatCurrency(grandTotal)">
                </span>
            </div>
        </div>

        @include('partials.booking-voucher-input')

        {{-- ── Phương thức thanh toán ── --}}
        <p class="text-xs text-white/40 font-medium tracking-wider uppercase mb-3">
            Phương thức thanh toán
        </p>
        <div class="grid grid-cols-2 gap-3 mb-6">

            <button @click="selectPayment('transfer')"
                    :class="selectedPaymentMethod === 'transfer'
                        ? 'border-[rgba(232,184,75,.6)] bg-[rgba(232,184,75,.1)]'
                        : 'border-white/10 bg-white/4 hover:border-white/20'"
                    class="flex flex-col items-center gap-2 p-4 rounded-2xl border
                           transition-all duration-200">
                <svg class="w-6 h-6"
                     :class="selectedPaymentMethod === 'transfer' ? 'text-[--accent]' : 'text-white/40'"
                     fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                </svg>
                <span class="text-xs font-semibold">Chuyển khoản</span>
            </button>

            <button @click="selectPayment('cash')"
                    :class="selectedPaymentMethod === 'cash'
                        ? 'border-[rgba(232,184,75,.6)] bg-[rgba(232,184,75,.1)]'
                        : 'border-white/10 bg-white/4 hover:border-white/20'"
                    class="flex flex-col items-center gap-2 p-4 rounded-2xl border
                           transition-all duration-200">
                <svg class="w-6 h-6"
                     :class="selectedPaymentMethod === 'cash' ? 'text-[--accent]' : 'text-white/40'"
                     fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="text-xs font-semibold">Tiền mặt</span>
            </button>
        </div>

        {{-- ── Nút submit ── --}}
        <button
            @click="submitCheckout()"
            :disabled="!selectedPaymentMethod"
            :class="selectedPaymentMethod
                ? 'text-[#080810] cursor-pointer hover:opacity-90'
                : 'bg-white/5 text-white/25 cursor-not-allowed border border-white/8'"
            :style="selectedPaymentMethod
                ? 'background:var(--accent);box-shadow:0 4px 20px var(--accent-glow)'
                : ''"
            class="w-full py-4 rounded-2xl font-bold text-sm transition-all duration-200">
            Xác nhận & thanh toán
        </button>

        {{-- ── Footer: quay lại ── --}}
        <button
            @click="step = 2"
            class="w-full mt-3 py-3 rounded-2xl font-semibold text-sm
                   bg-white/5 border border-white/10 text-white/60
                   hover:text-white/85 hover:border-white/20
                   transition-all duration-200">
            Quay lại chọn ghế
        </button>

    </div>
</div>