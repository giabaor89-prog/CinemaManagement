@extends('layouts.app')

@section('title', 'Đặt vé — ' . $movie['title'] . ' — Lycoria')

@push('styles')
<style>
    [x-cloak] { display: none !important; }

    :root {
        --accent: #e8b84b;
        --accent-glow: rgba(232,184,75,.35);
        --accent-dim:  rgba(232,184,75,.12);
    }
    .booking-bg {
        position: fixed; inset: 0; z-index: -1;
        background:
            radial-gradient(ellipse 80% 50% at 20% -10%,
                rgba(232,184,75,.07) 0%, transparent 60%),
            radial-gradient(ellipse 60% 40% at 80% 110%,
                rgba(96,165,250,.05) 0%, transparent 55%),
            #080810;
    }
    .mica-card {
        background: rgba(18,18,28,.72);
        backdrop-filter: blur(36px) saturate(160%);
        -webkit-backdrop-filter: blur(36px) saturate(160%);
    }

    /* ── Ghế ── */
    .seat-std      { background: rgba(255,255,255,.06); border: 1.5px solid rgba(255,255,255,.12); }
    .seat-vip      { background: rgba(96,165,250,.10);  border: 1.5px solid rgba(96,165,250,.30); }
    .seat-premium  { background: rgba(232,184,75,.08);  border: 1.5px solid rgba(232,184,75,.35);
                     box-shadow: 0 0 10px rgba(232,184,75,.12); }
    .seat-sweetbox { background: rgba(168,85,247,.10);  border: 1.5px solid rgba(168,85,247,.35);
                     border-radius: 20px; }

    .seat-std:hover:not([disabled])      { background: rgba(255,255,255,.14); border-color: rgba(255,255,255,.30); }
    .seat-vip:hover:not([disabled])      { background: rgba(96,165,250,.22);  border-color: rgba(96,165,250,.60); }
    .seat-premium:hover:not([disabled])  { background: rgba(232,184,75,.18);  border-color: rgba(232,184,75,.70);
                                           box-shadow: 0 0 16px rgba(232,184,75,.30); }
    .seat-sweetbox:hover:not([disabled]) { background: rgba(168,85,247,.22);  border-color: rgba(168,85,247,.60); }

    .seat-selected { background: rgba(232,184,75,.30) !important;
                     border-color: var(--accent) !important;
                     box-shadow: 0 0 14px var(--accent-glow) !important;
                     color: var(--accent) !important; }
    .seat-occupied { background: rgba(255,255,255,.03) !important;
                     border-color: rgba(255,255,255,.06) !important;
                     cursor: not-allowed !important; opacity: .35; }

    .summary-bar {
        background: rgba(10,10,18,.94);
        backdrop-filter: blur(32px) saturate(160%);
        -webkit-backdrop-filter: blur(32px) saturate(160%);
        border-top: 1px solid rgba(255,255,255,.08);
    }
</style>
@endpush

@section('content')

<div class="booking-bg" aria-hidden="true"></div>

