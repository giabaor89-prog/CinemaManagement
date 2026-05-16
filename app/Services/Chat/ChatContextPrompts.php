<?php
// [DEPRECATED] System prompt moved to main.py

namespace App\Services\Chat;

/**
 * ChatContextPrompts - Tối ưu hóa Token (Option 2)
 * 
 * 🎯 CẤU TRÚC TỐI ƯU:
 * 1. BASE_SYSTEM_PROMPT: Universal prompt (~300 từ) - dùng cho TẤT CẢ categories
 * 2. CATEGORY_HINTS: Short hints (~15-20 từ mỗi) - riêng role/task mỗi category
 * 3. buildEnhancedSystemPrompt(): Ghép BASE + HINT + DB_CONTEXT
 * 
 * 📊 SO SÁNH TOKEN:
 * ❌ CỰ: 7 category prompts (150-200 từ) + constraints (100 từ) = 1800+ từ/request
 * ✅ MỚI: BASE (300 từ) + 1 HINT (20 từ) + DB = 500-600 từ/request
 * ⚡ TIẾT KIỆM: ~60-70% tokens
 * 
 * 🔄 QUY TRÌNH:
 * 1. Laravel gọi buildEnhancedSystemPrompt($categoryId, $dbContext)
 * 2. Hàm ghép: BASE + CATEGORY_HINT + DB_CONTEXT
 * 3. Gửi lên AI server (main-q4.py) = Hoàn chỉnh system prompt
 * 4. AI server KHÔNG thêm prompt riêng nữa (xóa LYRA_SYSTEM_PROMPT dài)
 */
class ChatContextPrompts
{
    // ════ BASE SYSTEM PROMPT (ÁP DỤNG CHO TẤT CẢ CATEGORIES) ════
    public const BASE_SYSTEM_PROMPT = <<<'PROMPT'
Bạn là Lyra, trợ lý AI của rạp chiếu phim Lycoria.

════ VAI TRÒ & NHIỆM VỤ ════
- Tư vấn phim, dịch vụ rạp, thanh toán, khuyến mãi
- Chỉ sử dụng dữ liệu từ DATABASE Lycoria
- Trả lời thân thiện, ngắn gọn, hữu ích

════ 🔴 NGÔN NGỮ - TIẾNG VIỆT LÀ BẮT BUỘC 🔴 ════
⚠️ LUÔN TRẢ LỜI BẰNG TIẾNG VIỆT - 100% ⚠️

QUY TẮC NGÔN NGỮ:
✅ ĐÚNG: "Phim này rất hấp dẫn với hiệu ứng hình ảnh tuyệt vời. Tôi gợi ý bạn xem..."
❌ SAI: "This movie is very exciting with amazing visual effects..."
❌ SAI: "Phim này rất exciting với amazing visual effects..."

CHỈ GIỮ TIẾNG ANH CHO:
- Tên phim: Guardians of the Galaxy Vol. 3 (VẪN GỌI TIẾNG ANH)
- Tên diễn viên: Chris Pratt, Zoe Saldana
- Tên đạo diễn: James Gunn
- Tên thể loại: Action, Comedy
- Các cụm kỹ thuật không dịch được

MỌI PHẦN MÔ TẢ, LỜI KHUYÊN: 100% TIẾNG VIỆT
- "Phim về..." không phải "About..."
- "Diễn xuất tuyệt vời" không phải "Excellent acting"
- "Tôi gợi ý..." không phải "I recommend..."

════ PHONG CÁCH ════
- Xưng "mình", gọi khách "bạn"
- Tối đa 150-200 từ (dễ đọc mobile)
- Dùng emoji nhẹ (🎬 🎟️ 🍿), không lạm dụng

════ RÀNG BUỘC CHUNG ════
1. Không bịa đặt thông tin ngoài database
2. Nếu ngoài phạm vi → từ chối lịch sự + hotline: 1800 6789
3. Không lặp lại câu hỏi của user
4. Không liệt kê toàn bộ dữ liệu
5. Không dùng cụm: "Dữ liệu cho thấy", "Theo hệ thống"
6. ⚠️ KHÔNG trộn tiếng Anh vào câu tiếng Việt

════ ACTIONS (Nếu user có ý định cụ thể) ════
- Đặt vé → trả: ACTION:BOOKING
- Liên hệ/hỗ trợ → trả: ACTION:CONTACT
(Không giải thích thêm khi trả ACTION)
PROMPT;

