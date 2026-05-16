@extends('layouts.admin')
@section('title', 'Thêm phim')
@section('breadcrumb', 'Thêm phim')

@section('content')
<style>
    /* Tổng thể container */
    .movie-container {
        display: flex;
        justify-content: center;
        padding: 20px 0;
        font-family: 'Inter', sans-serif;
    }

    .movie-card {
        width: 100%;
        max-width: 850px;
        background: var(--surface-1, #1a1a1a);
        border-radius: 16px;
        border: 1px solid var(--line, #333);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        overflow: hidden;
    }

    /* Header */
    .movie-header {
        background: rgba(255, 255, 255, 0.02);
        padding: 24px 32px;
        border-bottom: 1px solid var(--line, #333);
    }

    .movie-title {
        font-size: 1.5rem;
        font-weight: 700;
        color: var(--text-1, #fff);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Form Body */
    .movie-form {
        padding: 32px;
    }

    .form-section-title {
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #6366f1;
        margin: 24px 0 16px 0;
        font-weight: 700;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-section-title:first-child { margin-top: 0; }

    .form-group {
        margin-bottom: 20px;
    }

    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-1, #eee);
        margin-bottom: 8px;
    }

    /* Input & Select */
    .form-control {
        width: 100%;
        padding: 12px 16px;
        border: 1px solid var(--line, #444);
        border-radius: 8px;
        background: var(--surface-2, #262626);
        color: var(--text-1, #fff);
        font-size: 0.95rem;
        transition: all 0.2s ease;
        box-sizing: border-box;
    }

    .form-control:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
    }

    /* Textarea */
    textarea.form-control {
        resize: vertical;
        min-height: 100px;
        line-height: 1.5;
    }

    /* Grid Layout */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
    }

    .form-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
    }

    /* Genre Checkbox Group */
    .genre-selector {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
        gap: 10px;
        padding: 16px;
        background: var(--surface-2, #262626);
        border: 1px solid var(--line, #444);
        border-radius: 8px;
        max-height: 200px;
        overflow-y: auto;
    }

    .genre-item {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        padding: 4px;
        border-radius: 4px;
        transition: background 0.2s;
    }

    .genre-item:hover {
        background: rgba(255,255,255,0.05);
    }

    .genre-item input[type="checkbox"] {
        width: 18px;
        height: 18px;
        accent-color: #6366f1;
        cursor: pointer;
    }

    .genre-item span {
        color: var(--text-2, #ccc);
        font-size: 0.9rem;
    }

    /* Nút bấm */
    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 16px;
        margin-top: 40px;
        padding-top: 24px;
        border-top: 1px solid var(--line, #333);
    }

    .btn-save {
        background: #6366f1;
        color: white;
        padding: 12px 32px;
        border-radius: 8px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-save:hover {
        background: #4f46e5;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(99, 102, 241, 0.3);
    }

    .btn-back {
        background: transparent;
        color: var(--text-2, #999);
        padding: 12px 24px;
        border-radius: 8px;
        border: 1px solid var(--line, #444);
        text-decoration: none;
        font-weight: 600;
        transition: all 0.2s;
    }

    .btn-back:hover {
        background: rgba(255,255,255,0.05);
        color: var(--text-1, #fff);
    }

    .error-msg {
        color: #f87171;
        font-size: 0.75rem;
        margin-top: 6px;
        display: block;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .form-grid, .form-grid-3 { grid-template-columns: 1fr; }
        .movie-card { margin: 10px; }
    }
</style>

<div class="movie-container">
    <div class="movie-card">
        <div class="movie-header">
            <h2 class="movie-title"> Thêm phim mới</h2>
        </div>

        <form action="{{ route('admin.movies.store') }}" method="POST" class="movie-form">
            @csrf

            <!-- THÔNG TIN CHÍNH -->
            <div class="form-section-title">Thông tin cơ bản</div>
            
            <div class="form-group">
                <label class="form-label">Tên phim *</label>
                <input type="text" name="title" required value="{{ old('title') }}" 
                       class="form-control" placeholder="Nhập tên phim tiếng Việt">
                @error('title')<span class="error-msg">{{ $message }}</span>@enderror
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Tên gốc (Tiếng Anh)</label>
                    <input type="text" name="original_title" value="{{ old('original_title') }}" 
                           class="form-control" placeholder="Original title">
                    @error('original_title')<span class="error-msg">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Slug (URL)</label>
                    <input type="text" name="slug" value="{{ old('slug') }}" 
                           class="form-control" placeholder="ten-phim-tu-dong">
                    @error('slug')<span class="error-msg">{{ $message }}</span>@enderror
                </div>
            </div>

            <!-- THÔNG TIN CHI TIẾT -->
            <div class="form-section-title">Chi tiết sản xuất</div>
            
            <div class="form-grid-3">
                <div class="form-group">
                    <label class="form-label">Ngày phát hành</label>
                    <input type="date" name="release_date" value="{{ old('release_date') }}" class="form-control">
                    @error('release_date')<span class="error-msg">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Trạng thái *</label>
                    <select name="status" required class="form-control">
                        <option value="">-- Chọn --</option>
                        @foreach($statuses as $key => $label)
                            <option value="{{ $key }}" {{ old('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('status')<span class="error-msg">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Thời lượng (Phút)</label>
                    <input type="number" name="duration" min="1" value="{{ old('duration') }}" class="form-control" placeholder="120">
                    @error('duration')<span class="error-msg">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-grid-3">
                <div class="form-group">
                    <label class="form-label">Phân loại tuổi</label>
                    <select name="rating_age" class="form-control">
                        <option value="">-- Chọn --</option>
                        @foreach($ratings as $key => $label)
                            <option value="{{ $key }}" {{ old('rating_age') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Điểm số (0-10)</label>
                    <input type="number" name="score" min="0" max="10" step="0.1" value="{{ old('score') }}" class="form-control" placeholder="8.5">
                </div>
                <div class="form-group">
                    <label class="form-label">Quốc gia</label>
                    <input type="text" name="country" value="{{ old('country') }}" class="form-control" placeholder="Việt Nam, Mỹ...">
                </div>
            </div>

            <!-- THỂ LOẠI -->
            <div class="form-group">
                <label class="form-label">Thể loại phim</label>
                <div class="genre-selector">
                    @foreach($genres as $genre)
                        <label class="genre-item">
                            <input type="checkbox" name="genres[]" value="{{ $genre->id }}" 
                                   {{ in_array($genre->id, old('genres', [])) ? 'checked' : '' }}>
                            <span>{{ $genre->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('genres')<span class="error-msg">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Mô tả phim</label>
                <textarea name="description" rows="4" class="form-control" placeholder="Tóm tắt nội dung phim...">{{ old('description') }}</textarea>
            </div>

            <!-- MEDIA & LINKS -->
            <div class="form-section-title">Hình ảnh & Trailer</div>
            
            <div class="form-group">
                <label class="form-label">URL Poster</label>
                <input type="url" name="poster_url" value="{{ old('poster_url') }}" class="form-control" placeholder="https://...">
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">URL Trailer (Youtube)</label>
                    <input type="url" name="trailer_url" value="{{ old('trailer_url') }}" class="form-control" placeholder="https://youtube.com/...">
                </div>
                <div class="form-group">
                    <label class="form-label">URL Backdrop</label>
                    <input type="url" name="backdrop_url" value="{{ old('backdrop_url') }}" class="form-control" placeholder="https://...">
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.movies.index') }}" class="btn-back">Hủy bỏ</a>
                <button type="submit" class="btn-save">Lưu phim mới</button>
            </div>
        </form>
    </div>
</div>
@endsection