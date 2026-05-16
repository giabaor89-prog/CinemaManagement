<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\LocalAiTestController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Chat API routes (PUBLIC - không cần đăng nhập)
// from LocalAi: uvicorn api_server:app --host 0.0.0.0 --port 8001
Route::post('/chat', 
    [ChatController::class, 'handle']
)->name('chat.handle');

// Summarize chat history (requires auth)
Route::post('/chat/summarize',
    [ChatController::class, 'summarize']
)->middleware('auth')
 ->name('chat.summarize');

// Check if should trigger summarization (requires auth)
Route::post('/chat/should-summarize',
    [ChatController::class, 'shouldSummarize']
)->middleware('auth')
 ->name('chat.should-summarize');

// Booking endpoint (từ chatbox modal)
Route::middleware('auth')->post('/booking', function (Request $request) {
    $request->validate([
        'movie'    => 'required|string',
        'date'     => 'required|date',
        'showtime' => 'required|string',
        'quantity' => 'required|integer|between:1,10',
    ]);

    // TODO: Xử lý booking (tạo record trong DB, gửi email, v.v.)
    return response()->json([
        'success'    => true,
        'booking_id' => 'BK-' . time(),
        'message'    => 'Đặt vé thành công',
    ]);
});

// Contact endpoint (từ chatbox modal)
Route::middleware('auth')->post('/contact', function (Request $request) {
    $request->validate([
        'name'    => 'required|string',
        'email'   => 'required|email',
        'phone'   => 'required|string',
        'message' => 'required|string',
    ]);

    // TODO: Xử lý liên hệ (lưu vào DB, gửi email cho admin, v.v.)
    return response()->json([
        'success' => true,
        'message' => 'Gửi liên hệ thành công',
    ]);
});

// Test LocalAI connection (debugging only)
Route::get('/test-localai', [LocalAiTestController::class, 'test']);

// Booking - Real-time occupied seats polling (PUBLIC)
Route::get('/showtimes/{showtimeId}/occupied-seats', function ($showtimeId) {
    $seatRepo = new \App\Repositories\SeatRepository();
    $occupied = $seatRepo->getOccupiedSeats((int) $showtimeId);
    
    return response()->json($occupied);
});
