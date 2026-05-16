@extends('layouts.admin')
@section('title', 'Chỉnh sửa suất chiếu')
@section('breadcrumb', 'Chỉnh sửa suất chiếu')

@section('content')
<div class="data-table-wrap" style="max-width:600px;">
    <div class="data-table-header">
        <span class="data-table-title">Chỉnh sửa suất chiếu</span>
    </div>
    
    <form action="{{ route('admin.showtimes.update', $showtime->id) }}" method="POST" style="padding:24px;">
        @csrf
        @method('PATCH')
        
        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Phim</label>
            <select name="movie_id" required style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
                <option value="">-- Chọn phim --</option>
                @foreach($movies as $movie)
                    <option value="{{ $movie->id }}" {{ (int)old('movie_id', $showtime->movie_id) === (int)$movie->id ? 'selected' : '' }}>{{ $movie->title }}</option>
                @endforeach
            </select>
            @error('movie_id')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Phòng chiếu</label>
            <select name="room_id" required style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
                <option value="">-- Chọn phòng --</option>
                @foreach($rooms as $room)
                    <option value="{{ $room->id }}" {{ (int)old('room_id', $showtime->room_id) === (int)$room->id ? 'selected' : '' }}>{{ $room->name }} ({{ $room->branch?->name }})</option>
                @endforeach
            </select>
            @error('room_id')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Giờ chiếu</label>
            <input type="datetime-local" name="start_time" required value="{{ old('start_time', $showtime->start_time->format('Y-m-d\TH:i')) }}" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
            @error('start_time')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Giá vé (đ)</label>
            <input type="number" name="base_price" required min="0" step="1000" value="{{ old('base_price', $showtime->base_price) }}" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
            @error('base_price')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="display:flex;gap:12px;margin-top:28px;">
            <button type="submit" class="btn btn-primary" style="flex:1;">Cập nhật</button>
            <a href="{{ route('admin.showtimes.index') }}" class="btn btn-secondary">Hủy</a>
        </div>
    </form>
</div>
@endsection
