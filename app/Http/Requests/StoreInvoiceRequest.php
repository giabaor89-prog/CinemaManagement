<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();  // ✅ Check Laravel Auth thay vì session
    }

    public function rules(): array
    {
        return [
            'showtime_id'                => 'required|integer|exists:showtimes,id',
            'seat_ids'                   => 'required|array|min:1',
            'seat_ids.*'                 => 'integer|exists:seats,id',
            'payment_method'             => 'required|in:cash,transfer',
            'voucher_code'               => 'nullable|string|exists:vouchers,code',
            'service_items'              => 'nullable|array',
            'service_items.*.service_id' => 'integer|exists:services,id',
            'service_items.*.quantity'   => 'integer|min:1|max:10',
        ];
    }

    public function messages(): array
    {
        return [
            'showtime_id.required' => 'Vui lòng chọn suất chiếu.',
            'showtime_id.exists'   => 'Suất chiếu không tồn tại.',
            'seat_ids.required'    => 'Vui lòng chọn ít nhất 1 ghế.',
            'seat_ids.*.exists'    => 'Một hoặc nhiều ghế không hợp lệ.',
            'payment_method.in'    => 'Phương thức thanh toán không hợp lệ.',
        ];
    }
}