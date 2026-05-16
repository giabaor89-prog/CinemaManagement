<?php

namespace App\Http\Controllers;

use App\Repositories\InvoiceRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function __construct(
        private readonly InvoiceRepository $invoiceRepo,
    ) {}

    // ════════════════════════════════════════════════════════
    // TRANG TÀI KHOẢN
    // ════════════════════════════════════════════════════════
    public function show()
    {
        $user         = Auth::user()->load('role', 'membership');
        $stats        = $this->invoiceRepo->getStatsForCustomer($user->id);
        $recentOrders = $this->invoiceRepo->getRecentByCustomer($user->id, 5);

        return view('profile.show', compact('user', 'stats', 'recentOrders'));
    }

       // ════════════════════════════════════════════════════════
    // CẬP NHẬT TÊN
    // ════════════════════════════════════════════════════════
    public function updateName(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:2|max:100',
        ], [
            'name.required' => 'Vui lòng nhập họ và tên.',
            'name.min'      => 'Tên phải có ít nhất 2 ký tự.',
            'name.max'      => 'Tên không được vượt quá 100 ký tự.',
        ]);

        Auth::user()->update(['name' => $request->name]);

        return back()->with('name_success', 'Cập nhật tên thành công!');
    }

    // ════════════════════════════════════════════════════════
    // ĐỔI MẬT KHẨU (yêu cầu mật khẩu cũ)
    // ════════════════════════════════════════════════════════
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password'         => 'required|min:6|confirmed',
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'password.required'         => 'Vui lòng nhập mật khẩu mới.',
            'password.min'              => 'Mật khẩu mới phải có ít nhất 6 ký tự.',
            'password.confirmed'        => 'Xác nhận mật khẩu không khớp.',
        ]);

        $user = Auth::user();

        // Kiểm tra mật khẩu cũ
        if (!Hash::check($request->current_password, $user->password)) {
            return back()
                ->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng.'])
                ->with('open_password_form', true); // giữ form mở
        }

        // Kiểm tra mật khẩu mới không trùng mật khẩu cũ
        if (Hash::check($request->password, $user->password)) {
            return back()
                ->withErrors(['password' => 'Mật khẩu mới không được trùng mật khẩu cũ.'])
                ->with('open_password_form', true);
        }

        $user->update(['password' => $request->password]); // cast 'hashed' tự bcrypt

        return back()->with('password_success', 'Đổi mật khẩu thành công!');
    }


    // ════════════════════════════════════════════════════════
    // LỊCH SỬ ĐẶT VÉ
    // ════════════════════════════════════════════════════════
    public function orders()
    {
        $user    = Auth::user();
        $invoices = $this->invoiceRepo->getByCustomer($user->id, 8);

        return view('profile.orders', compact('user', 'invoices'));
    }

    // ════════════════════════════════════════════════════════
    // CHI TIẾT HÓA ĐƠN
    // ════════════════════════════════════════════════════════
    public function orderDetail(int $invoiceId)
    {
        $user    = Auth::user();
        $invoice = $this->invoiceRepo->findForCustomer($invoiceId, $user->id);

        if (!$invoice) {
            abort(404, 'Không tìm thấy hóa đơn.');
        }

        // Build QR nếu là chuyển khoản thành công
        $qrUrl = null;
        if ($invoice->transaction?->payment_method === 'transfer'
            && $invoice->transaction?->status === 'success') {
            $qrUrl = sprintf(
                'https://img.vietqr.io/image/vietcombank-1044579329-compact2.png?amount=%d&addInfo=%s&accountName=%s',
                $invoice->grand_total,
                rawurlencode('THANH TOAN HOA DON ' . str_pad($invoice->id, 6, '0', STR_PAD_LEFT)),
                rawurlencode('PHAM QUANG HUNG')
            );
        }

        return view('profile.order-detail', compact('invoice', 'qrUrl'));
    }
}