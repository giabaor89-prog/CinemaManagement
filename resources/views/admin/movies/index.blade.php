@extends('layouts.admin')
@section('title', 'Quản lý phim')
@section('breadcrumb', 'Quản lý phim')

@section('topbar-actions')
    @if(Auth::user()->isOwner())
        <a href="{{ route('admin.movies.create') }}" class="topbar-btn">+ Thêm phim</a>
    @endif
@endsection

@section('content')
<div class="data-table-wrap">
    <div class="data-table-header">
        <span class="data-table-title">Danh sách phim</span>
        <span class="data-table-count">{{ $movies->total() }}</span>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>Tên phim</th>
                <th>Thể loại</th>
                <th>Thời lượng</th>
                <th>Trạng thái</th>
                <th>Ngày phát hành</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($movies as $movie)
            <tr>
                <td>{{ $movie->title }}</td>
                <td>
                    @foreach($movie->genres as $genre)
                        <span class="badge badge-info" style="display:inline-block;margin-bottom:4px;margin-right:4px;">{{ $genre->name }}</span>
                    @endforeach
                </td>
                <td>{{ $movie->duration ?? '—' }} phút</td>
                <td><span class="badge badge-{{ match($movie->status) { 'now_showing'=>'success','coming_soon'=>'warning',default=>'secondary' } }}">{{ $movie->status }}</span></td>
                <td>{{ $movie->release_date?->format('d/m/Y') ?? '—' }}</td>
                <td>
                    @if(Auth::user()->isOwner())
                        <a href="{{ route('admin.movies.edit', $movie->id) }}" class="topbar-btn" style="margin-right:8px;">Sửa</a>
                        <form action="{{ route('admin.movies.destroy', $movie->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="topbar-btn" style="color:#ef4444;" onclick="return confirm('Xóa phim này?')">Xóa</button>
                        </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" style="text-align:center;padding:32px;color:var(--text-3)">Chưa có phim</td></tr>
            @endforelse
        </tbody>
    </table>
    @if($movies->hasPages())
        <div style="padding:16px;border-top:1px solid var(--border);display:flex;justify-content:center;">
            {{ $movies->links() }}
        </div>
    @endif
</div>
@endsection
