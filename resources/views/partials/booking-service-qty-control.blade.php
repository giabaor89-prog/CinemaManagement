{{--
╔══════════════════════════════════════════════════════════════════════╗
║  PARTIAL: booking-service-qty-control.blade.php                     ║
║  Mô tả  : Bộ điều khiển số lượng dịch vụ                           ║
║           - Khi qty = 0: chỉ hiện nút [+]                           ║
║           - Khi qty > 0: hiện [−] [input] [+]                       ║
║           - Input box cho phép nhập trực tiếp (1–10)                ║
║           - Về 0 → tự xóa khỏi serviceItems                        ║
║                                                                      ║
║  Props (Blade):                                                      ║
║    $serviceId   — int                                               ║
║    $serviceName — string                                             ║
║    $price       — int (VND)                                         ║
║    $unit        — string                                             ║
║                                                                      ║
║  Uses Alpine.store('booking') methods directly                       ║
╚══════════════════════════════════════════════════════════════════════╝
--}}

<div class="flex items-center gap-1.5 flex-shrink-0"
     x-data="{
         get qty() { return $store.booking.getServiceQty({{ $service->id }}); },
         handleInput(e) {
             let val = parseInt(e.target.value);
             if (isNaN(val) || val < 0) val = 0;
             if (val > 10) val = 10;
             e.target.value = val;
             $store.booking.setServiceQty({{ $service->id }}, val,
                 '{{ addslashes($serviceName) }}',
                 {{ $price }},
                 '{{ addslashes($unit) }}');
         },
         handleBlur(e) {
             if (e.target.value === '' || parseInt(e.target.value) <= 0) {
                 e.target.value = '';
             }
         }
     }">

    {{-- ── Nút GIẢM — ẩn khi qty = 0 ── --}}
    <button
        x-show="qty > 0"
        @click.stop="$store.booking.decrementService({{ $service->id }},
                    '{{ addslashes($serviceName) }}',
                    {{ $price }},
                    '{{ addslashes($unit) }}')"
        class="w-8 h-8 rounded-xl flex items-center justify-center
               font-bold text-base select-none
               transition-all duration-150 hover:scale-105 active:scale-95"
        style="background: rgba(255,255,255,.08);
               border: 1px solid rgba(255,255,255,.14);
               color: rgba(255,255,255,.7);"
        aria-label="Giảm số lượng">
        <svg width="11" height="11" fill="none" stroke="currentColor"
             stroke-width="2.5" viewBox="0 0 24 24">
            <path d="M5 12h14"/>
        </svg>
    </button>

    {{-- ── Input box số lượng — ẩn khi qty = 0 ── --}}
    <div x-show="qty > 0" class="relative">
        <input
            type="number"
            min="0"
            max="10"
            :value="qty"
            @input="handleInput($event)"
            @blur="handleBlur($event)"
            @focus="$event.target.select()"
            class="w-10 h-8 rounded-xl text-center text-sm font-black
                   outline-none transition-all duration-150
                   [appearance:textfield]
                   [&::-webkit-outer-spin-button]:appearance-none
                   [&::-webkit-inner-spin-button]:appearance-none"
            style="background: rgba(232,184,75,.12);
                   border: 1px solid rgba(232,184,75,.4);
                   color: var(--accent, #e8b84b);"
            aria-label="Số lượng">
    </div>

    {{-- ── Nút TĂNG — luôn hiện ── --}}
    <button
        @click.stop="$store.booking.incrementService({{ $service->id }},
                    '{{ addslashes($serviceName) }}',
                    {{ $price }},
                    '{{ addslashes($unit) }}')"
        class="w-8 h-8 rounded-xl flex items-center justify-center
               font-bold text-base select-none
               transition-all duration-150 hover:scale-105 active:scale-95"
        :style="qty > 0
            ? 'background: rgba(232,184,75,.18); border: 1px solid rgba(232,184,75,.5); color: #e8b84b;'
            : 'background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.14); color: rgba(255,255,255,.7);'"
        aria-label="Tăng số lượng">
        <svg width="11" height="11" fill="none" stroke="currentColor"
             stroke-width="2.5" viewBox="0 0 24 24">
            <path d="M12 5v14M5 12h14"/>
        </svg>
    </button>
</div>