@extends('layouts.customer')

@section('title', 'KINETIC ROOTS - Trang chủ')

@section('content')
<section class="hero">
    <div class="hero-grid"></div>
    <div class="hero-block"></div>
    <div class="hero-content">
        <div class="eyebrow">Drop 06 / Thời trang streetwear</div>
        <h1>Đậm chất <span>cá tính</span> riêng.</h1>
        <p>Bộ sưu tập quần áo trẻ trung, dễ phối và có sẵn theo nhiều mức giá. Khách hàng có thể tìm nhanh sản phẩm theo tên, danh mục hoặc khoảng giá.</p>
        <div class="hero-actions">
            <a class="btn btn-light" href="{{ route('products.index') }}">Mua ngay</a>
            <a class="btn btn-outline" href="{{ route('products.index', ['max_price' => 300000]) }}">Sản phẩm dưới 300K</a>
        </div>
        <div class="hero-stats">
            <div><strong>{{ $featuredProducts->count() }}+</strong><span>mẫu nổi bật</span></div>
            <div><strong>{{ $categories->count() }}</strong><span>danh mục</span></div>
            <div><strong>24H</strong><span>xử lý đơn</span></div>
        </div>
    </div>
    <div class="hero-card">
        <span>Giới hạn</span>
        <strong>Street Essentials</strong>
        <p>Áo thun, sơ mi, jean, quần tây và áo khoác cho outfit hằng ngày.</p>
    </div>
</section>

<section class="section category-section">
    <div class="section-head">
        <div>
            <span class="section-kicker">Mua theo danh mục</span>
            <h2>Danh mục khách hàng</h2>
        </div>
        <a href="{{ route('products.index') }}">Xem tất cả <i class="ti ti-arrow-right"></i></a>
    </div>

    <div class="category-grid">
        @forelse($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->id]) }}" class="category-card">
                <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <h3>{{ $category->name }}</h3>
                <p>{{ $category->products_count }} sản phẩm đang bán</p>
            </a>
        @empty
            <div class="empty-box">Chưa có danh mục. Hãy chạy migrate và seed dữ liệu.</div>
        @endforelse
    </div>
</section>

<section class="drop-banner">
    <div>
        <span class="section-kicker">Chức năng báo cáo</span>
        <h2>Tìm kiếm và lọc sản phẩm</h2>
        <p>Khách hàng có thể tìm theo tên, chọn danh mục, nhập khoảng giá tối thiểu/tối đa và sắp xếp theo giá.</p>
    </div>
    <form action="{{ route('products.index') }}" method="GET" class="quick-filter">
        <input type="search" name="q" placeholder="Nhập tên sản phẩm">
        <select name="category">
            <option value="">Mọi danh mục</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
            @endforeach
        </select>
        <button type="submit">Tìm ngay</button>
    </form>
</section>

<section class="section">
    <div class="section-head">
        <div>
            <span class="section-kicker">Lựa chọn mới</span>
            <h2>Sản phẩm nổi bật</h2>
        </div>
        <a href="{{ route('products.index') }}">Vào cửa hàng <i class="ti ti-arrow-right"></i></a>
    </div>

    <div class="product-grid">
        @forelse($featuredProducts as $product)
            @include('customer.products.partials.card', ['product' => $product])
        @empty
            <div class="empty-box">Chưa có sản phẩm để hiển thị.</div>
        @endforelse
    </div>
</section>

<section class="section support-section">
    <div class="section-head">
        <div>
            <span class="section-kicker">Hỗ trợ khách hàng</span>
            <h2>Thông tin mua sắm</h2>
        </div>
    </div>

    <div class="support-grid">
        <article class="support-card" id="size-guide">
            <i class="ti ti-ruler-measure"></i>
            <h3>Hướng dẫn chọn size</h3>
            <p>Áo thun và áo khoác nên chọn đúng vai, form rộng hơn nửa size nếu thích streetwear oversize. Quần jean và quần tây nên ưu tiên vòng eo vừa, chiều dài có thể chỉnh lai.</p>
        </article>

        <article class="support-card" id="return-policy">
            <i class="ti ti-refresh"></i>
            <h3>Chính sách đổi trả</h3>
            <p>Hỗ trợ đổi trả trong 7 ngày với sản phẩm còn tem, chưa qua sử dụng và không lỗi do bảo quản. Khách hàng giữ lại hóa đơn hoặc mã đơn để đối chiếu.</p>
        </article>

        <article class="support-card" id="store-contact">
            <i class="ti ti-phone-call"></i>
            <h3>Liên hệ cửa hàng</h3>
            <p>Hotline: 0901 000 001. Email hỗ trợ: cần cập nhật trước khi triển khai. Thời gian hỗ trợ từ 8:00 đến 21:00 mỗi ngày.</p>
        </article>
    </div>
</section>

@endsection
