<!-- Lyra Chatbox Component - Only show on non-admin pages -->
<div x-cloak 
     x-data="chatboxComponent()" 
     class="fixed bottom-4 right-4 z-50"
     @keydown.escape="minimized = true"
     @if(Route::is('admin.*')) style="display: none;" @endif>
    
    <!-- Floating Button (khi chatbox đang minimize) -->
    <button x-show="minimized" 
            @click.stop="minimized = false"
            class="relative w-14 h-14 rounded-full bg-gradient-to-br from-amber-500 to-yellow-600 shadow-lg hover:shadow-xl transition-all duration-300 flex items-center justify-center text-white animate-pulse">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
        </svg>
        <span class="absolute -top-2 -right-2 w-5 h-5 bg-red-500 rounded-full text-xs flex items-center justify-center text-white font-bold">
            1
        </span>
    </button>

    <!-- Chatbox ContLyraner (khi không minimize) -->
    <div x-show="!minimized" 
         @click.outside="minimized = true"
         class="w-full max-w-sm bg-slate-900 rounded-2xl shadow-2xl overflow-hidden flex flex-col h-[650px] animate-in fade-in slide-in-from-bottom-4 duration-300"
         style="display: none;">

        <!-- Header -->
        <div class="bg-gradient-to-r from-amber-500 to-yellow-600 px-6 py-4 text-white flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white bg-opacity-20 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 5a2 2 0 012-2h3.28a1 1 0 00.948-.684l1.498-4.493a1 1 0 011.502 0l1.498 4.493a1 1 0 00.948.684H17a2 2 0 012 2v2a1 1 0 11-2 0V5H5v12a1 1 0 11-2 0V5z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="font-bold text-sm">Hỗ Trợ Rạp Phim</h3>
                    <p class="text-xs opacity-80">Trợ lý Lyra 24/7</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button @click.stop="refreshChat()" 
                        class="p-1.5 hover:bg-white hover:bg-opacity-20 rounded-full transition-colors"
                        title="Làm mới">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                </button>
                <button @click.stop="minimized = true" 
                        class="p-1.5 hover:bg-white hover:bg-opacity-20 rounded-full transition-colors"
                        title="Đóng">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Messages ContLyraner -->
        <div class="flex-1 overflow-y-auto bg-slate-800 p-4 space-y-4"
             x-ref="messagesContLyraner"
             @scroll="handleScroll()">
            
            <!-- Welcome Message from Lyra -->
            <div class="flex gap-2 animate-in fade-in slide-in-from-left-4">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-yellow-500 flex items-center justify-center flex-shrink-0 text-white text-xs font-bold">
                    Lyra
                </div>
                <div class="flex-1">
                    <div class="bg-slate-700 border border-amber-600/40 rounded-xl px-4 py-2 text-sm text-gray-200 leading-relaxed">
                        <p class="font-medium text-amber-400 mb-1">👋 Xin chào bạn!</p>
                        <p>Tôi là trợ lý Lyra. Tôi sẵn sàng giúp bạn:</p>
                        <ul class="mt-2 space-y-1 text-xs">
                            <li>• Tìm kiếm phim hay</li>
                            <li>• Hỗ trợ đặt vé</li>
                            <li>• Trả lời các câu hỏi</li>
                        </ul>
                    </div>
                    <span class="text-xs text-gray-400 mt-1 block">Vừa xong</span>
                </div>
            </div>

            <!-- User Message Example (Hidden by default) -->
            <template x-for="message in messages" :key="message.id">
                <div :class="['flex gap-2 animate-in fade-in slide-in-from-bottom-2', message.type === 'user' ? 'flex-row-reverse' : '']">
                    <!-- Avatar -->
                    <div :class="['w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0 text-white text-xs font-bold', 
                                  message.type === 'user' ? 'bg-amber-500' : 'bg-gradient-to-br from-amber-400 to-yellow-500']">
                        <span x-text="message.type === 'user' ? 'BẠN' : 'Lyra'"></span>
                    </div>
                    <!-- Message Bubble -->
                    <div :class="['flex-1', message.type === 'user' ? 'flex justify-end' : '']">
                        <div :class="['rounded-xl px-4 py-2 text-sm leading-relaxed max-w-[65%]', 
                                      message.type === 'user' 
                                        ? 'bg-gradient-to-br from-amber-500 to-yellow-600 text-white rounded-br-none' 
                                        : 'bg-slate-700 border border-amber-600/40 text-gray-200 rounded-bl-none']"
                             x-html="message.content">
                        </div>
                        <span class="text-xs text-gray-400 mt-1 block" :class="message.type === 'user' ? 'text-right' : 'text-left'"
                              x-text="formatTime(message.timestamp)">
                        </span>
                    </div>
                </div>
            </template>

            <!-- Loading Indicator -->
            <div x-show="isLoading" class="flex gap-2 animate-in fade-in">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-yellow-500 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-white animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </div>
                <div class="flex-1 bg-slate-700 border border-amber-600/40 rounded-xl px-4 py-2">
                    <div class="flex gap-1">
                        <div class="w-2 h-2 bg-amber-400 rounded-full animate-bounce" style="animation-delay: 0s"></div>
                        <div class="w-2 h-2 bg-amber-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                        <div class="w-2 h-2 bg-amber-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="bg-slate-900 border-t border-amber-600/30 p-4">
            <form @submit.prevent="sendMessage" class="flex gap-2">
                <input x-model="messageInput"
                       type="text"
                       placeholder="Nhập câu hỏi của bạn..."
                       class="flex-1 bg-slate-700 border border-slate-600 text-gray-200 rounded-full px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent transition-all placeholder-gray-400"
                       @keydown.enter="sendMessage()"
                       :disabled="isLoading">
                <button type="submit"
                        @click.stop="sendMessage()"
                        :disabled="!messageInput.trim() || isLoading"
                        :class="['p-2 rounded-full transition-all duration-200 flex items-center justify-center',
                                 messageInput.trim() && !isLoading 
                                   ? 'bg-gradient-to-r from-amber-500 to-yellow-600 text-white hover:shadow-lg transform hover:scale-105' 
                                   : 'bg-slate-600 text-gray-500 cursor-not-allowed']">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5.951-1.429 5.951 1.429a1 1 0 001.169-1.409l-7-14z"></path>
                    </svg>
                </button>
            </form>
            <p class="text-xs text-gray-400 text-center mt-2">Lyra - Trợ lý ảo của chúng tôi</p>
        </div>
    </div>

    <!-- Modal: Booking Form -->
    <div x-show="showBookingModal"
         @click.outside="showBookingModal = false"
         @keydown.escape="showBookingModal = false"
         class="fixed inset-0 z-[60] flex items-center justify-center bg-black/50 p-4"
         style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 animate-in zoom-in-95 duration-200">
            <h2 class="text-xl font-bold text-slate-900 mb-4">🎫 Đặt Vé Xem Phim</h2>
            
            <form @submit.prevent="submitBooking" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Phim muốn xem</label>
                    <input x-model="bookingForm.movie"
                           type="text"
                           placeholder="Chọn phim..."
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Ngày chiếu</label>
                    <input x-model="bookingForm.date"
                           type="date"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Suất chiếu</label>
                    <input x-model="bookingForm.showtime"
                           type="time"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Số lượng vé</label>
                    <input x-model.number="bookingForm.quantity"
                           type="number"
                           min="1"
                           max="10"
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button"
                            @click.stop="showBookingModal = false"
                            class="flex-1 px-4 py-2 border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 transition-colors font-medium">
                        Hủy
                    </button>
                    <button type="submit"
                            class="flex-1 px-4 py-2 bg-gradient-to-r from-amber-500 to-yellow-600 text-white rounded-lg hover:shadow-lg transition-all font-medium">
                        Đặt Vé
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Contact Form -->
    <div x-show="showContactModal"
         @click.outside="showContactModal = false"
         @keydown.escape="showContactModal = false"
         class="fixed inset-0 z-[60] flex items-center justify-center bg-black/50 p-4"
         style="display: none;">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 animate-in zoom-in-95 duration-200">
            <h2 class="text-xl font-bold text-slate-900 mb-4">📞 Liên Hệ Với Chúng Tôi</h2>
            
            <form @submit.prevent="submitContact" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Họ tên</label>
                    <input x-model="contactForm.name"
                           type="text"
                           placeholder="Nhập tên của bạn..."
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <input x-model="contactForm.email"
                           type="email"
                           placeholder="Nhập email..."
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Số điện thoại</label>
                    <input x-model="contactForm.phone"
                           type="tel"
                           placeholder="Nhập số điện thoại..."
                           class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Tin nhắn</label>
                    <textarea x-model="contactForm.message"
                              placeholder="Viết tin nhắn của bạn..."
                              rows="3"
                              class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 resize-none"></textarea>
                </div>

                <div class="flex gap-3 pt-4">
                    <button type="button"
                            @click.stop="showContactModal = false"
                            class="flex-1 px-4 py-2 border border-slate-300 text-slate-700 rounded-lg hover:bg-slate-50 transition-colors font-medium">
                        Hủy
                    </button>
                    <button type="submit"
                            class="flex-1 px-4 py-2 bg-gradient-to-r from-amber-500 to-yellow-600 text-white rounded-lg hover:shadow-lg transition-all font-medium">
                        Gửi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function chatboxComponent() {
    return {
        // UI State
        minimized: true,
        messageInput: '',
        isLoading: false,
        messages: [],
        messageTokenEstimate: 0,  // ước tính token history

        // Modal States
        showBookingModal: false,
        showContactModal: false,

        // Form Data
        bookingForm: {
            movie: '',
            date: '',
            showtime: '',
            quantity: 1,
        },
        contactForm: {
            name: '',
            email: '',
            phone: '',
            message: '',
        },
        
        /**
         * Gửi tin nhắn
         */
        async sendMessage() {
            if (!this.messageInput.trim() || this.isLoading) return;

            const userMsg = this.messageInput.trim();
            this.messages.push({
                id: Date.now(), 
                type: 'user',
                content: userMsg, 
                timestamp: new Date()
            });

            // Ước tính token history
            const historyText = this.messages
                .map(m => m.content).join(' ');
            this.messageTokenEstimate = Math.floor(
                historyText.length / 3
            );

            // Check should summarize (fire-and-forget)
            this.checkAndSummarize();

            // Lưu history để gửi lên server
            const history = this.messages.slice(-6).map(m => ({
                role:    m.type === 'user' ? 'user' : 'assistant',
                content: m.content,
            }));

            this.messageInput = '';
            this.isLoading = true;
            this.$nextTick(() => this.scrollToBottom());

            try {
                // Create abort controller for request timeout (3 minutes for AI inference)
                const controller = new AbortController();
                const timeoutId = setTimeout(() => controller.abort(), 180000); // 180s timeout

                const res = await fetch('/api/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type':  'application/json',
                        'X-CSRF-TOKEN':  document.querySelector('meta[name="csrf-token"]').content,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: JSON.stringify({ 
                        message: userMsg, 
                        history 
                    }),
                    signal: controller.signal,
                });

                clearTimeout(timeoutId);

                const data = await res.json();

                // Xây dựng content hiển thị
                let content = data.content;

                if (data.type === 'booking_link' && data.url) {
                    // Escape URL để dùng trong regex an toàn
                    const escapedUrl = data.url.replace(
                        /[.*+?^${}()|[\]\\]/g, '\\$&'
                    );
                    
                    // Tạo thẻ <a> sạch, label cố định thay vì dùng URL làm label
                    const linkHtml = `<a href="${data.url}" 
                        class="chat-booking-link" 
                        target="_blank"
                        style="display:inline-block;margin-top:6px;
                               padding:4px 12px;border-radius:8px;
                               background:rgba(232,184,75,0.15);
                               border:1px solid rgba(232,184,75,0.4);
                               color:#e8b84b;font-weight:700;
                               font-size:0.8rem;text-decoration:none;">
                        🎟️ Đặt vé ngay
                    </a>`;
                    
                    // Replace URL pattern trong text — 
                    // chỉ replace đúng URL, không ăn ký tự xung quanh
                    // Pattern: URL bắt đầu bằng /phim/ đến hết slug /dat-ve
                    content = content.replace(
                        new RegExp(escapedUrl + '[^\\s<>\'"]*', 'g'),
                        linkHtml
                    );
                    
                    // Fallback: nếu URL không xuất hiện trong text
                    // (AI trả text khác không chứa URL)
                    // thì append link vào cuối
                    if (!content.includes('chat-booking-link')) {
                        content += '<br>' + linkHtml;
                    }
                } else if (data.type === 'movies' && data.items?.length) {
                    content += this.renderMovieItems(data.items);
                } else if (data.type === 'showtimes' && data.items?.length) {
                    content += this.renderShowtimeItems(data.items);
                } else if (data.type === 'links' && data.items?.length) {
                    content += this.renderLinkItems(data.items);
                }

                // Thêm AI response vào chat
                this.messages.push({
                    id: Date.now(), 
                    type: 'bot',
                    content, 
                    timestamp: new Date()
                });

                // ✅ PARSE ACTION từ Python API
                if (data.action === 'BOOKING') {
                    // Hiển thị form đặt vé
                    this.resetBookingForm();
                    this.showBookingModal = true;
                } else if (data.action === 'CONTACT') {
                    // Hiển thị form liên hệ
                    this.resetContactForm();
                    this.showContactModal = true;
                }

            } catch (e) {
                console.error('Chat error:', e);
                
                // Determine error message based on error type
                let errorContent = '❌ Có lỗi xảy ra, vui lòng thử lại sau.';
                
                if (e.name === 'AbortError') {
                    errorContent = '⏱️ Trời ơi, Lyra đang suy nghĩ quá lâu! 😅\n\nVui lòng:\n• Thử lại với câu hỏi ngắn hơn\n• Hoặc gọi hotline **1800 6789** để được hỗ trợ trực tiếp';
                } else if (e instanceof TypeError && e.message.includes('Failed to fetch')) {
                    errorContent = '🔌 Không thể kết nối tới Lyra. Vui lòng kiểm tra kết nối mạng và thử lại.';
                }
                
                this.messages.push({
                    id: Date.now(), 
                    type: 'bot',
                    content: errorContent,
                    timestamp: new Date()
                });
            } finally {
                this.isLoading = false;
                this.$nextTick(() => this.scrollToBottom());
            }
        },

        /**
         * Check if should summarize and trigger if needed (async, non-blocking)
         */
        async checkAndSummarize() {
            // Quick local check first
            // Token > 400 hoặc messages > 12 → trigger
            const quickCheck = this.messageTokenEstimate > 400
                || this.messages.length > 12;

            if (!quickCheck) return;

            // Gọi backend check entropy
            try {
                const checkRes = await fetch('/api/chat/should-summarize', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content,
                    },
                    body: JSON.stringify({
                        history: this.messages.map(m => ({
                            role: m.type === 'user' ? 'user' : 'assistant',
                            content: m.content,
                        }))
                    }),
                });

                const checkData = await checkRes.json();
                if (checkData.should_summarize) {
                    this.saveSummaryBackground();
                }
            } catch (e) {
                // Fail silently
                console.warn('Check summarize error:', e);
            }
        },

        /**
         * Fire-and-forget summarize call (background)
         */
        saveSummaryBackground() {
            const historyPayload = this.messages.map(m => ({
                role:    m.type === 'user' ? 'user' : 'assistant',
                content: m.content,
            }));

            fetch('/api/chat/summarize', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector(
                        'meta[name="csrf-token"]'
                    ).content,
                },
                body: JSON.stringify({ history: historyPayload }),
            }).then(() => {
                // Trim history sau khi summary xong
                // Giữ lại 4 messages gần nhất
                if (this.messages.length > 4) {
                    this.messages = this.messages.slice(-4);
                }
                this.messageTokenEstimate = 0;
            }).catch(() => {
                // Fail silently — không ảnh hưởng chat
                console.warn('Save summary error');
            });
        },

        /**
         * Handle submit booking form
         */
        async submitBooking() {
            if (!this.validateBookingForm()) return;

            try {
                const response = await fetch('/api/booking', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify(this.bookingForm),
                });

                const result = await response.json();

                if (result.success) {
                    // Add success message to chat
                    this.messages.push({
                        id: Date.now(),
                        type: 'bot',
                        content: `✅ Đặt vé thành công!\n\nMã đơn: ${result.booking_id}\nVui lòng kiểm tra email hoặc SMS để nhận vé.`,
                        timestamp: new Date()
                    });
                    this.showBookingModal = false;
                    this.$nextTick(() => this.scrollToBottom());
                } else {
                    alert('Lỗi: ' + (result.message || 'Không thể đặt vé'));
                }
            } catch (e) {
                console.error('Booking error:', e);
                alert('Lỗi kết nối, vui lòng thử lại');
            }
        },

        /**
         * Handle submit contact form
         */
        async submitContact() {
            if (!this.validateContactForm()) return;

            try {
                const response = await fetch('/api/contact', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify(this.contactForm),
                });

                const result = await response.json();

                if (result.success) {
                    // Add success message to chat
                    this.messages.push({
                        id: Date.now(),
                        type: 'bot',
                        content: `✅ Gửi liên hệ thành công!\n\nCảm ơn bạn, chúng tôi sẽ phản hồi sớm nhất.`,
                        timestamp: new Date()
                    });
                    this.showContactModal = false;
                    this.$nextTick(() => this.scrollToBottom());
                } else {
                    alert('Lỗi: ' + (result.message || 'Không thể gửi liên hệ'));
                }
            } catch (e) {
                console.error('Contact error:', e);
                alert('Lỗi kết nối, vui lòng thử lại');
            }
        },

        /**
         * Validate booking form
         */
        validateBookingForm() {
            const form = this.bookingForm;
            if (!form.movie?.trim()) {
                alert('Vui lòng chọn phim');
                return false;
            }
            if (!form.date) {
                alert('Vui lòng chọn ngày chiếu');
                return false;
            }
            if (!form.showtime) {
                alert('Vui lòng chọn suất chiếu');
                return false;
            }
            if (form.quantity < 1 || form.quantity > 10) {
                alert('Số lượng vé phải từ 1 đến 10');
                return false;
            }
            return true;
        },

        /**
         * Validate contact form
         */
        validateContactForm() {
            const form = this.contactForm;
            if (!form.name?.trim()) {
                alert('Vui lòng nhập tên');
                return false;
            }
            if (!form.email?.trim() || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.email)) {
                alert('Vui lòng nhập email hợp lệ');
                return false;
            }
            if (!form.phone?.trim() || !/^\d{10,}$/.test(form.phone.replace(/\s/g, ''))) {
                alert('Vui lòng nhập số điện thoại hợp lệ');
                return false;
            }
            if (!form.message?.trim()) {
                alert('Vui lòng nhập tin nhắn');
                return false;
            }
            return true;
        },

        /**
         * Reset booking form
         */
        resetBookingForm() {
            this.bookingForm = {
                movie: '',
                date: '',
                showtime: '',
                quantity: 1,
            };
        },

        /**
         * Reset contact form
         */
        resetContactForm() {
            this.contactForm = {
                name: '',
                email: '',
                phone: '',
                message: '',
            };
        },
        
        /**
         * Render danh sách phim
         */
        renderMovieItems(items) {
            return '\n\n' + items.slice(0, 5).map(m =>
                `<a href="${m.url}" class="block mt-2 px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 transition-colors text-xs">
                    🎬 <strong>${m.title}</strong> • ${m.genre ?? ''} • ⭐${m.score}
                    ${m.booking_url ? `<span class="ml-2 text-amber-400">→ Đặt vé</span>` : ''}
                </a>`
            ).join('');
        },

        /**
         * Render danh sách suất chiếu
         */
        renderShowtimeItems(items) {
            return '\n\n' + items.slice(0, 5).map(s =>
                `<a href="${s.url}" class="block mt-2 px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 transition-colors text-xs">
                    🕐 <strong>${s.time}</strong> • ${s.movie} • ${s.branch} • ${s.seats}
                </a>`
            ).join('');
        },

        /**
         * Render danh sách liên kết
         */
        renderLinkItems(items) {
            return '\n\n' + items.map(i =>
                `<div class="block mt-1 px-3 py-2 rounded-xl bg-white/10 text-xs">
                    📍 <strong>${i.label}</strong><br>
                    <span class="text-white/50">${i.subtext}</span>
                </div>`
            ).join('');
        },
        
        /**
         * Làm mới cuộc trò chuyện
         */
        async refreshChat() {
            // Summarize trước khi clear nếu có đủ messages
            if (this.messages.length >= 4) {
                await fetch('/api/chat/summarize', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content,
                    },
                    body: JSON.stringify({
                        history: this.messages.map(m => ({
                            role:    m.type === 'user' ? 'user' : 'assistant',
                            content: m.content,
                        }))
                    }),
                }).catch(() => {});
            }

            // Reset state
            this.messages              = [];
            this.messageInput          = '';
            this.isLoading             = false;
            this.messageTokenEstimate  = 0;
            this.resetBookingForm();
            this.resetContactForm();
        },
        
        /**
         * Scroll tới tin nhắn mới nhất
         */
        scrollToBottom() {
            const container = this.$refs.messagesContLyraner;
            if (container) {
                this.$nextTick(() => {
                    container.scrollTop = container.scrollHeight;
                });
            }
        },
        
        /**
         * Xử lý sự kiện scroll
         */
        handleScroll() {
            // Logic load tin nhắn cũ khi scroll lên sẽ thêm ở đây
        },
        
        /**
         * Format thời gian hiển thị
         */
        formatTime(timestamp) {
            const now = new Date();
            const msgTime = new Date(timestamp);
            const diffMs = now - msgTime;
            const diffMins = Math.floor(diffMs / 60000);
            
            if (diffMins < 1) return 'Vừa xong';
            if (diffMins < 60) return `${diffMins}p trước`;
            
            const diffHours = Math.floor(diffMins / 60);
            if (diffHours < 24) return `${diffHours}g trước`;
            
            const diffDays = Math.floor(diffHours / 24);
            return `${diffDays}d trước`;
        }
    }
}
</script>

