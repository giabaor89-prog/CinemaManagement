<?php
// [DEPRECATED] Category system removed

namespace App\Services\Chat;

class ChatCategoryManager
{
    /**
     * Danh sách các category tư vấn
     * Cấu trúc giống Shopee - người dùng click chọn vấn đề cần hỗ trợ
     */
    public const CATEGORIES = [
        'movie_advice' => [
            'label'       => '🎬 Tư vấn chọn phim',
            'description' => 'Bạn đang tìm phim phù hợp?',
            'icon'        => '🎬',
        ],
        'booking_guide' => [
            'label'       => '🎫 Hướng dẫn đặt vé',
            'description' => 'Cách đặt vé & thanh toán',
            'icon'        => '🎫',
        ],
        'promotion' => [
            'label'       => '🎁 Khuyến mãi & Thành viên',
            'description' => 'Ưu đãi & chương trình VIP',
            'icon'        => '🎁',
        ],
        'branch_info' => [
            'label'       => '📍 Thông tin rạp & Địa chỉ',
            'description' => 'Vị trí các chi nhánh',
            'icon'        => '📍',
        ],
        'payment_refund' => [
            'label'       => '💳 Thanh toán & Hoàn hủy vé',
            'description' => 'Cách thanh toán & refund',
            'icon'        => '💳',
        ],
        'other' => [
            'label'       => '❓ Câu hỏi khác',
            'description' => 'Vấn đề khác không liệt kê',
            'icon'        => '❓',
        ],
    ];

    /**
     * Lấy danh sách category cho UI
     */
    public static function getCategoryList(): array
    {
        return array_map(function ($key, $data) {
            return [
                'id'          => $key,
                'label'       => $data['label'],
                'description' => $data['description'],
                'icon'        => $data['icon'],
            ];
        }, array_keys(self::CATEGORIES), array_values(self::CATEGORIES));
    }

    /**
     * Validate category ID
     */
    public static function isValidCategory(string $categoryId): bool
    {
        return isset(self::CATEGORIES[$categoryId]);
    }

    /**
     * Lấy category info
     */
    public static function getCategoryInfo(string $categoryId): ?array
    {
        return self::CATEGORIES[$categoryId] ?? null;
    }

    /**
     * Map keywords tự động sang category (fallback)
     * Nếu user không chọn mà gõ trực tiếp
     */
    public static function detectCategoryFromMessage(string $message): ?string
    {
        $text = mb_strtolower($message);

        $categoryKeywords = [
            'movie_advice' => ['phim nào', 'hay phim', 'bộ phim', 'thích phim', 'phim tốt', 'recommend', 'gợi ý phim', 'phim phù hợp'],
            'booking_guide' => ['đặt vé', 'mua vé', 'booking', 'thanh toán', 'quy trình', 'cách đặt'],
            'promotion' => ['voucher', 'mã giảm', 'ưu đãi', 'khuyến mãi', 'thành viên', 'điểm', 'tích điểm'],
            'branch_info' => ['chi nhánh', 'rạp', 'địa chỉ', 'ở đâu', 'vị trí'],
            'payment_refund' => ['hoàn tiền', 'refund', 'hủy vé', 'trả vé', 'thanh toán'],
        ];

        foreach ($categoryKeywords as $category => $keywords) {
            foreach ($keywords as $keyword) {
                if (str_contains($text, $keyword)) {
                    return $category;
                }
            }
        }

        return 'other'; // default
    }

    /**
     * Greeting với category selection
     */
    public static function getGreetingWithCategories(): array
    {
        $hour = date('H');
        $timeGreet = match(true) {
            $hour < 12 => 'Chào buổi sáng',
            $hour < 18 => 'Chào buổi chiều',
            default    => 'Chào buổi tối',
        };

        $categories = self::getCategoryList();

        return [
            'content' => "$timeGreet! 👋 Tôi là **Lyra**, trợ lý AI của rạp chiếu phim **Lycoria** 🎬\n\n**Bạn cần hỗ trợ gì?** Hãy chọn một trong các vấn đề dưới đây:",
            'type' => 'categories',
            'categories' => $categories,
            'metadata' => [
                'show_selection' => true,
                'allow_custom_input' => true,
            ],
        ];
    }
}
