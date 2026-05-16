<?php
/**
 * Script test các endpoint khác nhau
 * Chạy: php tests/test_endpoints.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

$localaiUrl = 'http://localhost:8000';
$endpoints = [
    '/v1/chat/completions',
    '/chat/completions',
    '/chat',
    '/completions',
    '/api/chat',
    '/api/completions',
    '/',
];

echo "\n=== 🔍 TEST CÁC ENDPOINT ===\n\n";

foreach ($endpoints as $endpoint) {
    $url = $localaiUrl . $endpoint;
    echo "Testing: {$endpoint}\n";
    
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => $url,
        CURLOPT_TIMEOUT        => 3,
        CURLOPT_CONNECTTIMEOUT => 2,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER         => true,
        CURLOPT_NOBODY         => true,  // HEAD request only
    ]);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    $status = match($httpCode) {
        200 => '✅ 200',
        404 => '❌ 404',
        405 => '⚠️ 405 (Method Not Allowed)',
        500 => '⚠️ 500 (Server Error)',
        0   => '❌ Timeout',
        default => "⚠️ HTTP {$httpCode}",
    };
    
    echo "  → {$status}\n\n";
}

echo "\n=== TEST POST REQUESTS ===\n\n";

$testPayloads = [
    'Standard OpenAI format' => [
        'model'      => 'llama',
        'messages'   => [['role' => 'user', 'content' => 'Hello']],
        'max_tokens' => 10,
    ],
    'Simple format' => [
        'text' => 'Hello',
    ],
];

foreach ($testPayloads as $label => $payload) {
    echo "Testing: {$label}\n";
    
    foreach (['/v1/chat/completions', '/chat/completions', '/'] as $endpoint) {
        $url = $localaiUrl . $endpoint;
        
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $url,
            CURLOPT_TIMEOUT        => 2,
            CURLOPT_CONNECTTIMEOUT => 1,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        $status = ($httpCode === 200) ? '✅ 200' : "⚠️ HTTP {$httpCode}";
        echo "  {$endpoint}: {$status}\n";
    }
    echo "\n";
}

echo "=== END ===\n\n";
?>