<style>
/* Smooth animations */
@keyframes slideInFromBottom {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideInFromLeft {
    from {
        opacity: 0;
        transform: translateX(-10px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Scrollbar styling */
.overflow-y-auto::-webkit-scrollbar {
    width: 6px;
}

.overflow-y-auto::-webkit-scrollbar-track {
    background: transparent;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 3px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

/* ═══════════════════════════════════════════════════════════
   HƯỚNG DẪN: Thêm CSS này vào thẻ <style> trong
   resources/views/partials/chatbox.blade.php
   ═══════════════════════════════════════════════════════════ */

/* ── Base card ── */
.chat-action-card {
    font-size: 13px;
    line-height: 1.6;
}

.chat-card-intro {
    font-weight: 600;
    color: #f0f0f2;
    margin-bottom: 10px;
}

.chat-card-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: rgba(240,240,242,0.45);
    margin-bottom: 8px;
}

.chat-card-note {
    color: rgba(240,240,242,0.65);
    margin-bottom: 12px;
    font-size: 12px;
}

.chat-card-small {
    display: block;
    font-size: 11px;
    color: rgba(240,240,242,0.35);
    margin-top: 10px;
    line-height: 1.5;
}

/* ── Booking: danh sách phim ── */
.chat-movie-list {
    list-style: none;
    padding: 0;
    margin: 0 0 12px;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.chat-movie-list li {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 7px 10px;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 10px;
    font-size: 12px;
}

.chat-movie-title {
    flex: 1;
    color: rgba(240,240,242,0.85);
    font-weight: 500;
    /* Cắt tên phim dài */
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 160px;
}

.chat-btn-inline {
    flex-shrink: 0;
    font-size: 11px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 8px;
    background: rgba(232,184,75,0.15);
    border: 1px solid rgba(232,184,75,0.4);
    color: #e8b84b;
    text-decoration: none;
    transition: background 0.15s;
    white-space: nowrap;
}

.chat-btn-inline:hover {
    background: rgba(232,184,75,0.28);
}

/* ── Contact: danh sách mục hỗ trợ ── */
.chat-contact-list {
    list-style: none;
    padding: 0;
    margin: 0 0 14px;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.chat-contact-list li {
    font-size: 12px;
    color: rgba(240,240,242,0.65);
    padding: 4px 0;
    padding-left: 4px;
}

/* ── CTA button ── */
.chat-cta {
    margin-bottom: 10px;
}

.chat-btn-primary {
    display: inline-block;
    width: 100%;
    text-align: center;
    padding: 9px 16px;
    border-radius: 12px;
    background: #e8b84b;
    color: #080810;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
    transition: opacity 0.15s;
    box-sizing: border-box;
}

.chat-btn-primary:hover {
    opacity: 0.88;
    color: #080810;
}

/* ── Contact: hotline row ── */
.chat-hotline {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
    font-size: 12px;
    color: rgba(240,240,242,0.45);
    margin-bottom: 6px;
}

.chat-hotline a {
    color: #e8b84b;
    font-weight: 700;
    text-decoration: none;
}

.chat-hotline a:hover {
    opacity: 0.8;
}

.chat-hotline-hours {
    font-size: 11px;
    color: rgba(240,240,242,0.3);
}
</style>
