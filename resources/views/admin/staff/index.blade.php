@extends('layouts.admin')
@section('title', 'Nhân viên')
@section('breadcrumb', 'Nhân viên')

@section('topbar-actions')
    @if(Auth::user()->isOwner() || Auth::user()->isManager())
        <a href="{{ route('admin.staff.create') }}" class="topbar-btn">+ Thêm nhân viên</a>
    @endif
@endsection

@section('content')
<div class="data-table-wrap">
    <div class="data-table-header">
        <span class="data-table-title">Danh sách nhân viên</span>
        <span class="data-table-count">{{ $staff->total() }}</span>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Tên</th>
                <th>Email</th>
                <th>Chức vụ</th>
                <th>Chi nhánh</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($staff as $user)
            <tr>
                <td>{{ $user->name }}</td>
                <td style="font-size:12px;color:var(--text-3);">{{ $user->email }}</td>
                <td><span class="badge badge-info">{{ ucfirst($user->role?->name ?? '—') }}</span></td>
                <td>{{ $user->branch?->name ?? '—' }}</td>
                <td>
                    @if(Auth::user()->isOwner() || Auth::user()->isManager())
                        <a href="{{ route('admin.staff.edit', $user->id) }}" class="topbar-btn" style="margin-right:8px;">Sửa</a>
                        @if($user->role_id != \App\Models\Role::MANAGER || Auth::user()->isOwner())
                            <form action="{{ route('admin.staff.destroy', $user->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="topbar-btn" style="color:#ef4444;" onclick="return confirm('Xóa nhân viên này?')">Xóa</button>
                            </form>
                        @endif
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="5" style="text-align:center;padding:32px;color:var(--text-3)">Chưa có nhân viên</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($staff->hasPages())
        <div style="padding:16px;border-top:1px solid var(--border);display:flex;justify-content:center;">
            {{ $staff->links() }}
        </div>
    @endif
</div>
@endsection
