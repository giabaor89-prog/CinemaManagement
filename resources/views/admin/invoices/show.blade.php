@extends('layouts.admin')
@section('title', 'Chi tiết hoá đơn #' . str_pad($invoice->id, 6, '0', STR_PAD_LEFT))
@section('breadcrumb', 'Chi tiết hoá đơn')

@section('content')
<div style="display:flex;gap:24px;margin-bottom:32px;">
    
    {{-- Thông tin hoá đơn --}}
    <div class="data-table-wrap" style="flex:1;">
        <div class="data-table-header">
            <span class="data-table-title">Thông tin hoá đơn</span>
        </div>
        <div style="padding:24px;">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
                <div>
                    <span style="font-size:12px;color:var(--text-3);text-transform:uppercase;letter-spacing:0.05em;font-weight:600;">Mã hoá đơn</span>
                    <div style="font-size:18px;font-weight:700;color:var(--text-1);margin-top:4px;">#{{ str_pad($invoice->id, 6, '0', STR_PAD_LEFT) }}</div>
                </div>
                <div>
                    <span style="font-size:12px;color:var(--text-3);text-transform:uppercase;letter-spacing:0.05em;font-weight:600;">Trạng thái</span>
                    <div style="margin-top:8px;">
                        <span class="badge badge-{{ match($invoice->transaction?->status) { 'success'=>'success','refunded'=>'info','failed'=>'error',default=>'warning' } }}">
                            {{ $invoice->transaction?->status ?? 'pending' }}
                        </span>
                    </div>
                </div>
                <div>
                    <span style="font-size:12px;color:var(--text-3);text-transform:uppercase;letter-spacing:0.05em;font-weight:600;">Ngày tạo</span>
                    <div style="font-size:14px;color:var(--text-1);margin-top:4px;">{{ $invoice->created_at->format('d/m/Y H:i') }}</div>
                </div>
                <div>
                    <span style="font-size:12px;color:var(--text-3);text-transform:uppercase;letter-spacing:0.05em;font-weight:600;">Chi nhánh</span>
                    <div style="font-size:14px;color:var(--text-1);margin-top:4px;">{{ $invoice->branch?->name ?? '—' }}</div>
                </div>
            </div>
            
            <div style="border-top:1px solid var(--border);padding-top:16px;">
                <div style="margin-bottom:12px;">
                    <span style="font-size:12px;color:var(--text-3);text-transform:uppercase;letter-spacing:0.05em;font-weight:600;">Khách hàng</span>
                    <div style="font-size:14px;color:var(--text-1);margin-top:4px;">{{ $invoice->customer?->name ?? '—' }} ({{ $invoice->customer?->email ?? '—' }})</div>
                </div>
                <div>
                    <span style="font-size:12px;color:var(--text-3);text-transform:uppercase;letter-spacing:0.05em;font-weight:600;">Nhân viên tạo</span>
                    <div style="font-size:14px;color:var(--text-1);margin-top:4px;">{{ $invoice->staff?->name ?? '—' }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Tóm tắt tiền tệ --}}
    <div class="data-table-wrap" style="flex:0 0 300px;">
        <div class="data-table-header">
            <span class="data-table-title">Tóm tắt thanh toán</span>
        </div>
        <div style="padding:24px;">
            <div style="margin-bottom:12px;display:flex;justify-content:space-between;align-items:center;">
                <span style="color:var(--text-2);">Tổng tiền hàng</span>
                <span style="font-weight:600;color:var(--text-1);">{{ number_format($invoice->sub_total, 0, ',', '.') }}đ</span>
            </div>
            @if($invoice->voucher_discount > 0)
            <div style="margin-bottom:12px;display:flex;justify-content:space-between;align-items:center;">
                <span style="color:var(--text-2);">Giảm giá</span>
                <span style="font-weight:600;color:#f59e0b;">-{{ number_format($invoice->voucher_discount, 0, ',', '.') }}đ</span>
            </div>
            @endif
            <div style="border-top:1px solid var(--border);padding-top:12px;margin-bottom:12px;display:flex;justify-content:space-between;align-items:center;">
                <span style="color:var(--text-1);font-weight:600;">Tổng thanh toán</span>
                <span style="font-weight:700;color:var(--primary);font-size:16px;">{{ number_format($invoice->grand_total, 0, ',', '.') }}đ</span>
            </div>
        </div>
    </div>

</div>

{{-- Chi tiết hoá đơn --}}
<div class="data-table-wrap mb-6">
    <div class="data-table-header">
        <span class="data-table-title">Chi tiết hoá đơn</span>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Mục</th>
                <th>Số lượng</th>
                <th>Đơn giá</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            @forelse($invoice->invoiceDetails as $detail)
            <tr>
                <td>
                    @if($detail->ticketSeat)
                        Vé: {{ $detail->ticketSeat->showtime->movie?->title ?? '—' }}
                        <div style="font-size:12px;color:var(--text-3);margin-top:2px;">
                            Ghế {{ $detail->ticketSeat->seat?->seat_number ?? '—' }} @ {{ $detail->ticketSeat->showtime->start_time->format('H:i d/m/Y') }}
                        </div>
                    @else
                        Dịch vụ: {{ $detail->service?->name ?? '—' }}
                    @endif
                </td>
                <td>{{ $detail->quantity ?? 1 }}</td>
                <td>{{ number_format($detail->unit_price, 0, ',', '.') }}đ</td>
                <td style="font-weight:600;">{{ number_format($detail->total_price, 0, ',', '.') }}đ</td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align:center;padding:32px;color:var(--text-3);">Chưa có chi tiết</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Nút hành động --}}
@if(auth()->user()->can('updateStatus', $invoice))
<div style="display:flex;gap:12px;margin-bottom:32px;">
    @if($invoice->transaction?->status === 'pending')
        <form action="{{ route('admin.invoices.update-status', $invoice->id) }}" method="POST" style="flex:1;">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="success">
            <button type="submit" class="btn btn-primary" style="width:100%;">
                ✓ Xác nhận thanh toán
            </button>
        </form>
    @elseif($invoice->transaction?->status === 'success')
        <form action="{{ route('admin.invoices.update-status', $invoice->id) }}" method="POST" style="flex:1;">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="refunded">
            <button type="submit" class="btn btn-secondary" style="width:100%;" onclick="return confirm('Xác nhận hoàn tiền?')">
                ↩ Hoàn tiền
            </button>
        </form>
    @endif
    <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary">← Quay lại</a>
</div>
@else
<div style="margin-bottom:32px;">
    <a href="{{ route('admin.invoices.index') }}" class="btn btn-secondary">← Quay lại</a>
</div>
@endif

@endsection
