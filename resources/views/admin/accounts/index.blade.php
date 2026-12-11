@extends('layouts.admin')

@section('title', 'Quản lý tài khoản - Quản trị KINETIC ROOTS')
@section('kicker', 'Người dùng hệ thống')
@section('page_title', 'Quản lý tài khoản')

@section('content')
<section class="stat-grid account-summary">
    <article class="stat-card">
        <div><span>Tổng tài khoản</span><strong>{{ $summary['total'] }}</strong></div>
        <i class="ti ti-users-group"></i>
    </article>
    <article class="stat-card">
        <div><span>Admin</span><strong>{{ $summary['admins'] }}</strong></div>
        <i class="ti ti-shield-check"></i>
    </article>
    <article class="stat-card">
        <div><span>Khách hàng</span><strong>{{ $summary['customers'] }}</strong></div>
        <i class="ti ti-user-heart"></i>
    </article>
    <article class="stat-card warning">
        <div><span>Tài khoản bị khóa</span><strong>{{ $summary['locked'] }}</strong></div>
        <i class="ti ti-lock"></i>
    </article>
</section>

@if(session('success'))
    <div class="admin-flash success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="admin-flash error">{{ session('error') }}</div>
@endif

<section class="panel">
    <div class="panel-head account-head">
        <div>
            <span class="panel-kicker">Danh sách</span>
            <h2>Tài khoản người dùng</h2>
        </div>

        <form action="{{ route('admin.accounts.index') }}" method="GET" class="account-filter">
            <div class="search-input">
                <i class="ti ti-search"></i>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Tìm tên, email, số điện thoại...">
            </div>
            <select name="role">
                <option value="">Tất cả vai trò</option>
                <option value="Admin" @selected(request('role') === 'Admin')>Admin</option>
                <option value="KhachHang" @selected(request('role') === 'KhachHang')>Khách hàng</option>
            </select>
            <select name="status">
                <option value="">Tất cả trạng thái</option>
                <option value="active" @selected(request('status') === 'active')>Đang hoạt động</option>
                <option value="locked" @selected(request('status') === 'locked')>Bị khóa</option>
            </select>
            <button type="submit">Lọc</button>
            <a href="{{ route('admin.accounts.index') }}">Xóa lọc</a>
        </form>
    </div>

    <div class="table-wrap">
        <table class="admin-table account-table">
            <thead>
                <tr>
                    <th>Người dùng</th>
                    <th>Vai trò</th>
                    <th>Liên hệ</th>
                    <th>Đơn hàng</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($accounts as $account)
                    <tr>
                        <td>
                            <div class="user-cell">
                                <span>{{ mb_substr($account->name, 0, 1) }}</span>
                                <div>
                                    <strong>{{ $account->name }}</strong>
                                    <small>{{ $account->email }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="role-pill {{ $account->role === 'Admin' ? 'admin' : '' }}">
                                {{ $account->role === 'Admin' ? 'Admin' : 'Khách hàng' }}
                            </span>
                        </td>
                        <td>
                            <div class="contact-cell">
                                <span>{{ $account->phone_number ?? 'Chưa cập nhật' }}</span>
                                <small>{{ $account->address ?? 'Chưa có địa chỉ' }}</small>
                            </div>
                        </td>
                        <td>{{ $account->orders_count }}</td>
                        <td>
                            <span class="status-pill {{ $account->is_active ? 'active' : 'locked' }}">
                                {{ $account->is_active ? 'Đang hoạt động' : 'Bị khóa' }}
                            </span>
                        </td>
                        <td>{{ $account->created_at?->format('d/m/Y') }}</td>
                        <td>
                            <div class="row-actions">
                                <a href="{{ route('admin.accounts.show', $account) }}" title="Xem chi tiết">
                                    <i class="ti ti-eye"></i>
                                </a>
                                <a href="{{ route('admin.accounts.edit', $account) }}" title="Chỉnh sửa">
                                    <i class="ti ti-edit"></i>
                                </a>
                                <form action="{{ route('admin.accounts.toggle-status', $account) }}" method="POST" onsubmit="return confirm('Bạn chắc chắn muốn đổi trạng thái tài khoản này?')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" title="{{ $account->is_active ? 'Khóa tài khoản' : 'Mở khóa tài khoản' }}">
                                        <i class="ti {{ $account->is_active ? 'ti-lock' : 'ti-lock-open' }}"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="empty-cell">Không tìm thấy tài khoản phù hợp.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $accounts->links() }}
    </div>
</section>
@endsection
