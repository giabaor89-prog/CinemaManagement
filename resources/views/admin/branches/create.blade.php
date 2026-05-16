@extends('layouts.admin')
@section('title', 'Thêm chi nhánh')
@section('breadcrumb', 'Thêm chi nhánh')

@section('content')
<style>
    /* Container chính để căn giữa form */
    .branch-container {
        display: flex;
        justify-content: center;
        padding: 20px 0;
        font-family: 'Inter', sans-serif;
    }

    .branch-card {
        width: 100%;
        max-width: 600px;
        background: var(--surface-1, #1a1a1a);
        border-radius: 12px;
        border: 1px solid var(--line, #333);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.4);
        overflow: hidden;
    }

    /* Header của Form */
    .branch-card-header {
        background: rgba(255, 255, 255, 0.02);
        padding: 24px 30px;
        border-bottom: 1px solid var(--line, #333);
    }

    .branch-card-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-1, #fff);
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    /* Body */
    .branch-form {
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

    .form-label span {
        color: var(--text-2, #888);
        font-weight: 400;
        font-size: 0.8rem;
    }

    /* Input & Textarea */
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
        font-family: inherit;
    }

    .form-control:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    /* Error Message */
    .error-text {
        display: block;
        color: #f87171;
        font-size: 0.8rem;
        margin-top: 6px;
    }

    /* Actions Buttons */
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
</style>

<div class="branch-container">
    <div class="branch-card">
        <div class="branch-card-header">
            <h2 class="branch-card-title">🏢 Thêm chi nhánh mới</h2>
        </div>
        
        <form action="{{ route('admin.branches.store') }}" method="POST" class="branch-form">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Tên chi nhánh *</label>
                <input type="text" name="name" required value="{{ old('name') }}" 
                       class="form-control" placeholder="VD: Rạp Kim Đồng - Quận 1">
                @error('name')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Slug <span>(Để trống nếu muốn tự động tạo)</span></label>
                <input type="text" name="slug" value="{{ old('slug') }}" 
                       class="form-control" placeholder="rap-kim-dong-q1">
                @error('slug')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Địa chỉ chi nhánh</label>
                <textarea name="address" rows="3" class="form-control" 
                          placeholder="Nhập địa chỉ đầy đủ của chi nhánh...">{{ old('address') }}</textarea>
                @error('address')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.branches.index') }}" class="btn-cancel">Quay lại</a>
                <button type="submit" class="btn-submit">Lưu chi nhánh</button>
            </div>
        </form>
    </div>
</div>
@endsection