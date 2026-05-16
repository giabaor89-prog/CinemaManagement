@extends('layouts.admin')
@section('title', 'Chỉnh sửa phim')
@section('breadcrumb', 'Chỉnh sửa phim')

@section('content')
<div class="data-table-wrap" style="max-width:800px;">
    <div class="data-table-header">
        <span class="data-table-title">Chỉnh sửa phim</span>
    </div>
    
    <form action="{{ route('admin.movies.update', $movie->id) }}" method="POST" style="padding:24px;">
        @csrf
        @method('PATCH')
        
        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Tên phim *</label>
            <input type="text" name="title" required value="{{ old('title', $movie->title) }}" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
            @error('title')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Tên gốc (tiếng Anh)</label>
            <input type="text" name="original_title" value="{{ old('original_title', $movie->original_title) }}" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
            @error('original_title')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Slug <span style="color:#999;font-weight:400;">(để trống để tự động tạo)</span></label>
            <input type="text" name="slug" value="{{ old('slug', $movie->slug) }}" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
            @error('slug')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
            <div>
                <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Ngày phát hành</label>
                <input type="date" name="release_date" value="{{ old('release_date', $movie->release_date?->format('Y-m-d')) }}" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
                @error('release_date')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
            </div>
            <div>
                <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Trạng thái *</label>
                <select name="status" required style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
                    <option value="">-- Chọn trạng thái --</option>
                    @foreach($statuses as $key => $label)
                        <option value="{{ $key }}" {{ old('status', $movie->status) === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('status')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
            </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
            <div>
                <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Thời lượng (phút)</label>
                <input type="number" name="duration" min="1" value="{{ old('duration', $movie->duration) }}" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
                @error('duration')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
            </div>
            <div>
                <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Phân loại tuổi</label>
                <select name="rating_age" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
                    <option value="">-- Chọn phân loại --</option>
                    @foreach($ratings as $key => $label)
                        <option value="{{ $key }}" {{ old('rating_age', $movie->rating_age) === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @error('rating_age')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
            </div>
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Điểm đánh giá (0-10)</label>
            <input type="number" name="score" min="0" max="10" step="0.1" value="{{ old('score', $movie->score) }}" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
            @error('score')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Mô tả</label>
            <textarea name="description" rows="4" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);font-family:inherit;">{{ old('description', $movie->description) }}</textarea>
            @error('description')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Thể loại</label>
            <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(150px, 1fr));gap:12px;padding:12px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);">
                @foreach($genres as $genre)
                    <label style="display:flex;align-items:center;cursor:pointer;user-select:none;">
                        <input type="checkbox" name="genres[]" value="{{ $genre->id }}" {{ in_array($genre->id, old('genres', $movie->genres->pluck('id')->toArray())) ? 'checked' : '' }} style="margin-right:8px;cursor:pointer;width:18px;height:18px;">
                        <span style="color:var(--text-1);">{{ $genre->name }}</span>
                    </label>
                @endforeach
            </div>
            @error('genres')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
            <div>
                <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Ngôn ngữ</label>
                <input type="text" name="language" value="{{ old('language', $movie->language) }}" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
                @error('language')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
            </div>
            <div>
                <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Quốc gia</label>
                <input type="text" name="country" value="{{ old('country', $movie->country) }}" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
                @error('country')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
            </div>
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Đạo diễn</label>
            <input type="text" name="director" value="{{ old('director', $movie->director) }}" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
            @error('director')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">URL Poster</label>
            <input type="url" name="poster_url" value="{{ old('poster_url', $movie->poster_url) }}" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
            @error('poster_url')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">URL Trailer</label>
            <input type="url" name="trailer_url" value="{{ old('trailer_url', $movie->trailer_url) }}" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
            @error('trailer_url')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">URL Backdrop</label>
            <input type="url" name="backdrop_url" value="{{ old('backdrop_url', $movie->backdrop_url) }}" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
            @error('backdrop_url')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="display:flex;gap:12px;margin-top:28px;">
            <button type="submit" class="btn btn-primary" style="flex:1;">Cập nhật</button>
            <a href="{{ route('admin.movies.index') }}" class="btn btn-secondary">Hủy</a>
        </div>
    </form>
</div>
@endsection

