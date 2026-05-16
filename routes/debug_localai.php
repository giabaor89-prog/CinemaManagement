<?php
// routes/web.php or api.php - add this route to test

Route::get('/debug/localai', function () {
    \Illuminate\Support\Facades\Log::info('=== LocalAI Debug Test ===');
    
    try {
        $baseUrl = config('services.localai.url', 'http://localhost:8001');
        
        $messages = [
            ['role' => 'system', 'content' => 'Bạn là Lyra, trợ lý AI rạp chiếu phim.'],
            ['role' => 'user', 'content' => 'xiin chào']
        ];
        
        $payload = [
            'messages'    => $messages,
            'context'     => '',
            'max_length'  => 100,
            'temperature' => 0.5,
            'top_p'       => 0.9,
        ];
        
        \Illuminate\Support\Facades\Log::info('Sending request to: ' . $baseUrl . '/chat');
        \Illuminate\Support\Facades\Log::info('Payload: ' . json_encode($payload));
        
        $startTime = microtime(true);
        
        // Method 1: Using Laravel Http (with extended timeout)
        $response = \Illuminate\Support\Facades\Http::timeout(180)
            ->post($baseUrl . '/chat', $payload);
        
        $elapsedTime = microtime(true) - $startTime;
        
        \Illuminate\Support\Facades\Log::info('Response received after ' . round($elapsedTime, 2) . 's');
        \Illuminate\Support\Facades\Log::info('Status: ' . $response->status());
        \Illuminate\Support\Facades\Log::info('Response: ' . $response->body());
        
        return response()->json([
            'success'        => $response->successful(),
            'status'         => $response->status(),
            'elapsed_time'   => round($elapsedTime, 2),
            'response_body'  => $response->json(),
        ]);
        
    } catch (\Exception $e) {
        \Illuminate\Support\Facades\Log::error('Error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'error'   => $e->getMessage(),
            'trace'   => $e->getTraceAsString(),
        ], 500);
    }
});
