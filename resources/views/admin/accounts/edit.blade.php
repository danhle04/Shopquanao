@extends('layouts.admin')

@section('title', 'Chỉnh sửa tài khoản - Quản trị KINETIC ROOTS')
@section('kicker', 'Cập nhật người dùng')
@section('page_title', 'Chỉnh sửa tài khoản')

@section('content')
<section class="panel">
    <div class="panel-head">
        <div>
            <span class="panel-kicker">Biểu mẫu</span>
            <h2>{{ $user->name }}</h2>
        </div>
        <a href="{{ route('admin.accounts.index') }}" class="admin-action-link muted-link">Quay lại</a>
    </div>

    @if($errors->any())
        <div class="form-alert">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.accounts.update', $user) }}" method="POST" class="admin-form-grid">
        @csrf
        @method('PUT')

        <label>
            Họ tên
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
        </label>

        <label>
            Email
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
        </label>

        <label>
            Số điện thoại
            <input type="text" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}">
        </label>

        <label>
            Giới tính
            <select name="gender">
                <option value="">Chưa cập nhật</option>
                <option value="nam" @selected(old('gender', $user->gender) === 'nam')>Nam</option>
                <option value="nữ" @selected(old('gender', $user->gender) === 'nữ')>Nữ</option>
            </select>
        </label>

        <label>
            Tuổi
            <input type="number" name="age" value="{{ old('age', $user->age) }}" min="1" max="120">
        </label>

        <label>
            Ngày sinh
            <input type="date" name="birth_date" value="{{ old('birth_date', $user->birth_date) }}">
        </label>

        <label>
            Vai trò
            <select name="role" required>
                <option value="Admin" @selected(old('role', $user->role) === 'Admin')>Admin</option>
                <option value="KhachHang" @selected(old('role', $user->role) === 'KhachHang')>Khách hàng</option>
            </select>
        </label>

        <label>
            Trạng thái
            <select name="is_active" required>
                <option value="1" @selected((string) old('is_active', (int) $user->is_active) === '1')>Đang hoạt động</option>
                <option value="0" @selected((string) old('is_active', (int) $user->is_active) === '0')>Bị khóa</option>
            </select>
        </label>

        <label class="wide">
            Địa chỉ
            <textarea name="address" rows="4">{{ old('address', $user->address) }}</textarea>
        </label>

        <div class="form-actions wide">
            <button type="submit"><i class="ti ti-device-floppy"></i> Lưu thay đổi</button>
            <a href="{{ route('admin.accounts.show', $user) }}">Hủy</a>
        </div>
    </form>
</section>
@endsection
