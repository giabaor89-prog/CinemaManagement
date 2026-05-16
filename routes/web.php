<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;


// <=================================================================================>

use App\Http\Controllers\HomeController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MovieListController;
use App\Http\Controllers\SearchController;

// ── Public routes ──
Route::get('/', [HomeController::class, 'index'])->name('home');

// DEBUG: Test LocalAI connection (remove after testing)
Route::get('/debug-localai', [App\Http\Controllers\LocalAiTestController::class, 'test'])
    ->name('debug.localai');

Route::get('/tim-kiem',               [SearchController::class, 'results'])->name('search.results');
Route::get('/api/search/suggestions', [SearchController::class, 'suggestions'])->name('search.suggestions');
Route::get('/api/voucher/check', [App\Http\Controllers\VoucherController::class, 'check'])
    ->name('voucher.check');
Route::get('/phim/{slug}', [MovieController::class, 'show'])->name('movies.show');
Route::get('/dang-chieu', [MovieListController::class, 'nowShowing'])->name('movies.now-showing');
Route::get('/sap-chieu',  [MovieListController::class, 'comingSoon'])->name('movies.coming-soon');
Route::get('/ve-chung-toi',        fn() => view('pages.about'))     ->name('pages.about');
Route::get('/chinh-sach-bao-mat',  fn() => view('pages.privacy'))   ->name('pages.privacy');
Route::get('/dieu-khoan-su-dung',  fn() => view('pages.terms'))     ->name('pages.terms');
Route::get('/lien-he',             fn() => view('pages.contact'))   ->name('pages.contact');
Route::get('/uu-dai-thanh-vien',   fn() => view('pages.membership'))->name('pages.membership');
Route::post('/lien-he/gui', function(\Illuminate\Http\Request $request) {
    $request->validate([
        'name'    => 'required|min:2',
        'email'   => 'required|email',
        'message' => 'required|min:10',
    ]);
    // TODO: Gửi mail hoặc lưu DB khi cần (hiện chưa có ghì chỉ để tượng trưng)
    return back()->with('contact_success', true);
})->name('pages.contact.send');