<script>
    window.BOOKING_CONFIG = {
        showtimeId:  {{ $showtimeId }},
        seatIdMap:   {!! json_encode($seatIdMap) !!},
        basePrice:   {{ $pricing['base_price'] }},
        multipliers: {!! json_encode($pricing['multipliers']) !!},
    };

    // ── Main booking Alpine component - define EARLY ──
    function bookingApp() {
        console.log('✅ bookingApp() called');
        const CONFIG      = window.BOOKING_CONFIG || {};
        const BASE_PRICE  = CONFIG.basePrice  || 85000;
        const MULTIPLIERS = CONFIG.multipliers || {};
        const seatIdMap   = CONFIG.seatIdMap   || {};

        return {
            step: 1,

            // Bước 1
            selectedBranch:      null,
            selectedBranchName:  '',
            selectedDate:        '',
            selectedShowtimeIdx: null,
            selectedShowtimeId:  CONFIG.showtimeId,
            selectedTime:        '',
            selectedFormat:      '',
            selectedHall:        '',

            // Bước 2
            selectedSeats: [],

            // ─ Real-time occupied seats polling ─
            occupiedKeys: {},
            pollInterval: null,

            // Bước 3: Thanh toán
            selectedPaymentMethod: '',
            showCashToast:         false,
            drawerOpen:            false,
            voucherCode:     '',
            voucherDiscount: 0,
            voucherMessage:  '',
            voucherValid:    false,
            voucherLoading:  false,

            // ── Computed ──
            get canProceedStep1() {
                return this.selectedBranch      !== null &&
                       this.selectedDate        !== ''   &&
                       this.selectedShowtimeIdx !== null;
            },

            get totalPrice() {
                return this.selectedSeats.reduce(
                    (sum, s) => sum + Math.round(BASE_PRICE * s.multiplier), 0
                );
            },

            get grandTotal() {
                const serviceTotal = Alpine.store('booking').serviceTotal;
                return Math.max(0, this.totalPrice + serviceTotal - this.voucherDiscount);
            },

            // ── Lifecycle ──
            init() {
                console.log('✅ init() called, step =', this.step);
                this.$watch('selectedSeats', () => this.syncStore());
                this.$watch('step', (newStep) => {
                    if (newStep === 3) {
                        Alpine.store('booking').showBar = false;
                        this.stopPolling();
                    } else if (newStep === 1) {
                        if (this.selectedBranch !== null) {
                            Alpine.store('booking').showBar = true;
                        }
                        this.stopPolling();
                    } else if (newStep === 2) {
                        Alpine.store('booking').showBar = true;
                        this.startPolling();
                    }
                });
                this.syncStore(); // ← Cập nhật ngay lần đầu
            },

            syncStore() {
                // ✅ Cập nhật Alpine store 'booking' để hiệu ứng UI
                const store = Alpine.store('booking');
                
                store.branchName     = this.selectedBranchName || '';
                store.time           = this.selectedTime || '';
                store.format         = this.selectedFormat || '';
                store.seatLabels     = this.selectedSeats.map(s => s.label).join(', ') || '';
                store.totalFormatted = this.formatCurrency(this.totalPrice);
                store.currentStep    = this.step; // ← Lưu bước hiện tại
                
                // Hiện summary bar nếu đã chọn rạp
                if (this.selectedBranch !== null && this.step !== 3) {
                    store.showBar = true;
                }
            },

            // ── Bước 1 ──
            selectBranch(id, name) {
                this.selectedBranch     = id;
                this.selectedBranchName = name;
                this.syncStore();
            },

            selectDate(dateKey) {
                this.selectedDate        = dateKey;
                this.selectedShowtimeIdx = null;
                this.selectedTime        = '';
                this.selectedFormat      = '';
                this.syncStore(); // ← Cập nhật khi thay đổi ngày
            },

            selectShowtime(showtimeId, time, format, hall) {
                this.selectedShowtimeIdx  = showtimeId;   // dùng id thay vì index
                this.selectedShowtimeId   = showtimeId;   // cập nhật luôn id để checkout
                this.selectedTime         = time;
                this.selectedFormat       = format;
                this.selectedHall         = hall;
                this.occupiedKeys         = {}; // Reset occupied seats
                this.syncStore(); // ← Gọi để cập nhật summary bar
            },

            goToStep2() {
                if (!this.canProceedStep1) return;
                this.step = 2;
                Alpine.store('booking').showBar = true;
            },

            goToStep3() {
                if (this.selectedSeats.length === 0) return;
                this.step = 3;
            },

            // ── Bước 2: Ghế ──
            _makeKey: (rowKey, colIdx) => `${rowKey}-${colIdx}`,

            toggleSeat(rowKey, colIdx, rank, multiplier, seatType) {
                const key    = this._makeKey(rowKey, colIdx);
                const exists = this.selectedSeats.findIndex(s => s.key === key);

                if (exists > -1) {
                    this.selectedSeats = this.selectedSeats.filter(s => s.key !== key);
                } else {
                    // ✅ Lấy DB id thật từ seatIdMap
                    const mapEntry = seatIdMap[key];
                    const dbId     = (mapEntry !== undefined && mapEntry !== null)
                                    ? mapEntry          // ← mapEntry chính là id (integer)
                                    : null;

                    console.log('Chọn ghế:', key, '→ dbId:', dbId, '| entry:', mapEntry);

                    this.selectedSeats.push({
                        key,
                        dbId,                               // ✅ ID thật để gửi lên server
                        label:      `${rowKey}${colIdx + 1}`,
                        rank,
                        multiplier,
                        type: seatType,
                    });
                }
                this.syncStore();
            },

            isSeatSelected(rowKey, colIdx) {
                return this.selectedSeats.some(
                    s => s.key === this._makeKey(rowKey, colIdx)
                );
            },

            // ── Bước 3: Thanh toán ──
            selectPayment(method) {
                this.selectedPaymentMethod = method;
            },

            openDrawer() {
                this.drawerOpen = true;
            },

            closeDrawer() {
                this.drawerOpen = false;
            },

            async applyVoucher() {
                const code = this.voucherCode.trim();
                if (code.length < 2) return;

                this.voucherLoading = true;
                this.voucherMessage = '';
                this.voucherValid   = false;
                this.voucherDiscount = 0;

                try {
                    const subtotal = this.totalPrice + Alpine.store('booking').serviceTotal;
                    const url = `{{ route('voucher.check') }}?code=${encodeURIComponent(code)}&subtotal=${subtotal}`;
                    const res  = await fetch(url, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const data = await res.json();

                    if (data.valid) {
                        this.voucherValid    = true;
                        this.voucherDiscount = data.discount;
                        this.voucherMessage  = data.message;
                        this.voucherCode     = data.code; // normalize uppercase
                    } else {
                        this.voucherValid    = false;
                        this.voucherDiscount = 0;
                        this.voucherMessage  = data.message;
                    }
                } catch (e) {
                    this.voucherMessage = 'Không thể kiểm tra mã. Vui lòng thử lại.';
                } finally {
                    this.voucherLoading = false;
                }
            },

            removeVoucher() {
                this.voucherCode     = '';
                this.voucherDiscount = 0;
                this.voucherMessage  = '';
                this.voucherValid    = false;
            },

            submitCheckout() {
                if (this.selectedSeats.length === 0)  return;
                if (!this.selectedPaymentMethod)       return;

                const validSeats = this.selectedSeats.filter(s => s.dbId);

                // ✅ Thông báo rõ nếu không có seat hợp lệ
                if (validSeats.length === 0) {
                    console.error('Không có ghế hợp lệ!', this.selectedSeats);
                    alert('Lỗi: Ghế chưa được liên kết với DB. Kiểm tra Console.');
                    return;
                }

                console.log('Submit với ghế:', validSeats.map(s => ({ key: s.key, dbId: s.dbId })));
                console.log('Submit với dịch vụ:', Alpine.store('booking').serviceItems);

                const method = this.selectedPaymentMethod;
                document.getElementById('f_showtime_id').value    = this.selectedShowtimeId;
                document.getElementById('f_payment_method').value = method;

                // Truyền voucher code nếu đã apply hợp lệ
                const voucherInput = document.getElementById('f_voucher_code');
                if (voucherInput) {
                    voucherInput.value = this.voucherValid ? this.voucherCode : '';
                }

                const container = document.getElementById('f_seat_inputs');
                container.innerHTML = '';
                validSeats.forEach(seat => {
                    const input = document.createElement('input');
                    input.type  = 'hidden';
                    input.name  = 'seat_ids[]';
                    input.value = seat.dbId;
                    container.appendChild(input);
                });

                // ✅ Thêm service items từ store
                const serviceContainer = document.getElementById('f_service_inputs');
                if (serviceContainer) {
                    serviceContainer.innerHTML = '';
                    Alpine.store('booking').serviceItems.forEach((item, idx) => {
                        const sid = document.createElement('input');
                        sid.type  = 'hidden';
                        sid.name  = `service_items[${idx}][service_id]`;
                        sid.value = item.id;
                        serviceContainer.appendChild(sid);

                        const qty = document.createElement('input');
                        qty.type  = 'hidden';
                        qty.name  = `service_items[${idx}][quantity]`;
                        qty.value = item.qty;
                        serviceContainer.appendChild(qty);
                    });
                }

                if (method === 'cash') {
                    this.showCashToast = true;
                    setTimeout(() => {
                        this.showCashToast = false;
                        document.getElementById('checkoutForm').submit();
                    }, 2000);
                } else {
                    document.getElementById('checkoutForm').submit();
                }
            },

            formatCurrency: (amount) =>
                new Intl.NumberFormat('vi-VN', {
                    style: 'currency', currency: 'VND'
                }).format(amount),

            // ─ Real-time occupied seats polling ─
            startPolling() {
                if (this.pollInterval !== null) return; // Tránh duplicate polling
                
                console.log('🔄 Bắt đầu polling occupied seats...');
                this.updateOccupiedSeats(); // Lần đầu ngay lập tức
                
                this.pollInterval = setInterval(() => {
                    this.updateOccupiedSeats();
                }, 3000); // Poll mỗi 3 giây
            },

            stopPolling() {
                if (this.pollInterval !== null) {
                    clearInterval(this.pollInterval);
                    this.pollInterval = null;
                    console.log('⏹️ Dừng polling');
                }
            },

            async updateOccupiedSeats() {
                if (!this.selectedShowtimeId) return;
                
                try {
                    const res = await fetch(`/api/showtimes/${this.selectedShowtimeId}/occupied-seats`);
                    const data = await res.json();
                    
                    // Cập nhật occupiedKeys: { "A-0": "holding", "B-5": "sold", ... }
                    this.occupiedKeys = data.occupied_keys || {};
                    console.log('✅ Cập nhật occupied:', this.occupiedKeys);
                } catch (e) {
                    console.error('❌ Lỗi polling:', e);
                }
            },

            isSeatOccupied(rowKey, colIdx) {
                const key = this._makeKey(rowKey, colIdx);
                return key in this.occupiedKeys;
            },
        };
    }
</script>

<div class="min-h-screen pb-36 pt-8 px-4 sm:px-8 lg:px-14"
     x-data="bookingApp()"
     x-init="init()">

    {{-- Header: back link + tiêu đề phim --}}
    <div class="max-w-5xl mx-auto mb-8">
        <a href="{{ route('movies.show', $movie['slug']) }}"
           class="inline-flex items-center gap-2 text-sm text-white/40
                  hover:text-white/70 transition-colors duration-200 mb-5 group">
            <svg class="w-4 h-4 transition-transform duration-200 group-hover:-translate-x-0.5"
                 fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path d="M19 12H5M12 5l-7 7 7 7"/>
            </svg>
            Quay lại chi tiết phim
        </a>

        <div class="flex items-center gap-5">
            <img src="{{ $movie['poster'] }}" alt="{{ $movie['title'] }}"
                 class="w-14 h-20 object-cover rounded-2xl border border-white/10 flex-shrink-0">
            <div>
                <h1 class="font-['Playfair_Display'] text-2xl lg:text-3xl
                           font-black text-white leading-tight">
                    {{ $movie['title'] }}
                </h1>
                <div class="flex items-center gap-3 mt-2">
                    <span class="text-xs px-2.5 py-1 rounded-lg
                                 bg-white/5 border border-white/8 text-white/40">
                        {{ $movie['rating'] }}
                    </span>
                    <span class="text-xs text-white/35">{{ $movie['duration'] }} phút</span>
                </div>
            </div>
        </div>

        {{-- Stepper --}}
        @include('partials.booking-stepper-indicator')
    </div>

    {{-- Bước 1: Chọn rạp & lịch chiếu --}}
    @include('partials.booking-stepper', [
        'branches'  => $branches,
        'showtimes' => $showtimes,
    ])

    {{-- Bước 2: Sơ đồ ghế --}}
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

            {{-- Real-time note --}}
            <div class="mt-6 px-4 py-3 rounded-lg bg-blue-500/5 border border-blue-500/20">
                <p class="text-xs text-blue-300/70">
                    💡 <strong>Ghi chú:</strong> Ghế sẽ tự động cập nhật khi khách hàng khác đặt vé trong thời gian bạn chọn ghế. 
                    Nếu ghế bạn chọn bị người khác đặt trước, bạn sẽ cần chọn ghế khác.
                </p>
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
                            ? 'background:var(--accent);box-shadow:0 4px 20px var(--accent-glow)'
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

    {{-- Bước 3: Xác nhận & Thanh toán (với Dịch vụ) --}}
    @include('partials.booking-step3-confirm')

    {{-- Services drawer (slide-up từ dưới) --}}
    @include('partials.booking-services-drawer')

    {{-- Toast tiền mặt --}}
    <div x-show="showCashToast"
        x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-4 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-4 scale-95"
        class="fixed bottom-24 right-5 z-[600] flex items-start gap-3
                px-4 py-3.5 rounded-2xl max-w-sm pointer-events-none"
        style="background:rgba(251,191,36,.12);border:1px solid rgba(251,191,36,.35);
                backdrop-filter:blur(24px);box-shadow:0 8px 32px rgba(0,0,0,.5)">
        <svg class="w-5 h-5 text-amber-400 flex-shrink-0 mt-0.5"
            fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p class="text-sm font-medium text-amber-400 leading-relaxed">
            Đặt chỗ thành công! Vui lòng thanh toán tại quầy trong thời gian sớm nhất.
        </p>
    </div>

    {{-- Hidden form submit --}}
    <form id="checkoutForm"
        method="POST"
        action="{{ route('checkout.process', $movie['slug']) }}"
        style="display:none">
        @csrf
        <input type="hidden" name="showtime_id"    id="f_showtime_id">
        <input type="hidden" name="payment_method" id="f_payment_method">
        <input type="hidden" name="voucher_code" id="f_voucher_code">
        <div id="f_seat_inputs"></div>
        <div id="f_service_inputs"></div>
    </form>

    </div> {{-- end x-data --}}

</div>



{{-- Summary Bar cố định --}}
@include('partials.booking-summary')

{{-- Toast cho tiền mặt --}}
<x-toast
    :message="session('checkout_error', '')"
    type="error"
/>
@endsection



@push('scripts')
<script>
// ── Alpine Store: dữ liệu chia sẻ cho summary bar + services ──
document.addEventListener('alpine:init', () => {
    Alpine.store('booking', {
        showBar:         false,
        branchName:      '',
        time:            '',
        format:          '',
        seatLabels:      '',
        totalFormatted:  '0 ₫',
        currentStep:     1,
        serviceItems:    [],

        // ── Computed getter: tổng tiền dịch vụ ──
        get serviceTotal() {
            return this.serviceItems.reduce(
                (sum, item) => sum + (item.price * item.qty), 0
            );
        },

        // ── Methods ──
        getServiceQty(serviceId) {
            const item = this.serviceItems.find(i => i.id === serviceId);
            return item ? item.qty : 0;
        },

        setServiceQty(serviceId, qty, serviceName, servicePrice, serviceUnit) {
            if (qty <= 0) {
                // Xóa khỏi danh sách khi về 0
                const idx = this.serviceItems.findIndex(i => i.id === serviceId);
                if (idx > -1) {
                    this.serviceItems.splice(idx, 1);
                }
            } else {
                const existing = this.serviceItems.find(i => i.id === serviceId);
                if (existing) {
                    existing.qty = Math.min(qty, 10);
                } else {
                    this.serviceItems.push({
                        id: serviceId,
                        name: serviceName,
                        price: servicePrice,
                        unit: serviceUnit,
                        qty: Math.min(qty, 10),
                        service_id: serviceId,
                    });
                }
            }
        },

        incrementService(serviceId, serviceName, servicePrice, serviceUnit) {
            const idx = this.serviceItems.findIndex(i => i.id === serviceId);
            if (idx > -1) {
                if (this.serviceItems[idx].qty < 10) {
                    this.serviceItems[idx].qty += 1;
                }
            } else {
                this.serviceItems.push({
                    id: serviceId,
                    name: serviceName,
                    price: servicePrice,
                    unit: serviceUnit,
                    qty: 1,
                    service_id: serviceId,
                });
            }
        },

        decrementService(serviceId, serviceName, servicePrice, serviceUnit) {
            const idx = this.serviceItems.findIndex(i => i.id === serviceId);
            if (idx === -1) return;
            
            if (this.serviceItems[idx].qty > 1) {
                this.serviceItems[idx].qty -= 1;
            } else {
                // qty về 0 → xóa khỏi danh sách
                this.serviceItems.splice(idx, 1);
            }
        },

        removeService(serviceId) {
            // Xóa trực tiếp dịch vụ khỏi danh sách (dùng cho nút X)
            const idx = this.serviceItems.findIndex(i => i.id === serviceId);
            if (idx > -1) {
                this.serviceItems.splice(idx, 1);
            }
        },
    });
});
</script>
@endpush