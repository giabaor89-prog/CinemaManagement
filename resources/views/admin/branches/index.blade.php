@extends('layouts.admin')
@section('title', 'Quản lý chi nhánh')
@section('breadcrumb', 'Quản lý chi nhánh')

@section('topbar-actions')
    @if(Auth::user()->isOwner())
        <a href="{{ route('admin.branches.create') }}" class="topbar-btn">+ Thêm chi nhánh</a>
    @endif
@endsection

@section('content')
<div class="grid-2 mb-6">
    <div class="stat-card">
        <div class="stat-label">Tổng chi nhánh</div>
        <div class="stat-value">{{ \App\Models\CinemaBranch::count() }}</div>
        <div class="stat-sub">Toàn hệ thống</div>
    </div>
</div>

<div class="data-table-wrap">
    <div class="data-table-header">
        <span class="data-table-title">Danh sách chi nhánh</span>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Tên chi nhánh</th>
                <th>Địa chỉ</th>
                <th>Phòng chiếu</th>
                <th>Nhân viên</th>
                <th>Trạng thái</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($branches as $branch)
            <tr>
                <td style="font-weight:600;">{{ $branch->name }}</td>
                <td style="font-size:13px;color:var(--text-2);">{{ $branch->address ?? '—' }}</td>
                <td>{{ $branch->rooms_count ?? 0 }} phòng</td>
                <td>{{ $branch->staff_count ?? 0 }} người</td>
                <td><span class="badge badge-success">Hoạt động</span></td>
                <td>
                    @if(Auth::user()->isOwner())
                        <a href="{{ route('admin.branches.edit', $branch->id) }}" class="topbar-btn" style="margin-right:8px;">Sửa</a>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;padding:32px;color:var(--text-3)">Chưa có chi nhánh</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
