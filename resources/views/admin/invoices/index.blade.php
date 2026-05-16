@extends('layouts.admin')
@section('title', 'Hoá đơn')
@section('breadcrumb', 'Hoá đơn')
@section('content')
<div class="data-table-wrap">
    <div class="data-table-header">
        <span class="data-table-title">Danh sách hoá đơn</span>
        <span class="data-table-count">{{ $invoices->total() }}</span>
    </div>
    <table class="admin-table">
        <thead>
            <tr><th>Mã HĐ</th><th>Khách hàng</th><th>Chi nhánh</th><th>Tổng tiền</th><th>Trạng thái</th><th></th></tr>
        </thead>
        <tbody>
            @forelse($invoices as $inv)
            <tr>
                <td>#{{ str_pad($inv->id, 6, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $inv->customer?->name }}</td>
                <td>{{ $inv->branch?->name ?? '—' }}</td>
                <td>{{ number_format($inv->grand_total, 0, ',', '.') }}đ</td>
                <td><span class="badge badge-{{ match($inv->transaction?->status) { 'success'=>'success','refunded'=>'info','failed'=>'error',default=>'warning' } }}">{{ $inv->transaction?->status ?? 'pending' }}</span></td>
                <td><a href="{{ route('admin.invoices.show', $inv->id) }}" class="topbar-btn">Chi tiết</a></td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;padding:32px;color:var(--text-3)">Chưa có hoá đơn</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection