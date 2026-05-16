<x-pages._layout
    page-title="Về Lycoria"
    page-icon="🎬"
    page-subtitle="Hệ thống đặt vé rạp chiếu phim trực tuyến hàng đầu Việt Nam">

    <h2>Chúng tôi là ai?</h2>
    <p>
        Lycoria được thành lập với sứ mệnh mang đến trải nghiệm xem phim tốt nhất cho
        người Việt Nam. Từ một startup nhỏ, chúng tôi đã phát triển thành hệ thống đặt vé
        trực tuyến với hàng chục rạp chiếu phim trên toàn quốc.
    </p>
    <p>
        Chúng tôi tin rằng điện ảnh không chỉ là giải trí — đó là nghệ thuật, là cảm xúc,
        và là sợi dây kết nối con người với nhau. Vì vậy, Lycoria cam kết mang đến
        nền tảng đặt vé đơn giản, nhanh chóng và đáng tin cậy.
    </p>

    <h2>Tầm nhìn & Sứ mệnh</h2>
    <h3>Tầm nhìn</h3>
    <p>
        Trở thành nền tảng đặt vé xem phim số 1 Việt Nam, kết nối hàng triệu khán giả
        với những tác phẩm điện ảnh xuất sắc nhất trong và ngoài nước.
    </p>
    <h3>Sứ mệnh</h3>
    <ul>
        <li>Đơn giản hóa trải nghiệm đặt vé — không xếp hàng, không chờ đợi</li>
        <li>Cung cấp thông tin phim chính xác và cập nhật liên tục</li>
        <li>Xây dựng cộng đồng người yêu điện ảnh Việt Nam</li>
        <li>Hỗ trợ các rạp chiếu phim địa phương phát triển bền vững</li>
    </ul>

    <h2>Con số ấn tượng</h2>
    <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:16px;margin:16px 0 24px;">
        @foreach([
            ['🏢', '10+', 'Rạp chiếu phim'],
            ['🎟️', '50K+', 'Vé đã bán'],
            ['👥', '20K+', 'Thành viên'],
            ['⭐', '4.8/5', 'Đánh giá trung bình'],
        ] as [$icon, $num, $label])
            <div style="background:rgba(232,184,75,.08);border:1px solid rgba(232,184,75,.2);
                        border-radius:16px;padding:20px;text-align:center;">
                <div style="font-size:24px;margin-bottom:6px;">{{ $icon }}</div>
                <div style="font-size:1.5rem;font-weight:900;color:#e8b84b;margin-bottom:2px;">
                    {{ $num }}
                </div>
                <div style="font-size:.75rem;color:rgba(240,240,242,.4);">{{ $label }}</div>
            </div>
        @endforeach
    </div>

    <h2>Đội ngũ của chúng tôi</h2>
    <p>
        Lycoria được xây dựng bởi đội ngũ trẻ đầy nhiệt huyết, gồm các kỹ sư phần mềm,
        chuyên gia UX/UI, và những người yêu điện ảnh cuồng nhiệt. Chúng tôi làm việc
        không ngừng nghỉ để cải thiện nền tảng mỗi ngày.
    </p>

    <h2>Liên hệ với chúng tôi</h2>
    <p>
        Có câu hỏi hay góp ý? Chúng tôi luôn lắng nghe.
        Hãy ghé thăm trang <a href="{{ route('pages.contact') }}">Liên hệ</a>
        hoặc gửi email về <strong>hello@Lycoria.com</strong>.
    </p>

</x-pages._layout>