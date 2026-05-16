<?php
// app/Services/Chat/ChatPipeline.php

namespace App\Services\Chat;

class ChatPipeline
{
    public function __construct(
        private readonly DbContextBuilder $contextBuilder,
        private readonly LocalAiLayer    $aiLayer,
    ) {}

    /**
     * Process chat message through pure AI pipeline
     * 
     * @param string $message  - Tin nhắn từ user
     * @param int    $userId   - ID user
     * @param array  $history  - Lịch sử chat
     */
    public function process(
        string $message,
        int $userId,
        array $history,
    ): array {
        // 1. Build DB context
        $context = $this->contextBuilder->build($message);

        // 2. Lấy memory từ session
        $summary = session('chat_memory.summary', '');
        $memory  = '';
        if (!empty($summary)) {
            $memory = "[LATEST_SUMMARY]\n{$summary}";
        }

        // 3. Call AI with context and memory
        $aiResult = $this->aiLayer->handle(
            message: $message,
            history: $history,
            context: $context,
            memory:  $memory,
        );

        // 4. Guard response from AI
        $aiResult = $this->guardResponse($aiResult);

        // 5. Return response
        return $this->buildResponse($aiResult);
    }

    private function buildResponse(array $data): array
    {
        return [
            'content'    => $data['content'],
            'type'       => $data['type'] ?? 'text',      // text | movies | showtimes | links | categories | booking_link
            'items'      => $data['items'] ?? [],          // tối đa 5 kết quả
            'categories' => $data['categories'] ?? [],     // category options (nếu loại = 'categories')
            'metadata'   => $data['metadata'] ?? [],       // metadata bổ sung
            'url'        => $data['url'] ?? null,          // booking URL (if type = booking_link)
            'action'     => $data['action'] ?? null,       // BOOKING | CONTACT | null
            'source'     => 'ai',
            'success'    => true,
        ];
    }

    /**
     * Guard response từ AI để đảm bảo quality
     * 
     * Checks:
     * - Content không rỗng
     * - Content đủ dài (>= 5 ký tự)
     * - Content không toàn tiếng Anh lộn xộn (warning log)
     */
    private function guardResponse(array $aiResult): array
    {
        $content = $aiResult['content'] ?? '';

        // Guard 1: Content rỗng
        if (empty(trim($content))) {
            return [
                'content' => 'Mình chưa hiểu câu hỏi của bạn lắm, '
                           . 'bạn có thể hỏi lại rõ hơn không?',
                'type'    => 'text',
                'action'  => null,
            ];
        }

        // Guard 2: Content quá ngắn bất thường (< 5 ký tự)
        if (mb_strlen($content) < 5) {
            return [
                'content' => 'Mình gặp sự cố nhỏ, bạn thử hỏi lại nhé!',
                'type'    => 'text',
                'action'  => null,
            ];
        }

        // Guard 3: Content chứa tiếng Anh lộn xộn (heuristic nhẹ)
        // Nếu response toàn tiếng Anh mà không phải tên phim/người
        // thì giữ nguyên (không block), chỉ log warning
        $vietnameseRatio = $this->estimateVietnameseRatio($content);
        if ($vietnameseRatio < 0.2 && mb_strlen($content) > 50) {
            \Log::warning('Lyra responded mostly in English', [
                'content_preview' => mb_substr($content, 0, 100),
            ]);
            // Không block, chỉ log để monitor
        }

        return $aiResult;
    }

    /**
     * Estimate tỷ lệ ký tự tiếng Việt trong text
     * Dùng để phát hiện response bất thường (toàn tiếng Anh)
     */
    private function estimateVietnameseRatio(string $text): float
    {
        // Đếm ký tự có dấu tiếng Việt
        $vietnamese = preg_match_all(
            '/[àáạảãâầấậẩẫăằắặẳẵèéẹẻẽêềếệểễìíịỉĩòóọỏõôồốộổỗơờớợởỡùúụủũưừứựửữỳýỵỷỹđ]/ui',
            $text,
            $matches
        );
        $total = mb_strlen($text);
        return $total > 0 ? ($vietnamese / $total) : 0;
    }

    /**
     * Check if should trigger summarization based on token budget and entropy
     */
    public function shouldSummarize(array $history): bool
    {
        // Điều kiện 1: token budget
        $text = collect($history)
            ->pluck('content')
            ->join(' ');
        $estimatedTokens = (int)(mb_strlen($text) / 3);
        if ($estimatedTokens > 400) return true;

        // Điều kiện 2: entity count (entropy)
        $movieMentions  = preg_match_all('/phim\s+[\w\s]+/ui', $text);
        $branchMentions = preg_match_all(
            '/rạp|chi nhánh|quận|thành phố/ui', 
            $text
        );
        $seatMentions   = preg_match_all(
            '/ghế|vip|premium|standard|sweetbox|loại ghế/ui', 
            $text
        );

        $entityCount = $movieMentions + $branchMentions + $seatMentions;
        if ($entityCount > 8) return true;

        return false;
    }

    /**
     * Summarize conversation history into compact facts and intent
     * 
     * Merges old summary with new messages into a single summary.
     * Format must be:
     * [FACTS]
     * movie: {movie name or 'none'}
     * seat: {seat type or 'none'}
     * branch: {branch or 'none'}
     * voucher: {voucher code or 'none'}
     * [INTENT]
     * {1 sentence describing current user state, max 20 words}
     */
    public function summarize(
        array  $history,
        string $oldSummary = '',
    ): string {
        if (count($history) < 2) return $oldSummary;

        // Lấy tối đa 10 messages gần nhất để tóm tắt
        $recent = array_slice($history, -10);
        $historyText = collect($recent)
            ->map(fn($m) => "{$m['role']}: " . mb_substr($m['content'], 0, 200))
            ->join("\n");

        // Build prompt merge
        $mergePrompt = '';
        if (!empty($oldSummary)) {
            $mergePrompt .= "[SUMMARY CŨ]\n{$oldSummary}\n\n";
        }
        $mergePrompt .= "[MESSAGES MỚI]\n{$historyText}\n\n";
        $mergePrompt .= "[NHIỆM VỤ]\n"
            . "Merge summary cũ với messages mới thành 1 summary duy nhất.\n"
            . "Format bắt buộc:\n"
            . "[FACTS]\n"
            . "movie: {tên phim quan tâm hoặc 'none'}\n"
            . "seat: {loại ghế hoặc 'none'}\n"
            . "branch: {chi nhánh hoặc 'none'}\n"
            . "voucher: {mã voucher hoặc 'none'}\n"
            . "[INTENT]\n"
            . "{1 câu mô tả trạng thái hiện tại của user, tối đa 20 từ}\n"
            . "Chỉ trả format trên, không giải thích thêm.";

        $result = $this->aiLayer->handle(
            message: $mergePrompt,
            history: [],
            context: '',
        );

        $summary = trim($result['content'] ?? '');

        // Validate format — nếu AI không trả đúng format thì dùng fallback
        if (!str_contains($summary, '[FACTS]') 
            || !str_contains($summary, '[INTENT]')) {
            // Fallback: giữ summary cũ, không ghi đè
            return $oldSummary;
        }

        // Kiểm tra độ dài — tối đa 60 token
        $estimatedTokens = (int)(mb_strlen($summary) / 3);
        if ($estimatedTokens > 60) {
            // Cắt phần INTENT nếu quá dài
            preg_match('/\[FACTS\].*?\[INTENT\]/su', $summary, $facts);
            if (!empty($facts[0])) {
                $summary = $facts[0] . "\n{1 câu ngắn}";
            }
        }

        return $summary;
    }
}