{{--
╔══════════════════════════════════════════════════════════════════════╗
║  PARTIAL: booking-service-item.blade.php                            ║
║  Mô tả  : Một card dịch vụ trong modal — 2 cột layout              ║
║                                                                      ║
║  Props (Blade):                                                      ║
║    $service — App\Models\Service                                     ║
║    $icon    — string (emoji)                                         ║
╚══════════════════════════════════════════════════════════════════════╝
--}}

<div
    class="flex items-center gap-3 p-4 rounded-2xl transition-all duration-200"
    :class="$store.booking.getServiceQty({{ $service->id }}) > 0
        ? 'border'
        : 'border border-white/8 bg-white/3 hover:bg-white/5'"
    :style="$store.booking.getServiceQty({{ $service->id }}) > 0
        ? 'background: rgba(232,184,75,.07); border-color: rgba(232,184,75,.35);'
        : ''">

    {{-- Icon --}}
    <div class="w-10 h-10 rounded-xl flex items-center justify-center
                flex-shrink-0 text-lg"
         style="background: rgba(255,255,255,.06);"
         aria-hidden="true">
        {{ $icon ?? '🛒' }}
    </div>

    {{-- Thông tin --}}
    <div class="flex-1 min-w-0">
        <div class="text-sm font-semibold text-white/85 truncate leading-tight">
            {{ $service->name }}
        </div>
        <div class="text-xs mt-0.5"
             :class="$store.booking.getServiceQty({{ $service->id }}) > 0
                 ? 'text-[--accent]' : 'text-white/40'">
            {{ number_format($service->current_price, 0, ',', '.') }}đ
            / {{ $service->unit ?? 'cái' }}
        </div>
    </div>

    {{-- Qty control --}}
    @include('partials.booking-service-qty-control', [
        'serviceId'   => $service->id,
        'serviceName' => $service->name,
        'price'       => $service->current_price,
        'unit'        => $service->unit ?? 'cái',
    ])
</div>