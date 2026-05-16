<x-pages._layout
    page-title="Ưu đãi thành viên"
    page-icon="⭐"
    page-subtitle="Càng mua nhiều vé, càng nhận nhiều ưu đãi hấp dẫn">

    {{-- Bảng hạng thành viên --}}
    <h2 style="margin-top:0">Các hạng thành viên</h2>

    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-bottom:32px;">
        @foreach([
            ['🥉', 'Bronze', '#cd7f32', 'rgba(205,127,50,.15)', 'rgba(205,127,50,.3)',
             '0 điểm', [
                 'Đặt vé trực tuyến 24/7',
                 'Nhận thông báo phim mới',
                 'Lịch sử đặt vé',
             ]],
            ['🥈', 'Silver', '#c0c0c0', 'rgba(192,192,192,.15)', 'rgba(192,192,192,.3)',
             '500 điểm', [
                 'Tất cả quyền lợi Bronze',
                 'Ưu tiên chọn ghế VIP',
                 'Giảm 5% cho mỗi vé',
                 'Sinh nhật tặng 1 vé miễn phí',
             ]],
            ['🥇', 'Gold', '#e8b84b', 'rgba(232,184,75,.15)', 'rgba(232,184,75,.3)',
             '2000 điểm', [
                 'Tất cả quyền lợi Silver',
                 'Giảm 10% cho mỗi vé',
                 'Miễn phí bắp rang cỡ M',
                 'Đặt vé trước 3 ngày',
                 'Hotline VIP riêng',
             ]],
        ] as [$icon, $name, $color, $bg, $border, $minPoints, $benefits])
            <div style="background:{{ $bg }};border:1px solid {{ $border }};
                        border-radius:20px;padding:24px;text-align:center;">
                <div style="font-size:36px;margin-bottom:10px;">{{ $icon }}</div>
                <div style="font-size:1.25rem;font-weight:900;color:{{ $color }};
                            margin-bottom:4px;">
                    {{ $name }}
                </div>
                <div style="font-size:.75rem;color:rgba(240,240,242,.4);margin-bottom:16px;">
                    Từ {{ $minPoints }}
                </div>
                <ul style="text-align:left;list-style:none;padding:0;margin:0;">
                    @foreach($benefits as $b)
                        <li style="font-size:.8rem;color:rgba(240,240,242,.6);
                                   padding:4px 0 4px 18px;position:relative;">
                            <span style="position:absolute;left:0;color:{{ $color }}">✓</span>
                            {{ $b }}
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>

    <h2>Cách tích điểm</h2>
    <ul>
        <li>Mua 1 vé Standard → tích 10 điểm</li>
        <li>Mua 1 vé VIP → tích 15 điểm</li>
        <li>Mua 1 vé Premium → tích 20 điểm</li>
        <li>Mua 1 vé Sweetbox → tích 30 điểm</li>
        <li>Giới thiệu bạn bè đăng ký → thưởng 50 điểm</li>
        <li>Sinh nhật → thưởng 100 điểm</li>
    </ul>

    <h2>Cách sử dụng điểm</h2>
    <ul>
        <li>100 điểm = 10.000đ giảm giá cho đơn hàng tiếp theo</li>
        <li>Điểm không có thời hạn sử dụng</li>
        <li>Điểm được cộng ngay sau khi thanh toán thành công</li>
        <li>Có thể kết hợp điểm với voucher khuyến mãi</li>
    </ul>

    <h2>Điều kiện duy trì hạng</h2>
    <p>
        Hạng thành viên được đánh giá lại mỗi 12 tháng dựa trên tổng điểm tích lũy
        trong năm. Nếu điểm không đạt ngưỡng tối thiểu, hạng sẽ được điều chỉnh
        về hạng phù hợp vào đầu năm tiếp theo.
    </p>

    @auth
        <div style="background:rgba(232,184,75,.1);border:1px solid rgba(232,184,75,.25);
                    border-radius:16px;padding:20px;text-align:center;margin-top:24px;">
            <div style="font-size:.9rem;color:rgba(240,240,242,.6);margin-bottom:12px;">
                Điểm hiện tại của bạn:
                <strong style="color:#e8b84b;font-size:1.25rem;">
                    {{ number_format(Auth::user()->points, 0, ',', '.') }}
                </strong>
                điểm
            </div>
            <a href="{{ route('profile.show') }}"
               style="display:inline-block;padding:10px 24px;border-radius:12px;
                      background:#e8b84b;color:#080810;font-size:.875rem;font-weight:700;
                      text-decoration:none;">
                Xem tài khoản của tôi →
            </a>
        </div>
    @else
        <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);
                    border-radius:16px;padding:20px;text-align:center;margin-top:24px;">
            <div style="font-size:.9rem;color:rgba(240,240,242,.5);margin-bottom:12px;">
                Đăng ký ngay để bắt đầu tích điểm và nhận ưu đãi!
            </div>
            <a href="{{ route('register') }}"
               style="display:inline-block;padding:10px 24px;border-radius:12px;
                      background:#e8b84b;color:#080810;font-size:.875rem;font-weight:700;
                      text-decoration:none;">
                Đăng ký miễn phí →
            </a>
        </div>
    @endauth

</x-pages._layout>