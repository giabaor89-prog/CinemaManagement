{{--
╔══════════════════════════════════════════════════════════════════════╗
║  PARTIAL: booking-step2-seats.blade.php                             ║
║  Mô tả  : Bước 2 — Sơ đồ ghế, chọn ghế trước khi sang bước 3.     ║
║                                                                      ║
║  Alpine vars cần từ scope cha:                                        ║
║    step            : number                                           ║
║    selectedSeats   : array                                            ║
║    toggleSeat()    : fn                                               ║
║    isSeatSelected(): fn                                               ║
║    goToStep3()     : fn                                               ║
║                                                                      ║
║  Blade vars:                                                          ║
║    $seatMap  — array 2D từ SeatRepository                            ║
║    $pricing  — array { base_price, multipliers }                      ║
╚══════════════════════════════════════════════════════════════════════╝
--}}

<div class="max-w-5xl mx-auto"
     x-show="step === 2"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 translate-x-4"
     x-transition:enter-end="opacity-100 translate-x-0">

    <div class="mica-card rounded-3xl border border-white/8 p-7 lg:p-10">

        {{-- Màn hình chiếu --}}
        <div class="relative mb-10">
            <div class="h-1.5 mx-auto w-3/4 rounded-full"
                 style="background: linear-gradient(90deg,
                     transparent, rgba(232,184,75,.5),
                     rgba(255,255,255,.6),
                     rgba(232,184,75,.5), transparent);
                     box-shadow: 0 0 30px rgba(255,255,255,.2),
                                 0 4px 20px rgba(0,0,0,.5);">
            </div>
            <p class="text-center text-xs text-white/25 font-bold
                       tracking-[.25em] uppercase mt-3">
                Màn hình chiếu
            </p>
        </div>

        {{-- Seat layout component --}}
        <x-seat-layout :seat-map="$seatMap" :pricing="$pricing" />

        {{-- Chú thích --}}
        <div class="flex items-center justify-center flex-wrap gap-5 mt-8 pt-6
                    border-t border-white/6">
            @foreach([
                ['seat-std',      'w-7 h-7',    'Thường'],
                ['seat-vip',      'w-7 h-7',    'VIP'],
                ['seat-premium',  'w-7 h-7',    'Premium'],
                ['seat-sweetbox', 'w-14 h-7',   'Sweetbox'],
                ['seat-occupied', 'w-7 h-7',    'Đã bán'],
                ['seat-selected border border-[--accent]', 'w-7 h-7', 'Đang chọn'],
            ] as [$cls, $size, $label])
                <div class="flex items-center gap-2">
                    <div class="{{ $cls }} {{ $size }} rounded-lg"></div>
                    <span class="text-xs text-white/40">{{ $label }}</span>
                </div>
            @endforeach
        </div>

        {{-- Navigation --}}
        <div class="flex justify-between gap-3 mt-8 pt-6 border-t border-white/6">
            <button @click="step = 1"
                    class="flex items-center gap-2 px-6 py-3 rounded-2xl
                           bg-white/5 border border-white/10 text-sm font-semibold
                           text-white/60 hover:text-white/85 hover:border-white/20
                           transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                     stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M19 12H5M12 5l-7 7 7 7"/>
                </svg>
                Quay lại
            </button>

            <button @click="goToStep3()"
                    :disabled="selectedSeats.length === 0"
                    :class="selectedSeats.length > 0
                        ? 'text-[#080810] cursor-pointer hover:opacity-90'
                        : 'bg-white/5 text-white/25 cursor-not-allowed border border-white/8'"
                    :style="selectedSeats.length > 0
                        ? 'background: var(--accent); box-shadow: 0 4px 20px var(--accent-glow)'
                        : ''"
                    class="flex items-center gap-2 px-7 py-3 rounded-2xl
                           font-bold text-sm transition-all duration-200">
                Tiếp: Xác nhận
                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                     stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    </div>
</div>