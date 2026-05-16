@extends('layouts.admin')
@section('title', 'Doanh thu')
@section('breadcrumb', 'Doanh thu')

@section('content')
<div class="grid-2 mb-6">
    <div class="stat-card">
        <div class="stat-label">
            {{ Auth::user()->isOwner() ? 'Tổng DT hệ thống' : 'Doanh thu rạp' }}
        </div>
        <div class="stat-value">{{ $totalRevenue > 0 ? number_format($totalRevenue / 1000000, 1, ',', '.') . 'M' : '—' }}</div>
        <div class="stat-sub">Tính đến hôm nay</div>
    </div>

    @if(Auth::user()->isOwner())
    <div class="stat-card">
        <div class="stat-label">Chi nhánh hoạt động</div>
        <div class="stat-value">{{ \App\Models\CinemaBranch::count() }}</div>
        <div class="stat-sub">Toàn hệ thống</div>
    </div>
    @endif
</div>

<div class="data-table-wrap">
    <div class="data-table-header">
        <span class="data-table-title">Doanh thu theo ngày</span>
        <span class="data-table-count">{{ $revenues->total() }}</span>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Ngày</th>
                <th>Chi nhánh</th>
                <th>Hoá đơn</th>
                <th>Doanh thu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($revenues as $rev)
            <tr>
                <td>{{ $rev->date->format('d/m/Y') }}</td>
                <td>{{ $rev->branch?->name ?? '—' }}</td>
                <td>{{ $rev->invoice_count ?? '—' }}</td>
                <td style="font-weight:600;color:var(--primary);">{{ number_format($rev->total_amount ?? 0, 0, ',', '.') }}đ</td>
            </tr>
            @empty
            <tr><td colspan="4" style="text-align:center;padding:32px;color:var(--text-3)">Chưa có dữ liệu doanh thu</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($revenues->hasPages())
        <div style="padding:16px;border-top:1px solid var(--border);display:flex;justify-content:center;">
            {{ $revenues->links() }}
        </div>
    @endif
</div>
@endsection
