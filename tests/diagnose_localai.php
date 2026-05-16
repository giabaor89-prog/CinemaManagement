<?php
/**
 * Công cụ chẩn đoán kết nối LocalAI
 * Chạy: php tests/diagnose_localai.php
 */

require_once __DIR__ . '/../vendor/autoload.php';

echo "\n";
echo "=== 🔍 CHẨN ĐOÁN KẾT NỐI LOCALAI ===\n\n";

// 1. Kiểm tra config
echo "1️⃣ Kiểm tra cấu hình:\n";
$localaiUrl = getenv('LOCALAI_URL') ?: 'http://localhost:8000';
echo "   - LOCALAI_URL: {$localaiUrl}\n";
echo "   - Endpoint: {$localaiUrl}/v1/chat/completions\n\n";

// 2. Kiểm tra port 8000
echo "2️⃣ Kiểm tra port 8000:\n";
$host = parse_url($localaiUrl, PHP_URL_HOST);
$port = parse_url($localaiUrl, PHP_URL_PORT) ?: 8000;
echo "   - Host: {$host}\n";
echo "   - Port: {$port}\n";

$socket = @fsockopen($host, $port, $errno, $errstr, 5);
if ($socket) {
    echo "   ✅ Port {$port} ĐANG NGHE\n";
    fclose($socket);
} else {
    echo "   ❌ Port {$port} KHÔNG NGHE\n";
    echo "      Lỗi: {$errstr} (Code: {$errno})\n";
}
echo "\n";

// 3. Thử HTTP request
echo "3️⃣ Thử kết nối HTTP:\n";
try {
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => "{$localaiUrl}/v1/chat/completions",
        CURLOPT_TIMEOUT        => 5,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_VERBOSE        => false,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode([
            'model'      => 'llama',
            'messages'   => [['role' => 'user', 'content' => 'Hello']],
            'max_tokens' => 10,
        ]),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        echo "   ❌ Lỗi CURL: {$error}\n";
    } elseif ($httpCode === 200) {
        echo "   ✅ HTTP 200 OK\n";
        echo "   Response: " . substr($response, 0, 100) . "...\n";
    } elseif ($httpCode === 0) {
        echo "   ❌ Timeout hoặc không kết nối được\n";
    } else {
        echo "   ⚠️ HTTP {$httpCode}\n";
        echo "   Response: " . substr($response, 0, 100) . "...\n";
    }
} catch (\Exception $e) {
    echo "   ❌ Exception: " . $e->getMessage() . "\n";
}
echo "\n";

// 4. Gợi ý
echo "4️⃣ GỢI Ý FIX:\n";
echo "   📌 Nếu port 8000 KHÔNG NGHE:\n";
echo "      - Kiểm tra xem Uvicorn đã chạy chưa\n";
echo "      - Chạy: uvicorn api_server:app --host 0.0.0.0 --port 8000\n";
echo "      - Hoặc chạy từ thư mục Python project\n\n";

echo "   📌 Nếu localhost:8000 không kết nối được nhưng 0.0.0.0:8000 chạy:\n";
echo "      - Thêm vào .env: LOCALAI_URL=http://127.0.0.1:8000\n";
echo "      - Hoặc: LOCALAI_URL=http://localhost:8000\n";
echo "      - Hoặc dùng IP của máy: LOCALAI_URL=http://192.168.x.x:8000\n\n";

echo "   📌 Nếu vẫn timeout:\n";
echo "      - Kiểm tra xem Python app bên trong Uvicorn có lỗi không\n";
echo "      - Xem logs từ Uvicorn terminal\n";
echo "      - Thử timeout cao hơn trong LocalAiLayer.php\n\n";

echo "=== END ===\n\n";
?>
