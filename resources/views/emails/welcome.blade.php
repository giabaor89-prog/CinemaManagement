<x-emails.layouts.base>

    <div class="card">
        {{-- Header --}}
        <div class="card-header">
            <div style="font-size:40px;margin-bottom:12px;">🎬</div>
            <div class="heading-xl">Chào mừng bạn đến với Lycoria!</div>
            <p class="text-body" style="margin-top:8px;">
                Xin chào <strong style="color:#f0f0f2">{{ $user->name }}</strong>,
                tài khoản của bạn đã được tạo thành công.
            </p>
        </div>

        {{-- Body --}}
        <div class="card-body">

            {{-- Hai cột: trái (thông tin tài khoản), phải (ưu đãi) --}}
            <div class="info-section">

                {{-- Cột trái: Thông tin tài khoản --}}
                <div class="info-section-left">

                    <div class="heading-lg">Thông tin tài khoản</div>
                    <div>
                        <div class="info-row">
                            <span class="info-label">Họ và tên</span>
                            <span class="info-value">{{ $user->name }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Email</span>
                            <span class="info-value">{{ $user->email }}</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Hạng thành viên</span>
                            <span class="info-value accent">
                                🏅 {{ $user->membership?->name ?? 'Bronze' }}
                            </span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Điểm tích lũy</span>
                            <span class="info-value">{{ $user->points }} điểm</span>
                        </div>
                    </div>

                </div>

                {{-- Cột phải: Ưu đãi thành viên --}}
                <div class="info-section-right">

                    <div class="heading-lg">Quyền lợi thành viên</div>
                    <table width="100%" cellpadding="0" cellspacing="0" style="border-collapse:collapse;">
                        @foreach([
                            ['🎟️', 'Đặt vé trực tuyến', 'Không cần xếp hàng tại quầy'],
                            ['⭐', 'Tích điểm mỗi giao dịch', 'Đổi điểm lấy ưu đãi hấp dẫn'],
                            ['🔔', 'Thông báo sớm', 'Nhận thông tin phim mới trước tiên'],
                        ] as [$icon, $title, $desc])
                            <tr>
                                <td style="padding:10px 0;vertical-align:top;width:36px;font-size:20px;">
                                    {{ $icon }}
                                </td>
                                <td style="padding:10px 0 10px 8px;vertical-align:top;">
                                    <div style="font-size:14px;font-weight:700;color:#f0f0f2;margin-bottom:2px;">
                                        {{ $title }}
                                    </div>
                                    <div class="text-sm">{{ $desc }}</div>
                                </td>
                            </tr>
                        @endforeach
                    </table>

                </div>

            </div>

            <hr class="divider">

            {{-- CTA --}}
            <div style="text-align:center;padding:8px 0;">
                <p class="text-body" style="margin-bottom:20px;">
                    Khám phá ngay các bộ phim đang chiếu và đặt vé trong vài giây!
                </p>
                <a href="{{ url('/') }}" class="btn-primary">
                    🎬 Xem phim ngay
                </a>
            </div>

        </div>
    </div>

</x-emails.layouts.base>