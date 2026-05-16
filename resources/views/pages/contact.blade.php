<x-pages._layout
    page-title="Liên hệ"
    page-icon="📬"
    page-subtitle="Chúng tôi luôn sẵn sàng lắng nghe bạn">

    {{-- Grid thông tin + form --}}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:32px;margin-bottom:32px;">

        {{-- Thông tin liên hệ --}}
        <div>
            <h2 style="margin-top:0">Thông tin liên hệ</h2>
            @foreach([
                ['📍', 'Địa chỉ',    '72 Lê Thánh Tôn, Bến Nghé, Quận 1, TP.HCM'],
                ['📞', 'Hotline',     '1800 6789 (Miễn phí, 8:00–22:00)'],
                ['✉️', 'Email',       'lycoris@gmail.com'],
                ['💬', 'Fanpage',     'facebook.com/lycoria'],
            ] as [$icon, $label, $value])
                <div style="display:flex;gap:12px;margin-bottom:16px;align-items:flex-start;">
                    <span style="font-size:18px;flex-shrink:0;margin-top:2px;">{{ $icon }}</span>
                    <div>
                        <div style="font-size:.75rem;color:rgba(240,240,242,.35);
                                    text-transform:uppercase;letter-spacing:.05em;
                                    margin-bottom:2px;">
                            {{ $label }}
                        </div>
                        <div style="font-size:.9rem;color:rgba(240,240,242,.7);font-weight:500;">
                            {{ $value }}
                        </div>
                    </div>
                </div>
            @endforeach

            <h3>Giờ làm việc</h3>
            <ul>
                <li>Thứ 2 – Thứ 6: 8:00 – 22:00</li>
                <li>Thứ 7 – Chủ nhật: 9:00 – 23:00</li>
                <li>Lễ, Tết: Theo thông báo</li>
            </ul>
        </div>

        {{-- Form liên hệ --}}
        <div>
            <h2 style="margin-top:0">Gửi tin nhắn</h2>

            @if(session('contact_success'))
                <div style="background:rgba(52,211,153,.1);border:1px solid rgba(52,211,153,.25);
                            border-radius:12px;padding:12px 16px;margin-bottom:16px;
                            font-size:.85rem;color:#34d399;">
                    ✅ Tin nhắn của bạn đã được gửi! Chúng tôi sẽ phản hồi trong 24 giờ.
                </div>
            @endif

            <form method="POST" action="{{ route('pages.contact.send') }}"
                  style="display:flex;flex-direction:column;gap:12px;">
                @csrf
                <div>
                    <input type="text" name="name"
                           value="{{ old('name') }}"
                           placeholder="Họ và tên *"
                           required
                           style="width:100%;padding:12px 16px;border-radius:12px;
                                  border:1px solid rgba(255,255,255,.1);
                                  background:rgba(255,255,255,.05);
                                  color:rgba(240,240,242,.85);font-size:.875rem;
                                  outline:none;box-sizing:border-box;">
                </div>
                <div>
                    <input type="email" name="email"
                           value="{{ old('email', Auth::user()?->email) }}"
                           placeholder="Email *"
                           required
                           style="width:100%;padding:12px 16px;border-radius:12px;
                                  border:1px solid rgba(255,255,255,.1);
                                  background:rgba(255,255,255,.05);
                                  color:rgba(240,240,242,.85);font-size:.875rem;
                                  outline:none;box-sizing:border-box;">
                </div>
                <div>
                    <select name="subject"
                            style="width:100%;padding:12px 16px;border-radius:12px;
                                   border:1px solid rgba(255,255,255,.1);
                                   background:rgba(18,18,28,.9);
                                   color:rgba(240,240,242,.7);font-size:.875rem;
                                   outline:none;box-sizing:border-box;">
                        <option value="">-- Chủ đề --</option>
                        @foreach([
                            'Hỗ trợ đặt vé',
                            'Vấn đề thanh toán',
                            'Khiếu nại / Hoàn tiền',
                            'Góp ý cải thiện',
                            'Hợp tác kinh doanh',
                            'Khác',
                        ] as $opt)
                            <option value="{{ $opt }}" {{ old('subject') === $opt ? 'selected' : '' }}>
                                {{ $opt }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <textarea name="message"
                              placeholder="Nội dung tin nhắn *"
                              rows="4"
                              required
                              style="width:100%;padding:12px 16px;border-radius:12px;
                                     border:1px solid rgba(255,255,255,.1);
                                     background:rgba(255,255,255,.05);
                                     color:rgba(240,240,242,.85);font-size:.875rem;
                                     outline:none;resize:vertical;box-sizing:border-box;
                                     font-family:inherit;">{{ old('message') }}</textarea>
                </div>
                <button type="submit"
                        style="padding:12px 24px;border-radius:12px;border:none;
                               background:#e8b84b;color:#080810;font-size:.875rem;
                               font-weight:700;cursor:pointer;transition:opacity .2s;"
                        onmouseover="this.style.opacity='.85'"
                        onmouseout="this.style.opacity='1'">
                    📨 Gửi tin nhắn
                </button>
            </form>
        </div>
    </div>

    <h2>Câu hỏi thường gặp</h2>
    @foreach([
        ['Làm thế nào để hủy vé?',
         'Vé đã mua không được hoàn tiền. Trong trường hợp đặc biệt (rạp hủy suất chiếu), chúng tôi sẽ chủ động liên hệ và hoàn tiền trong vòng 3–5 ngày làm việc.'],
        ['Tôi không nhận được email xác nhận?',
         'Vui lòng kiểm tra hòm thư spam/junk. Nếu không thấy sau 5 phút, hãy liên hệ hotline 1800 6789.'],
        ['Có thể đổi suất chiếu sau khi mua vé không?',
         'Hiện tại hệ thống chưa hỗ trợ đổi suất chiếu trực tuyến. Vui lòng liên hệ trực tiếp quầy vé của rạp trước 30 phút suất chiếu.'],
    ] as [$q, $a])
        <div style="margin-bottom:16px;padding:16px 20px;border-radius:14px;
                    background:rgba(255,255,255,.03);border:1px solid rgba(255,255,255,.07);">
            <div style="font-size:.9rem;font-weight:700;color:rgba(240,240,242,.8);
                        margin-bottom:6px;">{{ $q }}</div>
            <div style="font-size:.85rem;color:rgba(240,240,242,.45);line-height:1.7;">
                {{ $a }}
            </div>
        </div>
    @endforeach

</x-pages._layout>