@extends('layouts.app')

@section('title', 'Đặt vé thành công — Lycoria')

@push('styles')
<style>
    [x-cloak] { display: none !important; }

    .success-bg {
        position: fixed; inset: 0; z-index: -1;
        background:
            radial-gradient(ellipse 70% 50% at 15% 0%,
                rgba(52,211,153,.07) 0%, transparent 55%),
            radial-gradient(ellipse 60% 40% at 85% 100%,
                rgba(232,184,75,.06) 0%, transparent 50%),
            #080810;
    }
    .mica {
        background: rgba(18,18,28,.75);
        backdrop-filter: blur(40px) saturate(160%);
        -webkit-backdrop-filter: blur(40px) saturate(160%);
    }
    .ticket-hole {
        position: relative;
    }
    .ticket-hole::before,
    .ticket-hole::after {
        content: '';
        position: absolute;
        top: 50%; transform: translateY(-50%);
        width: 20px; height: 20px;
        border-radius: 50%;
        background: #080810;
    }
    .ticket-hole::before { left: -10px; }
    .ticket-hole::after  { right: -10px; }

    /* Barcode giả lập */
    .barcode {
        display: flex; align-items: flex-end;
        gap: 2px; height: 56px;
    }
    .barcode-bar {
        background: var(--bar-color, rgba(255,255,255,.8));
        border-radius: 1px;
    }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(24px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-up {
        animation: fadeInUp .5s ease forwards;
    }
    .delay-1 { animation-delay: .1s; opacity: 0; }
    .delay-2 { animation-delay: .2s; opacity: 0; }
    .delay-3 { animation-delay: .3s; opacity: 0; }
</style>
@endpush

@section('content')

<div class="success-bg" aria-hidden="true"></div>

<div class="min-h-screen py-12 px-4 sm:px-8">
<div class="max-w-2xl mx-auto">

    {{-- ── Header thành công ── --}}
    <div class="text-center mb-10 animate-fade-up">
        <div class="w-20 h-20 rounded-3xl flex items-center justify-center mx-auto mb-5
                    shadow-[0_0_40px_rgba(52,211,153,.3)]"
             style="background:rgba(52,211,153,.15);border:1px solid rgba(52,211,153,.3)">
            <svg class="w-10 h-10 text-emerald-400" fill="none" stroke="currentColor"
                 stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <h1 class="font-['Playfair_Display'] text-3xl font-black text-white mb-2">
            @if($paymentMethod === 'transfer')
                Thanh toán thành công!
            @else
                Đặt chỗ thành công!
            @endif
        </h1>

        <p class="text-sm text-white/45">
            @if($paymentMethod === 'transfer')
                Vé đã được xác nhận. Chúc bạn xem phim vui vẻ 🎬
            @else
                Vui lòng thanh toán tại quầy trong <strong class="text-amber-400">thời gian sớm nhất.</strong>.
            @endif
        </p>
    </div>

    {{-- ── Vé điện tử (Ticket UI) ── --}}
    <div class="animate-fade-up delay-1">
        <div class="mica rounded-3xl border border-white/10 overflow-hidden
                    shadow-[0_20px_60px_rgba(0,0,0,.6)]">

            {{-- Header vé: thông tin phim ──  --}}
            @if($showtime)
            <div class="relative p-7 pb-6"
                 style="background: linear-gradient(135deg,
                     rgba(232,184,75,.12) 0%, rgba(18,18,28,0) 60%)">
                <div class="flex gap-5">
                    {{-- Poster nhỏ --}}
                    <div class="flex-shrink-0 w-20 rounded-2xl overflow-hidden
                                border border-white/10 shadow-lg">
                        <img src="{{ $showtime->movie->poster_url }}"
                             alt="{{ $showtime->movie->title }}"
                             class="w-full h-full object-cover">
                    </div>

                    <div class="flex-1 min-w-0">
                        <h2 class="font-['Playfair_Display'] text-xl font-black
                                   text-white leading-tight mb-1">
                            {{ $showtime->movie->title }}
                        </h2>
                        <p class="text-xs text-white/40 mb-3">
                            {{ $showtime->movie->rating_age }} ·
                            {{ $showtime->movie->duration }} phút
                        </p>

                        <div class="flex flex-wrap gap-2">
                            <span class="text-xs px-2.5 py-1 rounded-lg
                                         bg-white/6 border border-white/10 text-white/55">
                                {{ $showtime->room->branch->name }}
                            </span>
                            <span class="text-xs px-2.5 py-1 rounded-lg
                                         bg-white/6 border border-white/10 text-white/55">
                                {{ $showtime->room->name }} ·
                                {{ $showtime->room->room_type }}
                            </span>
                        </div>
                    </div>

                    {{-- Badge mã hóa đơn --}}
                    <div class="flex-shrink-0 text-right">
                        <div class="text-xs text-white/30 mb-1">Mã HĐ</div>
                        <div class="font-mono text-sm font-bold"
                             style="color:var(--accent,#e8b84b)">
                            #{{ str_pad($invoice->id, 6, '0', STR_PAD_LEFT) }}
                        </div>
                    </div>
                </div>
            </div>
            @endif

            {{-- Divider có lỗ (kiểu vé xé) --}}
            <div class="ticket-hole mx-6">
                <div class="border-t border-dashed border-white/15"></div>
            </div>

            {{-- Thông tin suất chiếu ── --}}
            @if($showtime)
            <div class="px-7 py-5 grid grid-cols-3 gap-4">
                <div>
                    <div class="text-xs text-white/35 mb-1">Ngày chiếu</div>
                    <div class="text-sm font-semibold">
                        {{ $showtime->start_time->format('d/m/Y') }}
                    </div>
                </div>
                <div>
                    <div class="text-xs text-white/35 mb-1">Giờ chiếu</div>
                    <div class="text-sm font-semibold">
                        {{ $showtime->start_time->format('H:i') }}
                    </div>
                </div>
                <div>
                    <div class="text-xs text-white/35 mb-1">Ghế</div>
                    <div class="text-sm font-semibold" style="color:var(--accent,#e8b84b)">
                        {{-- Lấy tất cả label ghế từ invoice details --}}
                        {{ $invoice->invoiceDetails
                            ->filter(fn($d) => $d->isTicket())
                            ->map(fn($d) => $d->showtimeSeat->physicalSeat->full_label)
                            ->join(', ') }}
                    </div>
                </div>
            </div>
            @endif

            {{-- Divider --}}
            <div class="ticket-hole mx-6">
                <div class="border-t border-dashed border-white/15"></div>
            </div>

            {{-- Chi tiết giá ── --}}
            <div class="px-7 py-5 space-y-2.5">
                {{-- Vé --}}
                @foreach($invoice->invoiceDetails->filter(fn($d) => $d->isTicket()) as $detail)
                    <div class="flex justify-between text-sm">
                        <span class="text-white/55">
                            Ghế {{ $detail->showtimeSeat->physicalSeat->full_label }}
                            <span class="text-white/30 text-xs">
                                ({{ $detail->showtimeSeat->physicalSeat->seatTier->name }})
                            </span>
                        </span>
                        <span class="font-medium">
                            {{ number_format($detail->historical_price, 0, ',', '.') }}đ
                        </span>
                    </div>
                @endforeach

                {{-- Dịch vụ --}}
                @foreach($invoice->invoiceDetails->filter(fn($d) => $d->isService()) as $detail)
                    <div class="flex justify-between text-sm">
                        <span class="text-white/55">
                            {{ $detail->service->name }}
                            × {{ $detail->quantity }}
                        </span>
                        <span class="font-medium">
                            {{ number_format($detail->lineTotal(), 0, ',', '.') }}đ
                        </span>
                    </div>
                @endforeach

                {{-- Voucher --}}
                @if($invoice->voucher_discount > 0)
                    <div class="flex justify-between text-sm">
                        <span class="text-emerald-400">
                            Giảm giá ({{ $invoice->voucher?->code }})
                        </span>
                        <span class="text-emerald-400">
                            -{{ number_format($invoice->voucher_discount, 0, ',', '.') }}đ
                        </span>
                    </div>
                @endif

                {{-- Total --}}
                <div class="pt-3 border-t border-white/10 flex justify-between items-center">
                    <span class="font-bold text-white/85">Tổng cộng</span>
                    <span class="text-xl font-black"
                          style="color:var(--accent,#e8b84b)">
                        {{ number_format($invoice->grand_total, 0, ',', '.') }}đ
                    </span>
                </div>
            </div>

            {{-- ── PHẦN QR / BARCODE theo phương thức thanh toán ── --}}
            <div class="ticket-hole mx-6">
                <div class="border-t border-dashed border-white/15"></div>
            </div>

            @if($paymentMethod === 'transfer' && $qrUrl)

                {{-- QR chuyển khoản --}}
                <div class="px-7 py-7 text-center">
                    <p class="text-xs text-white/40 font-medium tracking-wider
                               uppercase mb-5">
                        Quét QR để thanh toán
                    </p>
                    <div class="inline-block p-3 bg-white rounded-2xl
                                shadow-[0_0_40px_rgba(255,255,255,.15)] mb-5">
                        <img src="{{ $qrUrl }}"
                             alt="QR thanh toán"
                             class="w-52 h-52 object-contain"
                             onerror="this.parentElement.innerHTML=
                                '<div class=\'w-52 h-52 flex items-center justify-center
                                 bg-gray-100 rounded-xl text-gray-400 text-sm\'>
                                 QR không khả dụng</div>'">
                    </div>
                    <div class="text-xs text-white/35 space-y-1">
                        <p>Ngân hàng: <strong class="text-white/70">Vietcombank</strong></p>
                        <p>Số TK: <strong class="text-white/70">1044579329</strong></p>
                        <p>Nội dung:
                            <strong class="text-white/70">
                                THANH TOAN HOA DON {{ $invoice->id }}
                            </strong>
                        </p>
                        <p>Số tiền:
                            <strong style="color:var(--accent,#e8b84b)">
                                {{ number_format($invoice->grand_total, 0, ',', '.') }}đ
                            </strong>
                        </p>
                    </div>
                </div>

            @else

                {{-- Barcode giả lập cho tiền mặt --}}
                <div class="px-7 py-7 text-center">
                    <p class="text-xs text-white/40 font-medium tracking-wider
                               uppercase mb-5">
                        Xuất trình mã tại quầy
                    </p>

                    {{-- Sinh barcode giả từ invoice ID --}}
                    <div class="flex justify-center mb-4">
                        <div class="barcode" id="barcodeEl">
                            @php
                                $seed  = $invoice->id * 7919;
                                $bars  = [];
                                for ($i = 0; $i < 48; $i++) {
                                    $seed    = ($seed * 1103515245 + 12345) & 0x7fffffff;
                                    $height  = 30 + ($seed % 26);
                                    $width   = ($i % 3 === 0) ? 3 : (($i % 5 === 0) ? 1 : 2);
                                    $bars[]  = ['h' => $height, 'w' => $width];
                                }
                            @endphp

                            @foreach($bars as $bar)
                                <div class="barcode-bar"
                                     style="width:{{ $bar['w'] }}px;
                                            height:{{ $bar['h'] }}px;
                                            background:rgba(255,255,255,.85)">
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <p class="font-mono text-sm font-bold text-white/60 tracking-widest mb-4">
                        {{ strtoupper(base_convert($invoice->id * 13, 10, 36)) }}
                        -{{ str_pad($invoice->id, 6, '0', STR_PAD_LEFT) }}
                        -CVN
                    </p>

                    <div class="inline-flex items-center gap-2 px-4 py-2.5 rounded-2xl
                                bg-amber-500/12 border border-amber-500/25">
                        <svg class="w-4 h-4 text-amber-400 flex-shrink-0"
                             fill="none" stroke="currentColor" stroke-width="2"
                             viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10"/>
                            <path d="M12 8v4l3 3"/>
                        </svg>
                        <span class="text-xs text-amber-400 font-medium">
                            Vui lòng thanh toán thời gian sớm nhất.
                        </span>
                    </div>
                </div>

            @endif

        </div>
    </div>

    {{-- ── Actions ── --}}
    <div class="flex gap-3 mt-6 animate-fade-up delay-2">
        <a href="{{ route('home') }}"
           class="flex-1 flex items-center justify-center gap-2 py-3.5 rounded-2xl
                  bg-white/5 border border-white/10 text-sm font-semibold text-white/60
                  hover:bg-white/8 hover:border-white/18 hover:text-white/85
                  transition-all duration-200">
            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                 stroke-width="2" viewBox="0 0 24 24">
                <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
            </svg>
            Về trang chủ
        </a>

        <button onclick="window.print()"
                class="flex-1 flex items-center justify-center gap-2 py-3.5 rounded-2xl
                       text-sm font-bold text-[#080810] transition-all duration-200
                       hover:opacity-90"
                style="background:var(--accent,#e8b84b);
                       box-shadow:0 4px 20px rgba(232,184,75,.35)">
            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                 stroke-width="2" viewBox="0 0 24 24">
                <path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                <rect x="6" y="14" width="12" height="8"/>
            </svg>
            In vé
        </button>
    </div>

    {{-- Mã hóa đơn --}}
    <p class="text-center text-xs text-white/20 mt-4 animate-fade-up delay-3">
        Mã hóa đơn: #{{ str_pad($invoice->id, 6, '0', STR_PAD_LEFT) }} ·
        {{ $invoice->created_at->format('H:i d/m/Y') }}
    </p>

</div>
</div>

@endsection