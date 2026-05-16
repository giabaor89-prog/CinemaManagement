@extends('layouts.admin')
@section('title', 'Chỉnh sửa nhân viên')
@section('breadcrumb', 'Chỉnh sửa nhân viên')

@section('content')
<div class="data-table-wrap" style="max-width:600px;">
    <div class="data-table-header">
        <span class="data-table-title">Chỉnh sửa thông tin nhân viên</span>
    </div>
    
    <form action="{{ route('admin.staff.update', $user->id) }}" method="POST" style="padding:24px;">
        @csrf
        @method('PATCH')
        
        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Họ tên</label>
            <input type="text" name="name" required value="{{ old('name', $user->name) }}" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
            @error('name')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Email</label>
            <input type="email" name="email" required value="{{ old('email', $user->email) }}" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
            @error('email')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Mật khẩu <span style="color:#999;font-weight:400;">(để trống nếu không muốn đổi)</span></label>
            <input type="password" name="password" style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
            @error('password')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Chức vụ</label>
            <select name="role_id" required style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
                <option value="">-- Chọn chức vụ --</option>
                @foreach($availableRoles as $role)
                    <option value="{{ $role->id }}" {{ (int)old('role_id', $user->role_id) === (int)$role->id ? 'selected' : '' }}>{{ ucfirst($role->name) }}</option>
                @endforeach
            </select>
            @error('role_id')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="margin-bottom:20px;">
            <label style="display:block;font-weight:600;margin-bottom:8px;color:var(--text-1);">Chi nhánh</label>
            <select name="branch_id" required style="width:100%;padding:10px;border:1px solid var(--line);border-radius:4px;background:var(--surface-2);color:var(--text-1);">
                <option value="">-- Chọn chi nhánh --</option>
                @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" {{ (int)old('branch_id', $user->branch_id) === (int)$branch->id ? 'selected' : '' }}>{{ $branch->name }}</option>
                @endforeach
            </select>
            @error('branch_id')<span style="color:#ef4444;font-size:12px;">{{ $message }}</span>@enderror
        </div>

        <div style="display:flex;gap:12px;margin-top:28px;">
            <button type="submit" class="btn btn-primary" style="flex:1;">Cập nhật</button>
            <a href="{{ route('admin.staff.index') }}" class="btn btn-secondary">Hủy</a>
        </div>
    </form>
</div>
@endsection
