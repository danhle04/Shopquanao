@extends('layouts.admin')

@section('title', 'Chi tiết tài khoản - Quản trị KINETIC ROOTS')
@section('kicker', 'Thông tin người dùng')
@section('page_title', 'Chi tiết tài khoản')

@section('content')
<section class="panel">
    <div class="panel-head">
        <div>
            <span class="panel-kicker">Hồ sơ</span>
            <h2>{{ $user->name }}</h2>
        </div>
        <div class="detail-actions">
            <a href="{{ route('admin.accounts.edit', $user) }}" class="admin-action-link"><i class="ti ti-edit"></i> Chỉnh sửa</a>
            <a href="{{ route('admin.accounts.index') }}" class="admin-action-link muted-link">Quay lại</a>
        </div>
    </div>

    <div class="account-detail-grid">
        <div><span>Email</span><strong>{{ $user->email }}</strong></div>
        <div><span>Vai trò</span><strong>{{ $user->role === 'Admin' ? 'Admin' : 'Khách hàng' }}</strong></div>
        <div><span>Trạng thái</span><strong>{{ $user->is_active ? 'Đang hoạt động' : 'Bị khóa' }}</strong></div>
        <div><span>Số điện thoại</span><strong>{{ $user->phone_number ?? 'Chưa cập nhật' }}</strong></div>
        <div><span>Giới tính</span><strong>{{ $user->gender ?? 'Chưa cập nhật' }}</strong></div>
        <div><span>Tuổi</span><strong>{{ $user->age ?? 'Chưa cập nhật' }}</strong></div>
        <div><span>Ngày sinh</span><strong>{{ $user->birth_date ?? 'Chưa cập nhật' }}</strong></div>
        <div><span>Số đơn hàng</span><strong>{{ $user->orders_count }}</strong></div>
        <div class="wide"><span>Địa chỉ</span><strong>{{ $user->address ?? 'Chưa cập nhật' }}</strong></div>
    </div>
</section>

<section class="panel">
    <div class="panel-head">
        <div>
            <span class="panel-kicker">Đơn hàng</span>
            <h2>Đơn hàng gần đây</h2>
        </div>
    </div>

    <div class="table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Mã</th>
                    <th>Tổng tiền</th>
                    <th>Giao hàng</th>
                    <th>Thanh toán</th>
                    <th>Ngày tạo</th>
                </tr>
            </thead>
            <tbody>
                @forelse($latestOrders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>
                        <td>{{ number_format($order->total_amount, 0, ',', '.') }}đ</td>
                        <td><span class="pill">{{ $order->delivery_status }}</span></td>
                        <td>{{ $order->payment_status }}</td>
                        <td>{{ $order->created_at?->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-cell">Tài khoản này chưa có đơn hàng.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
