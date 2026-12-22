<aside class="admin-sidebar" style="display: flex; flex-direction: column; min-height: 100vh;">
    <a href="{{ route('admin.dashboard') }}" class="admin-brand">KINETIC ROOTS<span>ADMIN</span></a>

    <nav class="admin-nav">
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="ti ti-chart-bar"></i>
            <span>Thống kê</span>
        </a>
        <a href="{{ route('admin.accounts.index') }}" class="{{ request()->routeIs('admin.accounts.*') ? 'active' : '' }}">
            <i class="ti ti-users"></i>
            <span>Quản lý tài khoản</span>
        </a>
        <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">
            <i class="ti ti-package"></i>
            <span>Quản lý đơn hàng</span>
        </a>

        <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">
            <i class="ti ti-shirt"></i>
            <span>Quản lý sản phẩm</span>
        </a>
        
        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
            <i class="ti ti-tags"></i>
            <span>Quản lý danh mục</span>
        </a>
        <a href="{{ route('admin.promotions.index') }}" class="{{ request()->routeIs('admin.promotions.*') ? 'active' : '' }}">
            <i class="ti ti-discount-2"></i>
            <span>Mã khuyến mãi</span>
        </a>
    </nav>

    <a href="{{ route('logout') }}" style="display: flex; align-items: center; gap: 10px; margin-top: auto; padding: 18px 30px; color: #e63946; font-family: var(--font-ui); font-size: 13px; font-weight: 700; text-transform: uppercase; border-top: 1px solid var(--line); text-decoration: none; transition: background 0.2s;" onmouseover="this.style.background='rgba(230, 57, 70, 0.08)'" onmouseout="this.style.background='transparent'">
        <i class="ti ti-logout" style="font-size: 18px;"></i>
        <span>Đăng xuất</span>
    </a>
</aside>
