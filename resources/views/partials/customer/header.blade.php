<div class="announce">
    <div class="announce-track">
        <span>Drop 06 đã lên kệ</span>
        <span>Miễn phí vận chuyển cho đơn từ 499K</span>
        <span>Đổi trả trong 7 ngày</span>
        <span>Streetwear mặc đẹp mỗi ngày</span>
    </div>
</div>

<header class="customer-header">
    <a href="{{ route('home') }}" class="brand-logo-link" aria-label="KINETIC ROOTS - Trang chủ">
        <img
            class="brand-logo"
            src="{{ asset('images/kinetic-roots-logo-dark.png') }}"
            data-logo-light="{{ asset('images/kinetic-roots-logo-dark.png') }}"
            data-logo-dark="{{ asset('images/kinetic-roots-logo-light.png') }}"
            alt="KINETIC ROOTS"
        >
    </a>

    <nav class="main-nav">
        <a href="{{ route('home') }}">Trang chủ</a>
        <a href="{{ route('products.index') }}">Sản phẩm</a>
        <a href="{{ route('products.index', ['sort' => 'price_desc']) }}">Best seller</a>
        <a href="{{ route('products.index', ['max_price' => 250000]) }}">Sale</a>
    </nav>

    <form class="header-search" action="{{ route('products.index') }}" method="GET">
        <i class="ti ti-search"></i>
        <input type="search" name="q" value="{{ request('q') }}" placeholder="Tìm áo thun, jean, áo khoác...">
    </form>

    <div class="header-actions">
        <a href="{{ route('products.index') }}" class="icon-btn" title="Cửa hàng">
            <i class="ti ti-shirt"></i>
        </a>
        <!-- <a href="#" class="icon-btn" title="Tài khoản">
            <i class="ti ti-user"></i>
        </a>
        <a href="#" class="icon-btn bag" title="Giỏ hàng">
            <i class="ti ti-shopping-bag"></i>
            <span>0</span> -->

        <a href="{{ route('profile.index') }}" class="icon-btn" title="Tài khoản">
            <i class="ti ti-user"></i>
        </a>
        <a href="{{ route('cart.index') }}" class="icon-btn bag" title="Giỏ hàng">
            <i class="ti ti-shopping-bag"></i>
            <span>
                {{ Auth::check() ? \App\Models\CartItem::where('user_id', Auth::id())->sum('quantity') : 0 }}
            </span>

        </a>

        <button type="button" class="icon-btn theme-toggle" data-theme-toggle aria-label="Bật chế độ tối" title="Bật chế độ tối" aria-pressed="false">
            <i class="ti ti-moon" aria-hidden="true"></i>
        </button>
    </div>
</header>

<div class="category-strip">
    <a href="{{ route('products.index') }}" class="hot">Tất cả sản phẩm</a>
    @isset($categories)
        @foreach($categories->take(7) as $category)
            <a href="{{ route('products.index', ['category' => $category->id]) }}">{{ $category->name }}</a>
        @endforeach
    @endisset

</div>