// ── Auth routes ──
Route::middleware('guest')->group(function () {
    Route::get('/dang-nhap',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/dang-nhap', [AuthController::class, 'login'])->name('login.post');
    Route::get('/dang-ky',    [AuthController::class, 'showRegister'])->name('register');
    Route::post('/dang-ky',   [AuthController::class, 'register'])->name('register.post');

      // ── Quên mật khẩu (guest) ──
    Route::post('/quen-mat-khau/gui-ma',  [AuthController::class, 'sendForgotCode'])
        ->name('forgot.send');
    Route::post('/quen-mat-khau/xac-nhan',[AuthController::class, 'verifyForgotCode'])
        ->name('forgot.verify');
});

Route::post('/dang-xuat', [AuthController::class, 'logout'])
    ->name('logout')
    ->middleware('auth');

// ✅ Routes yêu cầu đăng nhập
Route::middleware('auth')->group(function () {
    // Booking: phải đăng nhập mới xem được trang chọn ghế
    Route::get('/phim/{slug}/dat-ve', [MovieController::class, 'booking'])
        ->name('movies.booking');

    // Checkout: phải đăng nhập mới thanh toán được
    Route::post('/phim/{slug}/checkout', [CheckoutController::class, 'process'])
        ->name('checkout.process');

    Route::get('/hoa-don/{invoice}', [CheckoutController::class, 'success'])
        ->name('checkout.success');

    Route::get('/tai-khoan',                [ProfileController::class, 'show'])
        ->name('profile.show');

    Route::get('/tai-khoan/lich-su-dat-ve', [ProfileController::class, 'orders'])
        ->name('profile.orders');

    Route::get('/tai-khoan/hoa-don/{id}',   [ProfileController::class, 'orderDetail'])
        ->name('profile.order-detail');

     // ── Cập nhật thông tin ──
    Route::patch('/tai-khoan/ten',              [ProfileController::class, 'updateName'])
        ->name('profile.update-name');

    Route::patch('/tai-khoan/mat-khau',         [ProfileController::class, 'updatePassword'])
        ->name('profile.update-password');

    Route::post('/tai-khoan/gui-ma-dat-lai', [AuthController::class, 'sendForgotCode'])
        ->name('profile.send-reset-code');
        
    Route::post('/tai-khoan/xac-nhan-ma',   [AuthController::class, 'verifyForgotCode'])
        ->name('profile.verify-reset-code');
});

// ── Admin routes ──
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard — tất cả roles
    Route::get('/', [\App\Http\Controllers\Admin\AdminController::class, 'dashboard'])
        ->name('dashboard');

    // Hoá đơn — staff, manager, owner (quyền lọc theo role xử lý trong controller)
    Route::get('/hoa-don', [\App\Http\Controllers\Admin\InvoiceController::class, 'index'])
        ->name('invoices.index');
    Route::get('/hoa-don/{invoice}', [\App\Http\Controllers\Admin\InvoiceController::class, 'show'])
        ->name('invoices.show');
    Route::patch('/hoa-don/{invoice}/trang-thai', [\App\Http\Controllers\Admin\InvoiceController::class, 'updateStatus'])
        ->name('invoices.update-status');

    // Lịch chiếu — manager, owner
    Route::get('/lich-chieu', [\App\Http\Controllers\Admin\ShowtimeController::class, 'index'])
        ->name('showtimes.index');
    Route::get('/lich-chieu/them', [\App\Http\Controllers\Admin\ShowtimeController::class, 'create'])
        ->name('showtimes.create');
    Route::post('/lich-chieu', [\App\Http\Controllers\Admin\ShowtimeController::class, 'store'])
        ->name('showtimes.store');
    Route::get('/lich-chieu/{showtime}/sua', [\App\Http\Controllers\Admin\ShowtimeController::class, 'edit'])
        ->name('showtimes.edit');
    Route::patch('/lich-chieu/{showtime}', [\App\Http\Controllers\Admin\ShowtimeController::class, 'update'])
        ->name('showtimes.update');
    Route::delete('/lich-chieu/{showtime}', [\App\Http\Controllers\Admin\ShowtimeController::class, 'destroy'])
        ->name('showtimes.destroy');

    // Nhân viên — manager (staff trong rạp mình), owner (tất cả)
    Route::get('/nhan-vien', [\App\Http\Controllers\Admin\StaffController::class, 'index'])
        ->name('staff.index');
    Route::get('/nhan-vien/them', [\App\Http\Controllers\Admin\StaffController::class, 'create'])
        ->name('staff.create');
    Route::post('/nhan-vien', [\App\Http\Controllers\Admin\StaffController::class, 'store'])
        ->name('staff.store');
    Route::get('/nhan-vien/{user}/sua', [\App\Http\Controllers\Admin\StaffController::class, 'edit'])
        ->name('staff.edit');
    Route::patch('/nhan-vien/{user}', [\App\Http\Controllers\Admin\StaffController::class, 'update'])
        ->name('staff.update');
    Route::delete('/nhan-vien/{user}', [\App\Http\Controllers\Admin\StaffController::class, 'destroy'])
        ->name('staff.destroy');

    // Doanh thu — manager (rạp mình), owner (toàn hệ thống)
    Route::get('/doanh-thu', [\App\Http\Controllers\Admin\RevenueController::class, 'index'])
        ->name('revenue.index');

    // Phim — chỉ owner
    Route::get('/phim', [\App\Http\Controllers\Admin\MovieController::class, 'index'])
        ->name('movies.index');
    Route::get('/phim/them', [\App\Http\Controllers\Admin\MovieController::class, 'create'])
        ->name('movies.create');
    Route::post('/phim', [\App\Http\Controllers\Admin\MovieController::class, 'store'])
        ->name('movies.store');
    Route::get('/phim/{movie}/sua', [\App\Http\Controllers\Admin\MovieController::class, 'edit'])
        ->name('movies.edit');
    Route::patch('/phim/{movie}', [\App\Http\Controllers\Admin\MovieController::class, 'update'])
        ->name('movies.update');
    Route::delete('/phim/{movie}', [\App\Http\Controllers\Admin\MovieController::class, 'destroy'])
        ->name('movies.destroy');

    // Chi nhánh — chỉ owner
    Route::get('/chi-nhanh', [\App\Http\Controllers\Admin\BranchController::class, 'index'])
        ->name('branches.index');
    Route::get('/chi-nhanh/them', [\App\Http\Controllers\Admin\BranchController::class, 'create'])
        ->name('branches.create');
    Route::post('/chi-nhanh', [\App\Http\Controllers\Admin\BranchController::class, 'store'])
        ->name('branches.store');
    Route::get('/chi-nhanh/{branch}/sua', [\App\Http\Controllers\Admin\BranchController::class, 'edit'])
        ->name('branches.edit');
    Route::patch('/chi-nhanh/{branch}', [\App\Http\Controllers\Admin\BranchController::class, 'update'])
        ->name('branches.update');
});

// <=================================================================================>


require __DIR__.'/auth.php';
