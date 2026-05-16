{{--
    Partial: booking-summary — thanh cố định dưới trang
    Đọc từ Alpine.store('booking')
    Cập nhật: hiển thị thêm service count
--}}
<div class="summary-bar fixed bottom-0 left-0 right-0 z-[100] px-6 py-4"
     x-data
     x-show="$store.booking.showBar && $store.booking.currentStep !== 3"
     x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-y-4"
     x-transition:enter-end="opacity-100 translate-y-0">

    <div class="max-w-5xl mx-auto flex items-center justify-between gap-4 flex-wrap">

        {{-- Thông tin đã chọn --}}
        <div class="flex items-center gap-5 flex-wrap min-w-0">

            <div class="text-xs min-w-0">
                <span class="text-white/35 block mb-0.5">Rạp</span>
                <span class="font-semibold text-white/80 text-sm truncate block max-w-[160px]"
                      x-text="$store.booking.branchName || '—'">
                </span>
            </div>

            <div class="h-8 w-px bg-white/8 hidden sm:block flex-shrink-0"></div>

            <div class="text-xs">
                <span class="text-white/35 block mb-0.5">Suất chiếu</span>
                <span class="font-semibold text-white/80 text-sm"
                      x-text="$store.booking.time
                          ? $store.booking.time + ' · ' + $store.booking.format
                          : '—'">
                </span>
            </div>

            <div class="h-8 w-px bg-white/8 hidden sm:block flex-shrink-0"></div>

            <div class="text-xs min-w-0">
                <span class="text-white/35 block mb-0.5">Ghế</span>
                <span class="font-semibold text-white/80 text-sm truncate block max-w-[200px]"
                      x-text="$store.booking.seatLabels || '—'">
                </span>
            </div>

            {{-- Dịch vụ (chỉ hiện khi > 0) --}}
            <template x-if="$store.booking.serviceItems.length > 0">
                <div class="flex items-center gap-1.5">
                    <div class="h-8 w-px bg-white/8 hidden sm:block flex-shrink-0"></div>
                    <div class="text-xs">
                        <span class="text-white/35 block mb-0.5">Dịch vụ</span>
                        <span class="font-semibold text-sm" style="color: var(--accent)"
                              x-text="$store.booking.serviceItems.length + ' món'">
                        </span>
                    </div>
                </div>
            </template>
        </div>

        {{-- Tổng tiền --}}
        <div class="flex items-center gap-5 flex-shrink-0">
            <div class="text-right">
                <span class="text-xs text-white/35 block mb-0.5">Tổng tiền</span>
                <span class="text-xl font-black" style="color: var(--accent)"
                      x-text="$store.booking.totalFormatted">
                </span>
                {{-- Badge nhỏ khi đã apply voucher — chỉ hiện ở step 2 --}}
                <template x-if="$store.booking.currentStep === 2">
                    <div x-show="voucherValid" x-cloak
                         class="text-xs text-emerald-400 mt-0.5"
                         x-text="'- ' + formatCurrency(voucherDiscount) + ' voucher'">
                    </div>
                </template>
            </div>
        </div>

    </div>
</div>