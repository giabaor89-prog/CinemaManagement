<?php
// [DEPRECATED] Replaced by AI-only pipeline

namespace App\Services\Chat;

class HumanAgentLayer
{
    private array $humanKeywords = [
        'nhân viên', 'người thật', 'gặp người', 'nói chuyện với người',
        'tư vấn viên', 'hỗ trợ trực tiếp', 'agent', 'staff',
        'chuyển cho người', 'gặp nhân viên',
    ];

    public function isHumanRequest(string $message): bool
    {
        $normalized = mb_strtolower($message);
        foreach ($this->humanKeywords as $keyword) {
            if (str_contains($normalized, $keyword)) {
                return true;
            }
        }
        return false;
    }

    public function handle(): array
    {
        return [
            'content' => "Tính năng chat với nhân viên đang được phát triển 🔧\n\nHiện tại bạn có thể liên hệ qua:\n📞 Hotline: **1800 6789** (8:00–22:00)\n✉️ Email: **lycoris@gmail.com**\n💬 Fanpage: **facebook.com/lycoria**\n\nChúng tôi sẽ phản hồi trong thời gian sớm nhất!",
            'type'    => 'text',
        ];
    }
}