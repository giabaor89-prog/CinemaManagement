@extends('layouts.admin')
@section('title', 'Chỉnh sửa chi nhánh')
@section('breadcrumb', 'Chỉnh sửa chi nhánh')

@section('content')
<div class="data-table-wrap" style="max-width:600px;">
    <div class="data-table-header">
        <span class="data-table-title">Chỉnh sửa chi nhánh</span>
    </div>
    
    <form action="{{ route('admin.branches.update', $branch->id) }}" method="POST" style="padding:24px;">
        @csrf
        @method('PATCH')
        
        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Tên chi nhánh *</label>
            <input type="text" name="name" required value="{{ old('name', $branch->name) }}" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
            @error('name')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Slug <span style="color:#999;font-weight:400;">(để trống để tự động tạo)</span></label>
            <input type="text" name="slug" value="{{ old('slug', $branch->slug) }}" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
            @error('slug')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Địa chỉ</label>
            <textarea name="address" rows="3" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);font-family:inherit;">{{ old('address', $branch->address) }}</textarea>
            @error('address')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="display:flex;gap:12px;margin-top:28px;">
            <button type="submit" class="btn btn-primary" style="flex:1;">Cập nhật</button>
            <a href="{{ route('admin.branches.index') }}" class="btn btn-secondary">Hủy</a>
        </div>
    </form>
</div>
@endsection

