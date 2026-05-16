<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Membership;
use App\Mail\WelcomeMail;
use App\Mail\PasswordResetCodeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * HIỂN THỊ FORM ĐĂNG NHẬP
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * HIỂN THỊ FORM ĐĂNG KÝ
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * XỬ LÝ ĐĂNG NHẬP
     */
    public function login(Request $request): RedirectResponse
    {
        $this->validateLogin($request);

        if (!$this->attemptAuthentication($request)) {
            return $this->handleLoginFailure($request);
        }

        return $this->completeLoginSession($request);
    }

    /**
     * XỬ LÝ ĐĂNG KÝ
     */
    public function register(Request $request): RedirectResponse
    {
        $this->validateRegistration($request);

        $user = $this->createNewCustomer($request->all());
        $this->authenticateNewUser($user, $request);
        $this->sendWelcomeEmail($user);

        return redirect()
            ->route('home')
            ->with('success', "Tạo tài khoản thành công! Chào mừng, {$user->name}!");
    }

    /**
     * ĐĂNG XUẤT
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Bạn đã đăng xuất thành công.');
    }

    // ════════════════════════════════════════════════════════
    // QUÊN MẬT KHẨU — Gửi mã 6 số (Guest & Authenticated)
    //
    // - Guest:         lấy email từ request (bắt buộc)
    // - Authenticated: lấy email từ Auth::user(), bỏ qua
    //                  trường email trong request
    // ════════════════════════════════════════════════════════
    public function sendForgotCode(Request $request): RedirectResponse
    {
        // ── Xác định email & user ──
        if (Auth::check()) {
            // Đã đăng nhập: dùng email của chính họ
            $user  = Auth::user();
            $email = $user->email;
        } else {
            // Chưa đăng nhập: validate email từ form
            $request->validate([
                'email' => 'required|email|exists:users,email',
            ], [
                'email.required' => 'Vui lòng nhập địa chỉ email.',
                'email.email'    => 'Email không đúng định dạng.',
                'email.exists'   => 'Email này chưa được đăng ký.',
            ]);

            $email = trim($request->email);
            $user  = User::where('email', $email)->first();
        }

        // ── Rate limit: 1 lần / 2 phút theo email ──
        $rateLimitKey = 'forgot_sent_' . md5($email);
        if (Cache::has($rateLimitKey)) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'Vui lòng đợi 2 phút trước khi gửi lại.'])
                ->with('forgot_step', 'verify')
                ->with('forgot_email', $email);
        }

        // ── Sinh mã 6 số, lưu Cache 10 phút ──
        $code     = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $cacheKey = 'forgot_code_' . md5($email);

        Cache::put($cacheKey, Hash::make($code), now()->addMinutes(10));
        Cache::put($rateLimitKey, true, now()->addMinutes(2));

        Mail::to($user->email)->send(new PasswordResetCodeMail($user, $code));

        return back()
            ->withInput()
            ->with('forgot_step', 'verify')
            ->with('forgot_email', $email)
            ->with('forgot_code_sent', true);
    }

    // ════════════════════════════════════════════════════════
    // QUÊN MẬT KHẨU — Xác nhận mã + đặt MK mới
    //
    // - Guest:         đọc email từ request (hidden input)
    // - Authenticated: đọc email từ Auth::user()
    //
    // Sau khi thành công:
    // - Guest         → redirect về login
    // - Authenticated → redirect về profile
    // ════════════════════════════════════════════════════════
    public function verifyForgotCode(Request $request): RedirectResponse
    {
        $isAuthenticated = Auth::check();

        // ── Validate ──
        $rules = [
            'forgot_code'           => 'required|digits:6',
            'password'              => 'required|min:6|confirmed',
            'password_confirmation' => 'required',
        ];

        // Guest cần kèm email; authenticated đã biết email
        if (!$isAuthenticated) {
            $rules['email'] = 'required|email|exists:users,email';
        }

        $request->validate($rules, [
            'email.exists'           => 'Email không tồn tại.',
            'forgot_code.required'   => 'Vui lòng nhập mã xác nhận.',
            'forgot_code.digits'     => 'Mã xác nhận phải gồm 6 chữ số.',
            'password.required'      => 'Vui lòng nhập mật khẩu mới.',
            'password.min'           => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.confirmed'     => 'Xác nhận mật khẩu không khớp.',
        ]);

        // ── Xác định email ──
        $email    = $isAuthenticated ? Auth::user()->email : trim($request->email);
        $cacheKey = 'forgot_code_' . md5($email);
        $stored   = Cache::get($cacheKey);

        // ── Mã hết hạn ──
        if (!$stored) {
            return back()
                ->withInput()
                ->withErrors(['forgot_code' => 'Mã xác nhận đã hết hạn. Vui lòng gửi lại.'])
                ->with('forgot_step', 'verify')
                ->with('forgot_email', $email);
        }

        // ── Mã sai ──
        if (!Hash::check($request->forgot_code, $stored)) {
            return back()
                ->withInput()
                ->withErrors(['forgot_code' => 'Mã xác nhận không đúng.'])
                ->with('forgot_step', 'verify')
                ->with('forgot_email', $email)
                ->with('forgot_code_sent', true);
        }

        // ── Đặt mật khẩu mới ──
        User::where('email', $email)->update([
            'password' => Hash::make($request->password),
        ]);

        // ── Xóa cache ──
        Cache::forget($cacheKey);
        Cache::forget('forgot_sent_' . md5($email));

        // ── Redirect theo context ──
        if ($isAuthenticated) {
            return redirect()
                ->route('profile.show')
                ->with('password_success', 'Đặt mật khẩu mới thành công!');
        }

        return redirect()
            ->route('login')
            ->with('success', 'Đặt mật khẩu mới thành công! Vui lòng đăng nhập.');
    }

    // ─── PRIVATE METHODS ───────────────────────────────────

    private function validateLogin(Request $request): void
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Vui lòng nhập địa chỉ Email.',
            'email.email'       => 'Email không đúng định dạng.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);
    }

    private function attemptAuthentication(Request $request): bool
    {
        return Auth::attempt(
            $request->only('email', 'password'),
            $request->boolean('remember')
        );
    }

    private function handleLoginFailure(Request $request): RedirectResponse
    {
        return back()
            ->withInput($request->only('email'))
            ->withErrors(['credentials' => 'Email hoặc mật khẩu không chính xác.']);
    }

    private function completeLoginSession(Request $request): RedirectResponse
    {
        $request->session()->regenerate();

        return redirect()
            ->intended(route('home'))
            ->with('success', 'Chào mừng trở lại, ' . Auth::user()->name . '!');
    }

    private function validateRegistration(Request $request): void
    {
        $request->validate([
            'name'                  => 'required|min:2|max:100',
            'email'                 => 'required|email|unique:users,email',
            'password'              => 'required|min:6|confirmed',
            'password_confirmation' => 'required',
        ], [
            'name.required'      => 'Vui lòng nhập họ và tên.',
            'email.unique'       => 'Email này đã được sử dụng.',
            'password.min'       => 'Mật khẩu phải có ít nhất 6 ký tự.',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp.',
        ]);
    }

    private function createNewCustomer(array $data): User
    {
        $customerRole     = Role::where('name', 'customer')->first();
        $bronzeMembership = Membership::where('name', 'Bronze')->first();

        return User::create([
            'name'          => $data['name'],
            'email'         => $data['email'],
            'password'      => $data['password'],
            'role_id'       => $customerRole?->id ?? 3,
            'membership_id' => $bronzeMembership?->id ?? 1,
            'points'        => 0,
        ]);
    }

    private function authenticateNewUser(User $user, Request $request): void
    {
        Auth::login($user);
        $request->session()->regenerate();
    }

    private function sendWelcomeEmail(User $user): void
    {
        try {
            Mail::to($user->email)->send(new WelcomeMail($user));
        } catch (\Exception $e) {
            \Log::warning("Không thể gửi mail chào mừng cho: {$user->email}. Lỗi: " . $e->getMessage());
        }
    }
}