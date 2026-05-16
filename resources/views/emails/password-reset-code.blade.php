<x-emails.layouts.base>

    <div class="card">
        <div class="card-header">
            <div style="font-size:40px;margin-bottom:12px;">🔐</div>
            <div class="heading-xl">Đặt lại mật khẩu</div>
            <p class="text-body" style="margin-top:8px;">
                Xin chào <strong style="color:#f0f0f2">{{ $user->name }}</strong>,
                đây là mã xác nhận để đặt lại mật khẩu của bạn.
            </p>
        </div>

        <div class="card-body">

            {{-- Hai cột: trái (mã + thông tin), phải (cảnh báo) --}}
            <div class="info-section">

                {{-- Cột trái: Mã xác nhận + Thông tin --}}
                <div class="info-section-left">

                    {{-- Mã 6 số --}}
                    <div style="margin:8px 0 28px;">
                        <div style="font-size:11px;font-weight:700;letter-spacing:2px;
                                    text-transform:uppercase;color:rgba(240,240,242,.35);
                                    margin-bottom:14px;">
                            MÃ XÁC NHẬN CỦA BẠN
                        </div>
                        <div style="display:inline-flex;gap:8px;">
                            @foreach(str_split($code) as $digit)
                                <div style="width:44px;height:56px;border-radius:12px;
                                            background:rgba(232,184,75,.12);
                                            border:2px solid rgba(232,184,75,.4);
                                            display:flex;align-items:center;justify-content:center;
                                            font-size:28px;font-weight:900;color:#e8b84b;
                                            font-family:monospace;">
                                    {{ $digit }}
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Thông tin --}}
                    <div style="background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.08);
                                border-radius:14px;padding:16px 20px;">
                        <div class="info-row">
                            <span class="info-label">Hiệu lực</span>
                            <span class="info-value">10 phút</span>
                        </div>
                        <div class="info-row">
                            <span class="info-label">Tài khoản</span>
                            <span class="info-value">{{ $user->email }}</span>
                        </div>
                    </div>

                </div>

                {{-- Cột phải: Cảnh báo bảo mật --}}
                <div class="info-section-right">

                    {{-- Cảnh báo --}}
                    <div style="background:rgba(248,113,113,.08);border:1px solid rgba(248,113,113,.2);
                                border-radius:12px;padding:14px 18px;margin-top:0;">
                        <div style="font-size:13px;color:rgba(248,113,113,.9);font-weight:600;
                                    margin-bottom:4px;">
                            ⚠️ Lưu ý bảo mật
                        </div>
                        <div style="font-size:12px;color:rgba(240,240,242,.45);line-height:1.6;">
                            Không chia sẻ mã này cho bất kỳ ai. Lycoria sẽ không bao giờ
                            yêu cầu mã xác nhận qua điện thoại hay chat.
                            Nếu bạn không yêu cầu đặt lại mật khẩu, hãy bỏ qua email này.
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>

</x-emails.layouts.base>