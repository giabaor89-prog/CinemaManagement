<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <a href="{{ route('home') }}" class="logo">
                <img src="{{ asset('assets/images/brand/Lycoria-Logo.png') }}" 
                alt="Lycoria Logo" 
                class="h-50" 
                onerror="this.parentElement.textContent='Lycoria'">
            </a>
            <p>Hệ thống đặt vé rạp chiếu phim trực tuyến hàng đầu Việt Nam.</p>
        </div>

        <div class="footer-links">
    <div class="footer-col">
        <h4>Dịch vụ</h4>
        <a href="{{ route('movies.now-showing') }}">Mua vé online</a>
        <a href="{{ route('pages.membership') }}">Ưu đãi thành viên</a>
    </div>
    <div class="footer-col">
        <h4>Hỗ trợ</h4>
        <a href="{{ route('pages.about') }}">Về chúng tôi</a>
        <a href="{{ route('pages.privacy') }}">Chính sách bảo mật</a>
        <a href="{{ route('pages.terms') }}">Điều khoản sử dụng</a>
        <a href="{{ route('pages.contact') }}">Liên hệ</a>
    </div>
</div>
    </div>

    <div class="footer-bottom">
        <span>© {{ date('Y') }} Lycoria. Dữ liệu mang tính minh họa.</span>
        <div class="footer-socials">
            <a href="#" aria-label="Facebook">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
                </svg>
            </a>
            <a href="#" aria-label="YouTube">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46a2.78 2.78 0 0 0-1.95 1.96A29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58A2.78 2.78 0 0 0 3.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.4a2.78 2.78 0 0 0 1.95-1.95A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/>
                    <polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02" fill="#0a0a0c"/>
                </svg>
            </a>
        </div>
    </div>
</footer>