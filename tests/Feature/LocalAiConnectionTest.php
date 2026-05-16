/**
 * Test kết nối LocalAI từ Laravel
 * File: tests/Feature/LocalAiConnectionTest.php
 * Chạy: php artisan test tests/Feature/LocalAiConnectionTest.php
 */

<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Support\Facades\Http;
use App\Services\Chat\LocalAiLayer;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class LocalAiConnectionTest extends TestCase
{
    use WithoutMiddleware;

    /**
     * Test kết nối LocalAI endpoint
     */
    public function test_localai_endpoint_responds()
    {
        $baseUrl = config('services.localai.url', 'http://localhost:8000');
        
        $response = Http::timeout(10)->post("{$baseUrl}/chat", [
            'message'    => 'Test connection',
            'use_rag'    => true,
            'max_tokens' => 50,
        ]);

        $this->assertTrue($response->successful(), "LocalAI endpoint failed: {$response->status()}");
        $this->assertArrayHasKey('response', $response->json());
    }

    /**
     * Test LocalAiLayer service
     */
    public function test_localai_layer_service()
    {
        $service = new LocalAiLayer();
        
        $result = $service->handle('Xin chào');

        $this->assertArrayHasKey('content', $result);
        $this->assertArrayHasKey('type', $result);
        $this->assertNotEmpty($result['content']);
    }

    /**
     * Test ChatController integration
     */
    public function test_chat_api_endpoint()
    {
        $user = \App\Models\User::factory()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/chat', [
                'message' => 'Xin chào',
                'history' => [],
            ]);

        $response->assertStatus(200);
        $response->assertJsonStructure([
            'content',
            'type',
            'source',
            'success',
        ]);
    }
}
