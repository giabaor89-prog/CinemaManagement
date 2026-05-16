<?php
// app/Http/Controllers/ChatController.php

namespace App\Http\Controllers;

use App\Services\Chat\ChatPipeline;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ChatController extends Controller
{
    public function __construct(
        private readonly ChatPipeline $pipeline
    ) {}

    /**
     * Handle chat message
     */
    public function handle(Request $request): JsonResponse
    {
        $request->validate([
            'message' => 'required|string|max:500',
            'history' => 'nullable|array|max:20',
        ]);

        $result = $this->pipeline->process(
            message: trim($request->message),
            userId:  auth()->id() ?? 0,
            history: $request->input('history', []),
        );

        return response()->json($result);
    }

    /**
     * Summarize chat history and save to session
     */
    public function summarize(Request $request): JsonResponse
    {
        $request->validate([
            'history' => 'required|array|max:100',
        ]);

        $history = $request->input('history', []);

        // Lấy summary cũ từ session (nếu có)
        $oldSummary = session('chat_memory.summary', '');

        // Gọi pipeline để merge summary cũ + history mới
        $newSummary = $this->pipeline->summarize(
            history:    $history,
            oldSummary: $oldSummary,
        );

        // Lưu vào session — ghi đè, không giữ bản cũ
        session([
            'chat_memory.summary' => $newSummary,
            'chat_memory.updated_at' => now()->toISOString(),
        ]);

        return response()->json(['success' => true]);
    }

    /**
     * Check if should trigger summarization based on token budget and entropy
     */
    public function shouldSummarize(Request $request): JsonResponse
    {
        $request->validate([
            'history' => 'required|array|max:100',
        ]);

        $history = $request->input('history', []);
        $should  = $this->pipeline->shouldSummarize($history);

        return response()->json(['should_summarize' => $should]);
    }
}