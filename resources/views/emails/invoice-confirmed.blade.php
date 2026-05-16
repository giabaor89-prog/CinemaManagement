@php
    // Lấy thông tin từ invoice đã eager loaded
    $ticketDetail = $invoice->invoiceDetails->first(fn($d) => $d->isTicket());
    $showtime     = $ticketDetail?->showtimeSeat?->showtime;
    $movie        = $showtime?->movie;
    $branch       = $showtime?->room?->branch;
    $invoiceCode  = str_pad($invoice->id, 6, '0', STR_PAD_LEFT);

    $seatLabels = $invoice->invoiceDetails
        ->filter(fn($d) => $d->isTicket())
        ->map(fn($d) => $d->showtimeSeat->physicalSeat->full_label)
        ->values();

    $isTransfer = $paymentMethod === 'transfer';
    $isPaid     = $invoice->transaction?->status === 'success';
@endphp

<x-emails.layouts.base>

    <div class="card">

        {{-- Header --}}
        <div class="card-header">
            <div style="display:flex;justify-content:space-between;align-items:flex-start;flex-wrap:wrap;gap:12px;">
                <div>
                    <div style="font-size:36px;margin-bottom:10px;">🎟️</div>
                    <div class="heading-xl">
                        @if($isTransfer)
                            Thanh toán thành công!
                        @else
                            Đặt chỗ thành công!
                        @endif
                    </div>
                    <p class="text-body" style="margin-top:6px;">
                        Xin chào <strong style="color:#f0f0f2">{{ $invoice->customer->name }}</strong>,
                        @if($isTransfer)
                            vé của bạn đã được xác nhận.
                        @else
                            vui lòng thanh toán tại quầy trong <strong style="color:#fbbf24">15 phút</strong>.
                        @endif
                    </p>
                </div>
                <div style="text-align:right;">
                    <div class="text-sm">Mã hóa đơn</div>
                    <div style="font-size:20px;font-weight:900;color:#e8b84b;margin-top:2px;">
                        #{{ $invoiceCode }}
                    </div>
                    <div style="margin-top:6px;">
                        @if($isPaid)
                            <span class="badge badge-success">Đã thanh toán</span>
                        @else
                            <span class="badge badge-pending">Chờ thanh toán</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Body --}}
        <div class="card-body">

            {{-- Hai cột: trái (thông tin + giá), phải (tóm tắt) --}}
            <div class="info-section">

                {{-- Cột trái: Thông tin suất chiếu + Chi tiết giá --}}
                <div class="info-section-left">

                    {{-- Thông tin phim & suất chiếu --}}
                    @if($movie && $showtime)
                        <div class="heading-lg">Thông tin suất chiếu</div>
                        <div>
                            <div class="info-row">
                                <span class="info-label">Phim</span>
                                <span class="info-value">{{ $movie->title }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Rạp</span>
                                <span class="info-value">{{ $branch?->name }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Phòng</span>
                                <span class="info-value">
                                    {{ $showtime->room->name }}
                                    · {{ $showtime->room->room_type }}
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Ngày chiếu</span>
                                <span class="info-value">
                                    {{ $showtime->start_time->format('d/m/Y') }}
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Giờ chiếu</span>
                                <span class="info-value accent" style="font-size:16px;">
                                    {{ $showtime->start_time->format('H:i') }}
                                </span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Ghế</span>
                                <span class="info-value">
                                    <div class="seat-chips">
                                        @foreach($seatLabels as $label)
                                            <span class="seat-chip">{{ $label }}</span>
                                        @endforeach
                                    </div>
                                </span>
                            </div>
                            @if($invoice->invoiceDetails->filter(fn($d) => $d->isService())->isNotEmpty())
                                <div class="info-row">
                                    <span class="info-label">Dịch vụ</span>
                                    <span class="info-value">
                                        @foreach($invoice->invoiceDetails->filter(fn($d) => $d->isService()) as $svc)
                                            {{ $svc->service->name }} × {{ $svc->quantity }}<br>
                                        @endforeach
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div style="margin-top:20px;padding-top:20px;border-top:1px solid rgba(255,255,255,0.06);">
                            <div class="heading-lg">Chi tiết thanh toán</div>
                            <div>
                                @foreach($invoice->invoiceDetails->filter(fn($d) => $d->isTicket()) as $detail)
                                    <div class="info-row">
                                        <span class="info-label">
                                            Ghế {{ $detail->showtimeSeat->physicalSeat->full_label }}
                                        </span>
                                        <span class="info-value">
                                            {{ number_format($detail->historical_price, 0, ',', '.') }}đ
                                        </span>
                                    </div>
                                @endforeach

                                @foreach($invoice->invoiceDetails->filter(fn($d) => $d->isService()) as $detail)
                                    <div class="info-row">
                                        <span class="info-label">
                                            {{ $detail->service->name }} × {{ $detail->quantity }}
                                        </span>
                                        <span class="info-value">
                                            {{ number_format($detail->lineTotal(), 0, ',', '.') }}đ
                                        </span>
                                    </div>
                                @endforeach

                                @if($invoice->voucher_discount > 0)
                                    <div class="info-row">
                                        <span class="info-label" style="color:#34d399;">
                                            Giảm giá ({{ $invoice->voucher?->code }})
                                        </span>
                                        <span class="info-value" style="color:#34d399;">
                                            -{{ number_format($invoice->voucher_discount, 0, ',', '.') }}đ
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                </div>

                {{-- Cột phải: Tóm tắt & Tổng tiền --}}
                <div class="info-section-right">
                    <div class="price-total" style="margin-top:0;">
                        <span class="price-label">Tổng cộng</span>
                        <span class="price-amount">
                            {{ number_format($invoice->grand_total, 0, ',', '.') }}đ
                        </span>
                    </div>
                </div>

            </div>

            <hr class="divider">

            {{-- QR hoặc hướng dẫn tiền mặt --}}
            @if($isTransfer && $qrUrl)
                <div class="heading-lg" style="text-align:center;">
                    Thanh toán đã hoàn tất ✅
                </div>
                <p class="text-body" style="text-align:center;margin-bottom:20px;">
                    Giao dịch của bạn đã được xác nhận thành công.
                    Vé sẽ được kiểm tra tại cổng vào rạp.
                </p>
                <div class="qr-center" style="margin-bottom:8px;">
                    <div class="qr-box">
                        <img src="{{ $qrUrl }}"
                             alt="QR Code" width="180" height="180"
                             style="display:block;">
                    </div>
                </div>
                <p class="text-sm" style="text-align:center;margin-top:12px;">
                    Lưu ảnh QR này để đối chiếu nếu cần thiết
                </p>
            @else
                {{-- Tiền mặt --}}
                <div style="background:rgba(251,191,36,0.08);border:1px solid rgba(251,191,36,0.25);
                            border-radius:14px;padding:20px;text-align:center;">
                    <div style="font-size:32px;margin-bottom:10px;">⏰</div>
                    <div style="font-size:15px;font-weight:700;color:#fbbf24;margin-bottom:6px;">
                        Vui lòng thanh toán tại quầy
                    </div>
                    <div class="text-sm">
                        Xuất trình email này hoặc mã hóa đơn
                        <strong style="color:#fbbf24;">#{{ $invoiceCode }}</strong>
                        tại quầy trong vòng <strong style="color:#fbbf24;">15 phút</strong>.
                    </div>
                </div>
            @endif

            <hr class="divider">

            {{-- CTA --}}
            <div style="text-align:center;padding:4px 0;">
                <p class="text-body" style="margin-bottom:20px;">
                    Chúc bạn xem phim vui vẻ! 🍿
                </p>
                <a href="{{ url('/') }}" class="btn-primary">
                    🎬 Đặt vé phim khác
                </a>
            </div>

        </div>
    </div>

</x-emails.layouts.base>