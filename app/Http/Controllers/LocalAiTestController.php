<?php
/**
 * Test route để kiểm tra kết nối LocalAI trực tiếp từ web
 * URL: http://0.0.0.0:8000/api/test-localai
 */

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class LocalAiTestController extends Controller
{
    public function test(): JsonResponse
    {
        $baseUrl = config('services.localai.url', 'http://localhost:8001');
        
        $results = [
            'baseUrl' => $baseUrl,
            'endpoint' => $baseUrl . '/chat',
            'tests' => [],
        ];

        // ========== TEST 1: Health Check ==========
        try {
            $response = Http::timeout(5)
                ->get($baseUrl . '/health');

            $results['tests']['health'] = [
                'status'   => $response->status(),
                'success'  => $response->successful(),
                'message'  => $response->successful() ? '✅ Server is healthy' : '⚠️ Server returned ' . $response->status(),
            ];
        } catch (\Exception $e) {
            $results['tests']['health'] = [
                'success' => false,
                'error'   => $e->getMessage(),
            ];
        }

        // ========== TEST 2: Chat with Correct Format ==========
        try {
            Log::info('LocalAI Test: Sending chat request');
            
            $payload = [
                'messages' => [
                    ['role' => 'system', 'content' => 'Bạn là Lyra, trợ lý AI rạp chiếu phim Lycoria.'],
                    ['role' => 'user', 'content' => 'xiin chào']
                ],
                'context'     => '',
                'max_length'  => 100,  // Reduced for testing
                'temperature' => 0.5,
                'top_p'       => 0.9,
            ];
            
            $startTime = microtime(true);
            
            $response = Http::timeout(180)  // 3 minutes for AI inference
                ->post($baseUrl . '/chat', $payload);
            
            $elapsedTime = microtime(true) - $startTime;
            
            Log::info('LocalAI Test: Received response', [
                'status'  => $response->status(),
                'elapsed' => $elapsedTime,
                'body'    => $response->body(),
            ]);

            $results['tests']['chat'] = [
                'status'          => $response->status(),
                'success'         => $response->successful(),
                'elapsed_time'    => round($elapsedTime, 2) . 's',
                'response'        => $response->successful() 
                    ? $response->json() 
                    : ['error' => $response->body()],
            ];
        } catch (\Exception $e) {
            Log::error('LocalAI Test Error', [
                'error'     => $e->getMessage(),
                'exception' => get_class($e),
            ]);
            
            $results['tests']['chat'] = [
                'success' => false,
                'error'   => $e->getMessage(),
                'type'    => get_class($e),
            ];
        }

        // ========== SUMMARY ==========
        $allSuccess = collect($results['tests'])->every(fn($t) => $t['success'] ?? false);
        $results['summary'] = $allSuccess 
            ? '✅ All tests passed!' 
            : '⚠️ Some tests failed - check details above';

        return response()->json($results);
    }
}

