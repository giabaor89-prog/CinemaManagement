<?php

namespace App\Http\Controllers;

use App\Models\Voucher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    /**
     * AJAX endpoint — kiểm tra voucher và trả về preview discount
     *
     * GET /api/voucher/check?code=SUMMER20&subtotal=300000
     *
     * Response success:
     * {
     *   "valid": true,
     *   "code": "SUMMER20",
     *   "discount": 60000,
     *   "grand_total": 240000,
     *   "message": "Giảm 20% — tiết kiệm 60.000đ"
     * }
     *
     * Response error:
     * {
     *   "valid": false,
     *   "message": "Mã giảm giá đã hết lượt sử dụng."
     * }
     */
    public function check(Request $request): JsonResponse
    {
        $request->validate([
            'code'     => 'required|string|max:50',
            'subtotal' => 'required|integer|min:0',
        ]);

        $code     = strtoupper(trim($request->code));
        $subtotal = (int) $request->subtotal;

        $voucher = Voucher::where('code', $code)->first();

        // Voucher không tồn tại
        if (!$voucher) {
            return response()->json([
                'valid'   => false,
                'message' => 'Mã giảm giá không tồn tại.',
            ]);
        }

        // Voucher hết hạn
        if ($voucher->expires_at && $voucher->expires_at->isPast()) {
            return response()->json([
                'valid'   => false,
                'message' => 'Mã giảm giá đã hết hạn.',
            ]);
        }

        // Voucher hết lượt dùng
        if ($voucher->usage_limit && $voucher->used_count >= $voucher->usage_limit) {
            return response()->json([
                'valid'   => false,
                'message' => 'Mã giảm giá đã hết lượt sử dụng.',
            ]);
        }

        // Đơn hàng chưa đạt giá trị tối thiểu
        if ($subtotal < $voucher->min_order_value) {
            $minFormatted = number_format($voucher->min_order_value, 0, ',', '.');
            return response()->json([
                'valid'   => false,
                'message' => "Đơn hàng tối thiểu {$minFormatted}đ để dùng mã này.",
            ]);
        }

        // Tính discount
        $discount   = $voucher->calculateDiscount($subtotal);
        $grandTotal = max(0, $subtotal - $discount);

        // Tạo message mô tả
        if ($voucher->discount_type === 'percent') {
            $saved      = number_format($discount, 0, ',', '.');
            $message    = "Giảm {$voucher->discount_value}% — tiết kiệm {$saved}đ";
        } else {
            $saved      = number_format($discount, 0, ',', '.');
            $message    = "Giảm {$saved}đ";
        }

        return response()->json([
            'valid'      => true,
            'code'       => $voucher->code,
            'discount'   => $discount,
            'grand_total'=> $grandTotal,
            'message'    => $message,
        ]);
    }
}