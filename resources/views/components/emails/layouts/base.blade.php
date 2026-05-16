<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ $subject ?? 'Lycoria' }}</title>
    <style>
        /* Reset */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI',
                         Helvetica, Arial, sans-serif;
            background-color: #0f0f17;
            color: #f0f0f2;
            -webkit-font-smoothing: antialiased;
        }
        a { color: inherit; text-decoration: none; }
        img { max-width: 100%; display: block; }

        /* Wrapper */
        .wrapper {
            width: 100%;
            background-color: #0f0f17;
            padding: 40px 16px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 32px;
        }
        .logo {
            font-size: 28px;
            font-weight: 900;
            letter-spacing: -0.5px;
            color: #f0f0f2;
        }
        .logo span { color: #e8b84b; }
        .logo-sub {
            font-size: 12px;
            color: #6b6b80;
            margin-top: 4px;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        /* Card */
        .card {
            background: #1a1a28;
            border: 1px solid rgba(255,255,255,0.09);
            border-radius: 20px;
            overflow: hidden;
        }
        .card-header {
            padding: 32px 32px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .card-body {
            padding: 28px 32px;
        }

        /* Typography */
        .heading-xl {
            font-size: 24px;
            font-weight: 800;
            color: #ffffff;
            line-height: 1.3;
            margin-bottom: 8px;
        }
        .heading-lg {
            font-size: 18px;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 12px;
        }
        .text-body {
            font-size: 15px;
            line-height: 1.7;
            color: rgba(240,240,242,0.65);
        }
        .text-sm {
            font-size: 13px;
            color: rgba(240,240,242,0.45);
            line-height: 1.6;
        }
        .accent { color: #e8b84b; }

        /* Button */
        .btn-primary {
            display: inline-block;
            background: #e8b84b;
            color: #0f0f17 !important;
            font-size: 15px;
            font-weight: 700;
            padding: 14px 32px;
            border-radius: 14px;
            text-align: center;
            text-decoration: none !important;
        }

        /* Divider */
        .divider {
            border: none;
            border-top: 1px solid rgba(255,255,255,0.08);
            margin: 24px 0;
        }

        /* Info row */
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.06);
            font-size: 14px;
        }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: rgba(240,240,242,0.45); flex: 1; }
        .info-value {
            color: #f0f0f2;
            font-weight: 600;
            text-align: right;
            flex: 1;
            word-break: break-word;
        }

        /* Info section - Two column layout */
        .info-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
        }
        .info-section-left {
            border-right: 1px solid rgba(255,255,255,0.06);
            padding-right: 16px;
        }
        .info-section-right {
            padding-left: 16px;
        }

        @media (max-width: 600px) {
            .info-section { grid-template-columns: 1fr; }
            .info-section-left { border-right: none; border-bottom: 1px solid rgba(255,255,255,0.06); padding-right: 0; padding-bottom: 16px; margin-bottom: 16px; }
            .info-section-right { padding-left: 0; }
        }

        /* Badge */
        .badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .badge-success {
            background: rgba(52,211,153,0.15);
            border: 1px solid rgba(52,211,153,0.3);
            color: #34d399;
        }
        .badge-pending {
            background: rgba(251,191,36,0.15);
            border: 1px solid rgba(251,191,36,0.3);
            color: #fbbf24;
        }

        /* Price total */
        .price-total {
            background: rgba(232,184,75,0.1);
            border: 1px solid rgba(232,184,75,0.25);
            border-radius: 12px;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 16px;
        }
        .price-label {
            font-size: 14px;
            font-weight: 700;
            color: #e8b84b;
        }
        .price-amount {
            font-size: 22px;
            font-weight: 900;
            color: #e8b84b;
        }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 28px;
            padding: 0 16px;
        }
        .footer-logo {
            font-size: 16px;
            font-weight: 800;
            color: rgba(240,240,242,0.4);
            margin-bottom: 8px;
        }
        .footer-logo span { color: #e8b84b; }
        .footer-text {
            font-size: 12px;
            color: rgba(240,240,242,0.25);
            line-height: 1.6;
        }
        .footer-links {
            margin-top: 12px;
        }
        .footer-links a {
            font-size: 12px;
            color: rgba(240,240,242,0.35);
            margin: 0 8px;
            text-decoration: underline;
        }

        /* QR */
        .qr-box {
            background: #ffffff;
            border-radius: 16px;
            padding: 16px;
            display: inline-block;
            margin: 0 auto;
        }
        .qr-center { text-align: center; }

        /* Seat chip */
        .seat-chips { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 6px; }
        .seat-chip {
            background: rgba(232,184,75,0.12);
            border: 1px solid rgba(232,184,75,0.3);
            border-radius: 8px;
            padding: 4px 10px;
            font-size: 13px;
            font-weight: 700;
            color: #e8b84b;
        }

        /* Responsive */
        @media (max-width: 480px) {
            .card-header, .card-body { padding: 20px; }
            .heading-xl { font-size: 20px; }
            .price-amount { font-size: 18px; }
            .info-row { flex-direction: column; gap: 4px; }
            .info-value { text-align: left; max-width: 100%; }
        }
    </style>
</head>
<body>
<div class="wrapper">
    <div class="container">

        {{-- Logo --}}
        <div class="header">
            <div class="logo">Lycoria</div>
            <div class="logo-sub">Hệ thống đặt vé trực tuyến</div>
        </div>

        {{-- Nội dung chính --}}
        {{ $slot }}

        {{-- Footer --}}
        <div class="footer">
            <div class="footer-logo">Lycoria</div>
            <div class="footer-text">
                © {{ date('Y') }} Lycoria. Tất cả quyền được bảo lưu.<br>
                Email này được gửi tự động, vui lòng không reply.
            </div>
            <div class="footer-links">
                <a href="{{ url('/') }}">Trang chủ</a>
                <a href="#">Chính sách</a>
                <a href="#">Liên hệ</a>
            </div>
        </div>

    </div>
</div>
</body>
</html>