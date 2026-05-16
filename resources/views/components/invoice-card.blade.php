@props(['invoice', 'compact' => false])

@php
    $ticketDetail = $invoice->invoiceDetails->first(fn($d) => $d->isTicket());
    $showtime     = $ticketDetail?->showtimeSeat?->showtime;
    $movie        = $showtime?->movie;
    $branch       = $showtime?->room?->branch;
    $invoiceCode  = str_pad($invoice->id, 6, '0', STR_PAD_LEFT);
    $txStatus     = $invoice->transaction?->status ?? 'pending';
    $payMethod    = $invoice->transaction?->payment_method ?? 'cash';

    $seatLabels = $invoice->invoiceDetails
        ->filter(fn($d) => $d->isTicket())
        ->map(fn($d) => $d->showtimeSeat->physicalSeat->full_label)
        ->join(', ');

    $statusConfig = match($txStatus) {
        'success' => ['text' => 'Đã thanh toán', 'bg' => 'rgba(52,211,153,.12)',
                      'border' => 'rgba(52,211,153,.3)', 'color' => '#34d399'],
        'failed'  => ['text' => 'Thất bại',      'bg' => 'rgba(248,113,113,.12)',
                      'border' => 'rgba(248,113,113,.3)', 'color' => '#f87171'],
        default   => ['text' => 'Chờ thanh toán','bg' => 'rgba(251,191,36,.12)',
                      'border' => 'rgba(251,191,36,.3)', 'color' => '#fbbf24'],
    };
@endphp

<div class="rounded-2xl border border-white/8 overflow-hidden transition-all duration-200
            hover:border-white/14 hover:shadow-[0_8px_32px_rgba(0,0,0,.4)]"
     style="background:rgba(18,18,28,.7)">

    <div class="flex gap-0">

        {{-- Poster --}}
        @if($movie)
            <div class="flex-shrink-0 w-16 {{ $compact ? 'h-22' : 'h-auto' }}">
                <img src="{{ $movie->poster_url }}"
                     alt="{{ $movie->title }}"
                     class="w-full h-full object-cover">
            </div>
        @endif

        {{-- Nội dung --}}
        <div class="flex-1 p-4 min-w-0">
            <div class="flex items-start justify-between gap-3">

                <div class="min-w-0 flex-1">
                    {{-- Tên phim --}}
                    <h3 class="font-semibold text-sm text-white/90 truncate leading-tight mb-1">
                        {{ $movie?->title ?? 'Không có thông tin phim' }}
                    </h3>

                    {{-- Suất chiếu --}}
                    @if($showtime)
                        <div class="flex items-center gap-1.5 text-xs text-white/40 mb-2">
                            <svg width="10" height="10" fill="none" stroke="currentColor"
                                 stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10"/>
                                <path d="M12 6v6l4 2"/>
                            </svg>
                            {{ $showtime->start_time->format('H:i — d/m/Y') }}
                            <span class="text-white/20">·</span>
                            {{ $branch?->name ?? '' }}
                        </div>
                    @endif

                    {{-- Ghế --}}
                    @if($seatLabels)
                        <div class="flex items-center gap-1.5 text-xs text-white/35 mb-2">
                            <svg width="10" height="10" fill="none" stroke="currentColor"
                                 stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="7" width="14" height="8" rx="3"/>
                                <rect x="1" y="13" width="3" height="5" rx="1"/>
                                <rect x="16" y="13" width="3" height="5" rx="1"/>
                                <rect x="5" y="3" width="10" height="5" rx="2"/>
                            </svg>
                            Ghế: <span class="font-medium text-white/55">{{ $seatLabels }}</span>
                        </div>
                    @endif

                    {{-- Mã HĐ + ngày --}}
                    <div class="flex items-center gap-2 text-xs text-white/25">
                        <span>#{{ $invoiceCode }}</span>
                        <span>·</span>
                        <span>{{ $invoice->created_at->format('d/m/Y') }}</span>
                        <span>·</span>
                        <span>{{ $payMethod === 'transfer' ? 'Chuyển khoản' : 'Tiền mặt' }}</span>
                    </div>
                </div>

                {{-- Giá + badge + link --}}
                <div class="flex flex-col items-end gap-2 flex-shrink-0">
                    <span class="text-sm font-bold"
                          style="color:var(--accent,#e8b84b)">
                        {{ number_format($invoice->grand_total, 0, ',', '.') }}đ
                    </span>

                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-lg"
                          style="background:{{ $statusConfig['bg'] }};
                                 border:1px solid {{ $statusConfig['border'] }};
                                 color:{{ $statusConfig['color'] }}">
                        {{ $statusConfig['text'] }}
                    </span>

                    @if(!$compact)
                        <a href="{{ route('profile.order-detail', $invoice->id) }}"
                           class="text-xs font-semibold text-white/35
                                  hover:text-white/60 transition-colors duration-150
                                  flex items-center gap-1 mt-1">
                            Chi tiết
                            <svg width="10" height="10" fill="none" stroke="currentColor"
                                 stroke-width="2.5" viewBox="0 0 24 24">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>