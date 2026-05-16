@extends('layouts.admin')
@section('title', 'Lịch chiếu')
@section('breadcrumb', 'Lịch chiếu')

@section('topbar-actions')
    @if(Auth::user()->isOwner() || Auth::user()->isManager())
        <a href="{{ route('admin.showtimes.create') }}" class="topbar-btn">+ Thêm suất chiếu</a>
    @endif
@endsection

@section('content')
<div class="data-table-wrap">
    <div class="data-table-header">
        <span class="data-table-title">Danh sách suất chiếu</span>
        <span class="data-table-count">{{ $showtimes->total() }}</span>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Phim</th>
                <th>Phòng chiếu</th>
                <th>Giờ chiếu</th>
                <th>Giá vé</th>
                <th>Ghế còn</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($showtimes as $show)
            <tr>
                <td>{{ $show->movie?->title ?? '—' }}</td>
                <td>{{ $show->room?->name ?? '—' }} ({{ $show->room?->branch?->name ?? '—' }})</td>
                <td>{{ $show->start_time->format('H:i - d/m/Y') }}</td>
                <td>{{ number_format($show->base_price, 0, ',', '.') }}đ</td>
                <td>{{ $show->available_seats }}</td>
                <td>
                    @if(Auth::user()->isOwner() || Auth::user()->isManager())
                        <a href="{{ route('admin.showtimes.edit', $show->id) }}" class="topbar-btn" style="margin-right:8px;">Sửa</a>
                        <form action="{{ route('admin.showtimes.destroy', $show->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="topbar-btn" style="color:#ef4444;" onclick="return confirm('Xóa suất chiếu này?')">Xóa</button>
                        </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;padding:32px;color:var(--text-3)">Chưa có suất chiếu</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($showtimes->hasPages())
        <div style="padding:16px;border-top:1px solid var(--border);display:flex;justify-content:center;">
            {{ $showtimes->links() }}
        </div>
    @endif
</div>
@endsection
