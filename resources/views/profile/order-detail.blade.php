@extends('layouts.app')

@section('title', 'Hóa đơn #' . str_pad($invoice->id, 6, '0', STR_PAD_LEFT) . ' — Lycoria')

@push('styles')
<style>
    .detail-bg {
        position: fixed; inset: 0; z-index: -1;
        background:
            radial-gradient(ellipse 60% 40% at 50% 0%,
                rgba(232,184,75,.05) 0%, transparent 55%),
            #080810;
    }
    .mica {
        background: rgba(18,18,28,.75);
        backdrop-filter: blur(36px) saturate(160%);
        -webkit-backdrop-filter: blur(36px) saturate(160%);
    }
</style>
@endpush

@section('content')

<div class="detail-bg" aria-hidden="true"></div>

@php
    $invoiceCode  = str_pad($invoice->id, 6, '0', STR_PAD_LEFT);
    $ticketDetail = $invoice->invoiceDetails->first(fn($d) => $d->isTicket());
    $showtime     = $ticketDetail?->showtimeSeat?->showtime;
    $movie        = $showtime?->movie;
    $branch       = $showtime?->room?->branch;
    $txStatus     = $invoice->transaction?->status ?? 'pending';
    $payMethod    = $invoice->transaction?->payment_method ?? 'cash';

    $seatLabels = $invoice->invoiceDetails
        ->filter(fn($d) => $d->isTicket())
        ->map(fn($d) => $d->showtimeSeat->physicalSeat->full_label);

    $statusConfig = match($txStatus) {
        'success' => ['text' => 'Đã thanh toán', 'color' => '#34d399',
                      'bg' => 'rgba(52,211,153,.12)', 'border' => 'rgba(52,211,153,.3)'],
        'failed'  => ['text' => 'Thất bại',      'color' => '#f87171',
                      'bg' => 'rgba(248,113,113,.12)', 'border' => 'rgba(248,113,113,.3)'],
        default   => ['text' => 'Chờ thanh toán','color' => '#fbbf24',
                      'bg' => 'rgba(251,191,36,.12)', 'border' => 'rgba(251,191,36,.3)'],
    };
@endphp

