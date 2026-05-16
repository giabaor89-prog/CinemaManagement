<?php
// tests/Feature/ChatCategorySystemTest.php

namespace Tests\Feature;

use App\Services\Chat\ChatCategoryManager;
use App\Services\Chat\ChatContextPrompts;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatCategorySystemTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test: Category list không trống
     */
    public function test_category_list_is_not_empty(): void
    {
        $categories = ChatCategoryManager::getCategoryList();
        
        $this->assertCount(6, $categories);
        $this->assertArrayHasKey('id', $categories[0]);
        $this->assertArrayHasKey('label', $categories[0]);
        $this->assertArrayHasKey('description', $categories[0]);
        $this->assertArrayHasKey('icon', $categories[0]);
    }

    /**
     * Test: Greeting có categories
     */
    public function test_greeting_with_categories(): void
    {
        $greeting = ChatCategoryManager::getGreetingWithCategories();
        
        $this->assertEqual($greeting['type'], 'categories');
        $this->assertNotEmpty($greeting['content']);
        $this->assertCount(6, $greeting['categories']);
        $this->assertTrue($greeting['metadata']['show_selection']);
    }

    /**
     * Test: Validate category IDs
     */
    public function test_validate_category_ids(): void
    {
        $validIds = ['movie_advice', 'booking_guide', 'promotion', 'branch_info', 'payment_refund', 'other'];
        
        foreach ($validIds as $id) {
            $this->assertTrue(ChatCategoryManager::isValidCategory($id));
            $this->assertNotNull(ChatCategoryManager::getCategoryInfo($id));
        }
    }

    /**
     * Test: Detect category từ message
     */
    public function test_detect_category_from_message(): void
    {
        $testCases = [
            'Phim nào hay?' => 'movie_advice',
            'Cách đặt vé' => 'booking_guide',
            'Voucher nào' => 'promotion',
            'Rạp ở đâu' => 'branch_info',
            'Hoàn tiền sao' => 'payment_refund',
            'Random question' => 'other', // fallback
        ];
        
        foreach ($testCases as $message => $expectedCategory) {
            $detected = ChatCategoryManager::detectCategoryFromMessage($message);
            $this->assertEqual($detected, $expectedCategory, "Failed for: $message");
        }
    }

    /**
     * Test: System prompts cho mỗi category
     */
    public function test_system_prompts_exist(): void
    {
        $categories = ['movie_advice', 'booking_guide', 'promotion', 'branch_info', 'payment_refund', 'other'];
        
        foreach ($categories as $cat) {
            $prompt = ChatContextPrompts::getSystemPrompt($cat);
            $this->assertNotEmpty($prompt);
            $this->assertStringContainsString('Lyra', $prompt);
        }
    }

    /**
     * Test: Enhanced system prompt
     */
    public function test_enhanced_system_prompt_with_context(): void
    {
        $prompt = ChatContextPrompts::buildEnhancedSystemPrompt('movie_advice', [
            'movies' => ['Phim A', 'Phim B'],
        ]);
        
        $this->assertStringContainsString('movie_advice', $prompt);
        $this->assertStringContainsString('Lyra', $prompt);
        $this->assertStringContainsString('CONSTRAINTS CHUNG', $prompt);
        $this->assertStringContainsString('150-200 từ', $prompt);
    }

    /**
     * Test: API /chat/greeting endpoint
     */
    public function test_chat_greeting_endpoint(): void
    {
        $this->actingAs($this->createUser());
        
        $response = $this->getJson('/api/chat/greeting');
        
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'content',
                'type',
                'categories' => [
                    '*' => ['id', 'label', 'description', 'icon']
                ],
                'metadata'
            ]
        ]);
        $this->assertEqual($response->json('data.type'), 'categories');
        $this->assertCount(6, $response->json('data.categories'));
    }

    /**
     * Test: API /chat/categories endpoint
     */
    public function test_chat_categories_endpoint(): void
    {
        $this->actingAs($this->createUser());
        
        $response = $this->getJson('/api/chat/categories');
        
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'categories' => [
                '*' => ['id', 'label', 'description', 'icon']
            ]
        ]);
        $this->assertCount(6, $response->json('categories'));
    }

    /**
     * Test: Chat dengan category
     */
    public function test_chat_with_category(): void
    {
        $this->actingAs($this->createUser());
        
        $response = $this->postJson('/api/chat', [
            'message' => 'Phim nào hay',
            'category' => 'movie_advice',
            'history' => []
        ]);
        
        $response->assertStatus(200);
        $response->assertJsonStructure([
            'success',
            'content',
            'type',
            'source'
        ]);
        $this->assertTrue($response->json('success'));
    }

    /**
     * Test: Chat validate category
     */
    public function test_chat_invalid_category_rejected(): void
    {
        $this->actingAs($this->createUser());
        
        $response = $this->postJson('/api/chat', [
            'message' => 'Hello',
            'category' => 'invalid_category',
        ]);
        
        $response->assertStatus(422);
    }

    /**
     * Test: Category auto-detection fallback
     */
    public function test_category_auto_detection_fallback(): void
    {
        $detected = ChatCategoryManager::detectCategoryFromMessage('Hôm nay thời tiết thế nào');
        
        // Không match bất kỳ keyword nào → default = 'other'
        $this->assertEqual($detected, 'other');
    }

    /**
     * Helper: Create user
     */
    private function createUser()
    {
        return \App\Models\User::factory()->create();
    }
}