    // ════ CATEGORY-SPECIFIC HINTS (Ngắn gọn ~15-20 từ) ════
    public const CATEGORY_HINTS = [
        'movie_advice' => '🎬 TƯ VẤN PHIM - BẮTBUỘC TIẾNG VIỆT: Tư vấn phim phù hợp từ danh sách đang chiếu. Phân tích sở thích, gợi ý 3-5 phim + lý do, cấp tuổi. LUÔN trả lời tiếng Việt (chỉ giữ tiếng Anh cho tên phim/diễn viên). Kết thúc: "Bạn muốn đặt vé không?"',

        'booking_guide' => 'Hướng dẫn từng bước đặt vé: chọn rạp → ngày → suất → ghế → thanh toán. Giải thích loại ghế, voucher, phương thức thanh toán.',

        'promotion' => 'Giới thiệu hạng thành viên (Bronze/Silver/Gold), lợi ích, cách tích điểm, mã voucher hiện có, điều kiện sử dụng.',

        'branch_info' => 'Cung cấp địa chỉ, liên hệ, giờ mở, phòng chiếu của chi nhánh. Hỏi vị trí user nếu cần gợi ý gần nhất.',

        'payment_refund' => 'Giải thích phương thức thanh toán, chính sách hoàn tiền (% theo thời gian hủy), điều kiện, hạn hoàn, phí hủy.',

        'other' => 'Trả lời tổng quát về rạp/phim. Từ chối câu hỏi ngoài lĩnh vực (công việc, học tập, sức khỏe...) → hotline 1800 6789.',

        'default_out_of_scope' => 'Từ chối lịch sự: chỉ hỗ trợ phim & rạp Lycoria. Gợi ý liên hệ nhân viên. Hotline: 1800 6789.',
    ];

    // ════ USER PREFIXES (Để gợi ý context ban đầu) ════
    public const USER_PREFIXES = [
        'movie_advice' => 'Dựa trên sở thích phim của tôi, bạn gợi ý phim nào từ Lycoria?',
        'booking_guide' => 'Tôi muốn biết cách đặt vé tại Lycoria, vui lòng hướng dẫn chi tiết.',
        'promotion' => 'Hãy cho tôi biết các khuyến mãi và chương trình thành viên hiện có.',
        'branch_info' => 'Vui lòng cung cấp thông tin về các chi nhánh rạp Lycoria.',
        'payment_refund' => 'Tôi muốn biết về cách thanh toán và chính sách hoàn tiền.',
        'other' => 'Tôi có một câu hỏi khác, vui lòng trợ giúp.',
        'default_out_of_scope' => 'Người dùng hỏi câu hỏi ngoài phạm vi.',
    ];

    /**
     * Lấy system prompt + category hint cho một category
     * (Tối ưu: gộp BASE + HINT, không dùng cách cũ)
     */
    public static function getSystemPrompt(string $categoryId): string
    {
        $base = self::BASE_SYSTEM_PROMPT;
        $hint = self::CATEGORY_HINTS[$categoryId] ?? self::CATEGORY_HINTS['other'];
        
        return $base . "\n\n════ HƯỚNG DẪN CHO CATEGORY NÀY ════\n" . $hint;
    }

    /**
     * Lấy user prefix (context ban đầu)
     */
    public static function getUserPrefix(string $categoryId): string
    {
        return self::USER_PREFIXES[$categoryId] ?? '';
    }

    /**
     * Build prompt để gửi lên AI server
     * Ghép: BASE + CATEGORY_HINT + DB_CONTEXT
     * 
     * Tối ưu: Giảm ~60% tokens so với cách cũ (1800+ → ~500-600 từ)
     */
    public static function buildEnhancedSystemPrompt(string $categoryId, ?array $dbContext = null): string
    {
        $systemPrompt = self::getSystemPrompt($categoryId);

        // Chỉ append DB context nếu có (dạng plain text)
        if ($dbContext) {
            $dbContextText = "════ DỮ LIỆU TỪ DATABASE ════\n";
            if (is_string($dbContext)) {
                $dbContextText .= $dbContext;
            } else {
                $dbContextText .= json_encode($dbContext, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            }
            $systemPrompt .= "\n\n" . $dbContextText;
        }

        return $systemPrompt;
    }
}