<div class="min-h-screen pt-10 pb-20 px-4 sm:px-8 lg:px-16">
<div class="max-w-2xl mx-auto">

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-sm text-white/35 mb-8">
        <a href="{{ route('home') }}"
           class="hover:text-white/60 transition-colors">Trang chủ</a>
        <span>/</span>
        <a href="{{ route('profile.orders') }}"
           class="hover:text-white/60 transition-colors">Lịch sử đặt vé</a>
        <span>/</span>
        <span class="text-white/55">#{{ $invoiceCode }}</span>
    </nav>

    {{-- Card chính --}}
    <div class="mica rounded-3xl border border-white/8 overflow-hidden">

        {{-- Header card --}}
        <div class="p-7 border-b border-white/8">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="text-xs text-white/35 mb-1 uppercase tracking-wider">
                        Mã hóa đơn
                    </div>
                    <div class="font-['Playfair_Display'] text-2xl font-black"
                         style="color:var(--accent,#e8b84b)">
                        #{{ $invoiceCode }}
                    </div>
                    <div class="text-xs text-white/35 mt-1">
                        {{ $invoice->created_at->format('H:i — d/m/Y') }}
                    </div>
                </div>
                <span class="text-sm font-bold px-4 py-2 rounded-2xl"
                      style="background:{{ $statusConfig['bg'] }};
                             border:1px solid {{ $statusConfig['border'] }};
                             color:{{ $statusConfig['color'] }}">
                    {{ $statusConfig['text'] }}
                </span>
            </div>
        </div>

        {{-- Thông tin phim --}}
        @if($movie && $showtime)
            <div class="p-7 border-b border-white/8">
                <div class="flex gap-4">
                    <img src="{{ $movie->poster_url }}"
                         alt="{{ $movie->title }}"
                         class="w-16 h-24 object-cover rounded-xl border border-white/10
                                flex-shrink-0">
                    <div>
                        <h2 class="font-['Playfair_Display'] text-lg font-black
                                   text-white leading-tight mb-2">
                            {{ $movie->title }}
                        </h2>
                        <div class="space-y-1.5 text-sm">
                            <div class="flex items-center gap-2 text-white/45">
                                <svg width="12" height="12" fill="none" stroke="currentColor"
                                     stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"/>
                                    <path d="M12 6v6l4 2"/>
                                </svg>
                                {{ $showtime->start_time->format('H:i — d/m/Y') }}
                            </div>
                            <div class="flex items-center gap-2 text-white/45">
                                <svg width="12" height="12" fill="none" stroke="currentColor"
                                     stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                                {{ $branch?->name }}
                                · {{ $showtime->room->name }}
                                · {{ $showtime->room->room_type }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        {{-- Ghế đã đặt --}}
        @if($seatLabels->isNotEmpty())
            <div class="p-7 border-b border-white/8">
                <h3 class="text-xs font-bold text-white/35 uppercase tracking-wider mb-3">
                    Ghế đã đặt
                </h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($seatLabels as $label)
                        <span class="px-3 py-1.5 rounded-xl text-sm font-bold"
                              style="background:rgba(232,184,75,.12);
                                     border:1px solid rgba(232,184,75,.3);
                                     color:var(--accent,#e8b84b)">
                            {{ $label }}
                        </span>
                    @endforeach
                </div>
            </div>
        @endif

        {{-- Chi tiết giá --}}
        <div class="p-7 border-b border-white/8">
            <h3 class="text-xs font-bold text-white/35 uppercase tracking-wider mb-4">
                Chi tiết thanh toán
            </h3>
            <div class="space-y-2.5">
                @foreach($invoice->invoiceDetails->filter(fn($d) => $d->isTicket()) as $d)
                    <div class="flex justify-between text-sm">
                        <span class="text-white/50">
                            Ghế {{ $d->showtimeSeat->physicalSeat->full_label }}
                            <span class="text-white/30 text-xs">
                                ({{ $d->showtimeSeat->physicalSeat->seatTier->name }})
                            </span>
                        </span>
                        <span class="font-medium text-white/75">
                            {{ number_format($d->historical_price, 0, ',', '.') }}đ
                        </span>
                    </div>
                @endforeach

                @foreach($invoice->invoiceDetails->filter(fn($d) => $d->isService()) as $d)
                    <div class="flex justify-between text-sm">
                        <span class="text-white/50">
                            {{ $d->service->name }} × {{ $d->quantity }}
                        </span>
                        <span class="font-medium text-white/75">
                            {{ number_format($d->lineTotal(), 0, ',', '.') }}đ
                        </span>
                    </div>
                @endforeach

                @if($invoice->voucher_discount > 0)
                    <div class="flex justify-between text-sm">
                        <span style="color:#34d399">
                            Giảm giá ({{ $invoice->voucher?->code }})
                        </span>
                        <span style="color:#34d399">
                            -{{ number_format($invoice->voucher_discount, 0, ',', '.') }}đ
                        </span>
                    </div>
                @endif

                <div class="flex justify-between items-center pt-3 border-t border-white/8">
                    <span class="font-bold text-white/85">Tổng cộng</span>
                    <span class="text-xl font-black"
                          style="color:var(--accent,#e8b84b)">
                        {{ number_format($invoice->grand_total, 0, ',', '.') }}đ
                    </span>
                </div>

                <div class="flex justify-between text-xs text-white/30 pt-1">
                    <span>Phương thức</span>
                    <span>{{ $payMethod === 'transfer' ? 'Chuyển khoản ngân hàng' : 'Tiền mặt tại quầy' }}</span>
                </div>
            </div>
        </div>

        {{-- QR nếu chuyển khoản --}}
        @if($qrUrl)
            <div class="p-7 text-center border-b border-white/8">
                <p class="text-xs text-white/35 uppercase tracking-wider mb-4">
                    Mã QR xác nhận thanh toán
                </p>
                <div class="inline-block p-3 bg-white rounded-2xl">
                    <img src="{{ $qrUrl }}" alt="QR" width="160" height="160"
                         class="block rounded-xl">
                </div>
            </div>
        @endif

        {{-- Actions --}}
        <div class="p-7 flex gap-3">
            <a href="{{ route('profile.orders') }}"
               class="flex items-center gap-2 px-5 py-3 rounded-2xl text-sm font-semibold
                      text-white/50 border border-white/10 bg-white/4
                      hover:text-white/75 hover:border-white/20 transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                     stroke-width="2" viewBox="0 0 24 24">
                    <path d="M19 12H5M12 5l-7 7 7 7"/>
                </svg>
                Quay lại
            </a>
            <button onclick="window.print()"
                    class="flex items-center gap-2 px-5 py-3 rounded-2xl text-sm font-semibold
                           border border-white/10 bg-white/4 text-white/50
                           hover:text-white/75 hover:border-white/20 transition-all duration-200">
                <svg class="w-4 h-4" fill="none" stroke="currentColor"
                     stroke-width="2" viewBox="0 0 24 24">
                    <path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect x="6" y="14" width="12" height="8"/>
                </svg>
                In hóa đơn
            </button>
        </div>

    </div>

</div>
</div>

@endsection