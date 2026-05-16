{{--
╔══════════════════════════════════════════════════════════════════════╗
║  PARTIAL: booking-services-drawer.blade.php                         ║
║  Mô tả  : Centered modal (không phải full-width drawer) để chọn    ║
║           dịch vụ đi kèm — rộng hơn booking card một chút          ║
║                                                                      ║
║  Alpine scope cha phải có:                                           ║
║    drawerOpen      : bool                                            ║
║    openDrawer()    : fn                                              ║
║    closeDrawer()   : fn                                              ║
╚══════════════════════════════════════════════════════════════════════╝
--}}

{{-- ── Backdrop ── --}}
<div
    x-show="drawerOpen"
    x-cloak
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    @click="closeDrawer()"
    class="fixed inset-0 z-[300]"
    style="background: rgba(4,4,10,.80); backdrop-filter: blur(10px);"
    aria-hidden="true">
</div>

{{-- ── Modal panel — centered, rộng hơn booking card (max-w-3xl) ── --}}
<div
    x-show="drawerOpen"
    x-cloak
    x-transition:enter="transition ease-out duration-250"
    x-transition:enter-start="opacity-0 scale-95 translate-y-4"
    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
    x-transition:leave="transition ease-in duration-180"
    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
    x-transition:leave-end="opacity-0 scale-95 translate-y-4"
    @keydown.escape.window="closeDrawer()"
    class="fixed inset-0 z-[400] flex items-center justify-center p-4 pointer-events-none">

    {{-- Panel — max-w-3xl ≈ 768px, booking card là max-w-2xl ≈ 672px ── --}}
    <div
        class="w-full max-w-3xl flex flex-col pointer-events-auto"
        style="max-height: 85vh;
               background: rgba(16,16,26,.98);
               backdrop-filter: blur(40px) saturate(180%);
               border: 1px solid rgba(255,255,255,.1);
               border-radius: 24px;
               box-shadow: 0 24px 72px rgba(0,0,0,.7),
                           inset 0 1px 0 rgba(255,255,255,.06);">

        {{-- ── Header modal ── --}}
        <div class="flex items-center justify-between px-7 pt-6 pb-5 flex-shrink-0"
             style="border-bottom: 1px solid rgba(255,255,255,.07)">

            <div>
                <h3 class="font-['Playfair_Display'] text-xl font-black text-white">
                    Dịch vụ đi kèm
                </h3>
                <p class="text-xs text-white/35 mt-0.5">
                    Thêm bắp rang, nước uống, kính 3D cho trải nghiệm hoàn hảo
                </p>
            </div>

            <div class="flex items-center gap-4">
                {{-- Tổng tiền dịch vụ realtime --}}
                <div x-show="$store.booking.serviceTotal > 0" x-cloak class="text-right">
                    <div class="text-xs text-white/35 mb-0.5">Đã chọn</div>
                    <div class="text-base font-black" style="color: var(--accent, #e8b84b)"
                         x-text="new Intl.NumberFormat('vi-VN',{style:'currency',currency:'VND'}).format($store.booking.serviceTotal)">
                    </div>
                </div>

                {{-- Nút đóng --}}
                <button @click="closeDrawer()"
                        class="w-9 h-9 rounded-xl flex items-center justify-center
                               text-white/35 hover:text-white/65 hover:bg-white/6
                               transition-all duration-150 flex-shrink-0">
                    <svg width="15" height="15" fill="none" stroke="currentColor"
                         stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- ── Danh sách dịch vụ (scrollable, 2 cột) ── --}}
        <div class="flex-1 overflow-y-auto overscroll-contain px-6 py-5"
             style="scrollbar-width: thin; scrollbar-color: rgba(255,255,255,.1) transparent;">

            @if($services->isEmpty())
                <div class="flex flex-col items-center justify-center py-16 text-center">
                    <div class="text-4xl mb-3">🍿</div>
                    <p class="text-sm text-white/35">Hiện chưa có dịch vụ nào khả dụng.</p>
                </div>
            @else
                @php
                    $servicesByCategory = $services->groupBy(function($service) {
                        return $service->category ?? 'other';
                    })->sortKeys();
                    $categoryLabels = [
                        'popcorn'  => '🍿 Bắp & Snack',
                        'beverage' => '🥤 Thức uống',
                        '3d'       => '🥽 Kính 3D',
                        'combo'    => '🎁 Combo',
                        'other'    => '🛒 Khác',
                    ];
                @endphp

                <div class="space-y-6">
                    @foreach($servicesByCategory as $category => $categoryServices)
                        <div>
                            {{-- Category header --}}
                            @if(isset($categoryLabels[$category]))
                                <h4 class="text-xs font-bold text-white/40 uppercase tracking-wider mb-3 px-1">
                                    {{ $categoryLabels[$category] }}
                                </h4>
                            @endif

                            {{-- 2-column grid cho services --}}
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($categoryServices as $service)
                                    @php
                                        $serviceManager = app('App\Services\ServiceManager');
                                        $icon = $serviceManager->getIconForService(
                                            $service->name,
                                            $service->category ?? 'other'
                                        );
                                    @endphp
                                    @include('partials.booking-service-item', [
                                        'service' => $service,
                                        'icon'    => $icon,
                                    ])
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ── Footer: summary + nút xong ── --}}
        <div class="flex-shrink-0 px-6 pb-6 pt-4"
             style="border-top: 1px solid rgba(255,255,255,.07);">

            {{-- Chips dịch vụ đã chọn --}}
            <div x-show="$store.booking.serviceItems.length > 0" x-cloak class="flex flex-wrap gap-2 mb-4">
                <template x-for="item in $store.booking.serviceItems" :key="item.id">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl
                                 text-xs font-semibold"
                          style="background: rgba(232,184,75,.12);
                                 border: 1px solid rgba(232,184,75,.25);
                                 color: #e8b84b;">
                        <span x-text="item.qty + '× ' + item.name"></span>
                        <button @click.stop="$store.booking.removeService(item.id)"
                                class="ml-0.5 w-3.5 h-3.5 rounded-full flex items-center
                                       justify-center opacity-60 hover:opacity-100
                                       hover:bg-white/20 transition-all"
                                aria-label="Xóa dịch vụ">
                            <svg width="8" height="8" fill="none" stroke="currentColor"
                                 stroke-width="3" viewBox="0 0 24 24">
                                <path d="M18 6 6 18M6 6l12 12"/>
                            </svg>
                        </button>
                    </span>
                </template>
            </div>

            <button
                @click="closeDrawer()"
                class="w-full py-3.5 rounded-2xl font-bold text-sm transition-all duration-200
                       hover:opacity-90 flex items-center justify-center gap-2"
                style="background: var(--accent, #e8b84b);
                       color: #080810;
                       box-shadow: 0 4px 20px rgba(232,184,75,.35);">
                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                     stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M5 13l4 4L19 7"/>
                </svg>
                <span x-text="$store.booking.serviceItems.length > 0
                    ? 'Xong — ' + new Intl.NumberFormat('vi-VN',{style:'currency',currency:'VND'}).format($store.booking.serviceTotal)
                    : 'Bỏ qua dịch vụ'">
                </span>
            </button>
        </div>

    </div>
</div>