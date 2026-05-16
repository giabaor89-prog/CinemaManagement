@extends('layouts.admin')
@section('title', 'Thêm suất chiếu')
@section('breadcrumb', 'Thêm suất chiếu')

@section('content')
<style>
    /* Container chính */
    .showtime-container {
        display: flex;
        justify-content: center;
        padding: 20px 0;
        font-family: 'Inter', sans-serif;
    }

    .showtime-card {
        width: 100%;
        max-width: 600px;
        background: var(--surface-1, #1a1a1a);
        border-radius: 12px;
        border: 1px solid var(--line, #333);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        overflow: hidden;
    }

    /* Header */
    .showtime-card-header {
        background: rgba(255, 255, 255, 0.02);
        padding: 24px 30px;
        border-bottom: 1px solid var(--line, #333);
    }

    .showtime-card-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-1, #fff);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Body */
    .showtime-form {
        padding: 30px;
    }

    .form-group {
        margin-bottom: 22px;
    }

    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-1, #eee);
        margin-bottom: 10px;
    }

    /* Input & Select */
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid var(--line, #444);
        border-radius: 8px;
        background: var(--surface-2, #262626);
        color: var(--text-1, #fff);
        font-size: 0.95rem;
        transition: all 0.25s ease;
        box-sizing: border-box;
    }

    .form-control:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
    }

    /* Custom style cho datetime-local icon */
    input[type="datetime-local"]::-webkit-calendar-picker-indicator {
        filter: invert(1);
        cursor: pointer;
    }

    /* Error Text */
    .error-text {
        display: block;
        color: #f87171;
        font-size: 0.8rem;
        margin-top: 6px;
    }

    /* Nút bấm */
    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 35px;
    }

    .btn-submit {
        flex: 2;
        background: #6366f1;
        color: #fff;
        padding: 13px;
        border-radius: 8px;
        font-weight: 600;
        border: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-submit:hover {
        background: #4f46e5;
        transform: translateY(-1px);
        box-shadow: 0 5px 15px rgba(99, 102, 241, 0.4);
    }

    .btn-cancel {
        flex: 1;
        background: transparent;
        color: var(--text-2, #999);
        padding: 13px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        text-align: center;
        border: 1px solid var(--line, #444);
        transition: all 0.2s;
    }

    .btn-cancel:hover {
        background: rgba(255, 255, 255, 0.05);
        color: var(--text-1, #fff);
    }

    select option {
        background: #262626;
        color: #fff;
    }
</style>

<div class="showtime-container">
    <div class="showtime-card">
        <div class="showtime-card-header">
            <h2 class="showtime-card-title">📅 Thêm suất chiếu mới</h2>
        </div>
        
        <form action="{{ route('admin.showtimes.store') }}" method="POST" class="showtime-form">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Phim chiếu</label>
                <select name="movie_id" required class="form-control">
                    <option value="" disabled selected>-- Chọn bộ phim --</option>
                    @foreach($movies as $movie)
                        <option value="{{ $movie->id }}" {{ old('movie_id') == $movie->id ? 'selected' : '' }}>
                            {{ $movie->title }}
                        </option>
                    @endforeach
                </select>
                @error('movie_id')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Phòng chiếu & Chi nhánh</label>
                <select name="room_id" required class="form-control">
                    <option value="" disabled selected>-- Chọn phòng chiếu --</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                            {{ $room->name }} — ({{ $room->branch?->name ?? 'Không rõ chi nhánh' }})
                        </option>
                    @endforeach
                </select>
                @error('room_id')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Thời gian bắt đầu</label>
                <input type="datetime-local" name="start_time" required 
                       value="{{ old('start_time') }}" class="form-control">
                @error('start_time')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Giá vé cơ bản (VNĐ)</label>
                <input type="number" name="base_price" required min="0" step="1000" 
                       value="{{ old('base_price') }}" class="form-control" placeholder="VD: 75000">
                @error('base_price')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.showtimes.index') }}" class="btn-cancel">Hủy bỏ</a>
                <button type="submit" class="btn-submit">Tạo suất chiếu</button>
            </div>
        </form>
    </div>
</div>
@endsection