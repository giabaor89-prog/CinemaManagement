@extends('layouts.admin')
@section('title', 'Thêm nhân viên')
@section('breadcrumb', 'Thêm nhân viên')

@section('content')
<style>
    /* Container chính */
    .staff-container {
        display: flex;
        justify-content: center;
        padding: 20px 0;
    }

    .staff-card {
        width: 100%;
        max-width: 600px;
        background: var(--surface-1, #1e1e1e); /* Sử dụng biến hệ thống hoặc màu tối */
        border-radius: 12px;
        border: 1px solid var(--line, #333);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        overflow: hidden;
    }

    /* Header */
    .staff-card-header {
        background: rgba(255, 255, 255, 0.03);
        padding: 24px 30px;
        border-bottom: 1px solid var(--line, #333);
    }

    .staff-card-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--text-1, #fff);
        margin: 0;
    }

    .staff-card-subtitle {
        font-size: 0.85rem;
        color: var(--text-2, #aaa);
        margin-top: 5px;
    }

    /* Form Body */
    .staff-form {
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

    /* Inputs & Selects */
    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid var(--line, #444);
        border-radius: 8px;
        background: var(--surface-2, #2a2a2a);
        color: var(--text-1, #fff);
        font-size: 0.95rem;
        transition: all 0.25s ease;
        box-sizing: border-box;
    }

    .form-control:focus {
        outline: none;
        border-color: #6366f1; /* Màu tím Indigo làm điểm nhấn */
        background: var(--surface-2);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
    }

    /* Error Text */
    .error-text {
        display: block;
        color: #f87171;
        font-size: 0.8rem;
        margin-top: 6px;
    }

    /* Layout 2 cột */
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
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
        text-transform: uppercase;
        letter-spacing: 0.5px;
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
        border-color: var(--text-2);
    }

    /* Select option màu đen trên Chrome */
    select option {
        background: #2a2a2a;
        color: #fff;
    }

    @media (max-width: 500px) {
        .form-row { grid-template-columns: 1fr; }
        .form-actions { flex-direction: column-reverse; }
    }
</style>

<div class="staff-container">
    <div class="staff-card">
        <div class="staff-card-header">
            <h2 class="staff-card-title">Thêm nhân viên mới</h2>
            <p class="staff-card-subtitle">Cấp tài khoản mới cho nhân sự vào hệ thống</p>
        </div>
        
        <form action="{{ route('admin.staff.store') }}" method="POST" class="staff-form">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Họ tên</label>
                <input type="text" name="name" required value="{{ old('name') }}" 
                       class="form-control" placeholder="Nhập tên nhân viên...">
                @error('name')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Email hệ thống</label>
                <input type="email" name="email" required value="{{ old('email') }}" 
                       class="form-control" placeholder="example@domain.com">
                @error('email')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-group">
                <label class="form-label">Mật khẩu ban đầu</label>
                <input type="password" name="password" required 
                       class="form-control" placeholder="••••••••">
                @error('password')<span class="error-text">{{ $message }}</span>@enderror
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Chức vụ</label>
                    <select name="role_id" required class="form-control">
                        <option value="" disabled selected>Chọn chức vụ</option>
                        @foreach($availableRoles as $role)
                            <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
                        @endforeach
                    </select>
                    @error('role_id')<span class="error-text">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Chi nhánh</label>
                    <select name="branch_id" required class="form-control">
                        <option value="" disabled selected>Chọn chi nhánh</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                        @endforeach
                    </select>
                    @error('branch_id')<span class="error-text">{{ $message }}</span>@enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.staff.index') }}" class="btn-cancel">Quay lại</a>
                <button type="submit" class="btn-submit">Xác nhận thêm</button>
            </div>
        </form>
    </div>
</div>
@endsection