<?php
// app/Services/Chat/LocalAiLayer.php

namespace App\Services\Chat;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LocalAiLayer
{
    private string $baseUrl;

    public function __construct(
        private readonly DbContextBuilder $contextBuilder
    ) {
        $this->baseUrl = config('services.localai.url', 'http://localhost:8001');
    }

    /**
     * Send message to LocalAI with DB context and memory.
     *
     * @param string $message   Tin nhắn user
     * @param array  $history   Lịch sử chat [['role'=>'user','content'=>'...']]
     * @param string $context   DB context (plain text)
     * @param string $memory    Memory summary (optional)
     */
    public function handle(
        string $message,
        array  $history = [],
        string $context = '',
        string $memory  = '',
    ): array {
        try {
            Log::debug('LocalAI processing', [
                'message'        => $message,
                'context_length' => mb_strlen($context),
                'memory_length'  => mb_strlen($memory),
            ]);

            // Build messages array with new format
            $messages = $this->buildMessages($message, $history, $context, $memory);

            Log::debug('LocalAI messages prepared', [
                'num_messages' => count($messages),
            ]);

            // Send request to AI server
            $response = Http::timeout(180)
                ->post("{$this->baseUrl}/chat", [
                    'messages'    => $messages,
                    'max_length'  => 300,
                    'temperature' => 0.6,
                    'top_p'       => 0.85,
                ]);

            if ($response->failed()) {
                Log::error('LocalAI request failed', [
                    'status' => $response->status(),
                    'body'   => $response->body(),
                ]);
                throw new \Exception('LocalAI trả về lỗi: ' . $response->status());
            }

            $responseText = $response->json('response') ?? '';
            $action       = $response->json('action');

            Log::debug('LocalAI response', [
                'response'        => $responseText,
                'action'          => $action,
                'generation_time' => $response->json('generation_time'),
            ]);

            // Parse response for booking links and action tokens
            $result = $this->parseResponse($responseText);

            return [
                'content' => $result['content'] ?: $this->fallback(),
                'type'    => $result['type'],
                'url'     => $result['url'] ?? null,
                'action'  => $result['action'] ?? $action,
            ];

        } catch (\Exception $e) {
            $isTimeout = str_contains($e->getMessage(), 'timeout')
                      || str_contains($e->getMessage(), 'timed out');

            Log::warning('LocalAI error', [
                'error'      => $e->getMessage(),
                'is_timeout' => $isTimeout,
                'message'    => $message,
            ]);

            return [
                'content' => $this->fallback($isTimeout),
                'type'    => 'text',
                'action'  => null,
            ];
        }
    }

    // ── Helpers ──────────────────────────────────────────────────────────

    /**
     * Build messages array with new format.
     * 
     * Format:
     * 1. System message with empty content (system prompt in main.py)
     * 2. History messages (filtered, no system messages)
     * 3. Current user message with DB context + memory + recent history + user content
     */
    private function buildMessages(string $message, array $history, string $context, string $memory): array
    {
        $messages = [];

        // 1. System message with empty content
        $messages[] = [
            'role'    => 'system',
            'content' => '',
        ];

        // 2. Add history (limit to 6 recent exchanges to avoid token waste)
        $recentHistory = array_slice($history, -6);
        foreach ($recentHistory as $msg) {
            if (isset($msg['role'], $msg['content'])) {
                // Skip system messages from history
                if ($msg['role'] !== 'system') {
                    $messages[] = [
                        'role'    => $msg['role'],
                        'content' => $msg['content'],
                    ];
                }
            }
        }

        // 3. Build user message with new format: [DB_CONTEXT] + [PERSISTENT_FACTS] + [LATEST_SUMMARY] + [RECENT_MESSAGES] + [USER]
        $userContent = '';

        if (!empty($context)) {
            $userContent .= "[DB_CONTEXT]\n{$context}\n\n";
        }

        // Inject persistent facts and summary from memory
        if (!empty($memory)) {
            $userContent .= $memory . "\n\n";
            // memory đã có format [PERSISTENT_FACTS]...[LATEST_SUMMARY]...
        }

        // Recent messages (4 messages gần nhất, formatted as "role: content")
        $recentFormatted = array_slice($history, -4);
        if (!empty($recentFormatted)) {
            $recentText = collect($recentFormatted)
                ->map(fn($m) => "{$m['role']}: " 
                      . mb_substr($m['content'], 0, 200))
                ->join("\n");
            $userContent .= "[RECENT_MESSAGES]\n{$recentText}\n\n";
        }

        $userContent .= "[USER]\n{$message}";

        $messages[] = [
            'role'    => 'user',
            'content' => $userContent,
        ];

        return $messages;
    }

    private function fallback(bool $isTimeout = false): string
    {
        if ($isTimeout) {
            return "Lyra đang bận xử lý, bạn thử lại sau vài giây nhé! 😅";
        }
        return "Xin lỗi, mình đang gặp sự cố kết nối 😅\nBạn có thể gọi hotline **1800 6789** để được hỗ trợ trực tiếp nhé!";
    }

    /**
     * Parse raw response from AI, handling 3 cases:
     * 1. Action token (legacy): "ACTION:BOOKING" or "ACTION:CONTACT"
     * 2. Normal text with booking link: "/phim/{slug}/dat-ve"
     * 3. Normal text without link
     */
    private function parseResponse(string $raw): array
    {
        $raw = trim($raw);

        // Case 1: Action token thuần (legacy)
        if (str_starts_with($raw, 'ACTION:BOOKING')) {
            $url = $this->extractUrl($raw);
            return [
                'content' => $url
                    ? "Bạn có thể đặt vé tại đây: {$url}"
                    : "Bạn có thể đặt vé tại trang phim nhé!",
                'type'    => 'booking_link',
                'url'     => $url,
                'action'  => 'BOOKING',
            ];
        }

        if (str_starts_with($raw, 'ACTION:CONTACT')) {
            return [
                'content' => 'Bạn vui lòng liên hệ hotline 1800 6789 '
                           . '(8:00–22:00) để được hỗ trợ trực tiếp nhé!',
                'type'    => 'text',
                'action'  => 'CONTACT',
            ];
        }

        // Case 2: Normal text, có thể chứa booking link
        $url = $this->extractUrl($raw);
        return [
            'content' => $raw,
            'type'    => $url ? 'booking_link' : 'text',
            'url'     => $url,
            'action'  => null,
        ];
    }

    /**
     * Extract booking URL from text.
     * Pattern: /phim/{slug}/dat-ve
     */
    private function extractUrl(string $text): ?string
    {
        // Match pattern: /phim/{slug}/dat-ve
        if (preg_match('#(/phim/[\w-]+/dat-ve)#', $text, $matches)) {
            return $matches[1];
        }
        return null;
    }
}