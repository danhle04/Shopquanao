@extends('layouts.customer')

@section('title', 'KINETIC ROOTS - Streetwear')

@section('content')
@php
    $heroProduct = $featuredProducts->first();
    $heroImage = $heroProduct?->images?->first()?->image_url;
@endphp

<section class="reference-hero">
    @if($heroImage)
        <div class="reference-hero-art" aria-hidden="true">
            <img src="{{ $heroImage }}" alt="">
        </div>
    @else
        <div class="reference-hero-art" aria-hidden="true"></div>
    @endif

    <div class="reference-drop-badge">
        <strong>NEW DROP</strong>
        <span>{{ $featuredProducts->count() }} sản phẩm nổi bật</span>
    </div>

    <div class="reference-hero-content">
        <div class="eyebrow">KINETIC ROOTS / STREETWEAR</div>
        <h1>NO RULES.<br><span class="outline">ONLY</span><br><span class="accent">STYLE.</span></h1>
        <div class="reference-hero-sub">Mặc chất riêng, đi chất mình</div>
        <div class="reference-hero-actions">
            <a class="btn btn-light" href="{{ route('products.index') }}">Khám phá bộ sưu tập</a>
            <a class="btn btn-outline" href="{{ route('products.index', ['sort' => 'created_desc']) }}">Hàng mới về <span aria-hidden="true">→</span></a>
        </div>
        <div class="reference-hero-stats">
            <div class="reference-hero-stat"><strong>{{ $featuredProducts->count() }}</strong><span>Mẫu nổi bật</span></div>
            <div class="reference-hero-stat"><strong>{{ $categories->count() }}</strong><span>Danh mục</span></div>
            <div class="reference-hero-stat"><strong>KR</strong><span>Streetwear Việt</span></div>
        </div>
    </div>
</section>

<div class="reference-marquee" aria-label="KINETIC ROOTS streetwear">
    <div class="reference-marquee-track" aria-hidden="true">
        @for($copy = 0; $copy < 2; $copy++)
            <span>KINETIC ROOTS <b>✦</b></span>
            <span>STREETWEAR <b>✦</b></span>
            <span>NO RULES. ONLY STYLE. <b>✦</b></span>
            <span>BUILT FOR YOUR EVERYDAY <b>✦</b></span>
        @endfor
    </div>
</div>

<section class="reference-drop">
    <div>
        <span class="drop-label">✦ Bộ sưu tập</span>
        <h2>FIND YOUR FIT</h2>
        <p>Khám phá {{ $categories->count() }} danh mục và chọn phong cách của bạn.</p>
    </div>
    <a class="btn btn-accent" href="{{ route('products.index') }}">Mua sắm ngay <span aria-hidden="true">→</span></a>
</section>

<section class="section category-section">
    <div class="section-head">
        <div>
            <span class="section-kicker">Chọn phong cách của bạn</span>
            <h2>Danh mục nổi bật</h2>
        </div>
        <a href="{{ route('products.index') }}">Tất cả sản phẩm <i class="ti ti-arrow-right"></i></a>
    </div>

    <div class="category-grid">
        @forelse($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->id]) }}" class="category-card">
                <span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <h3>{{ $category->name }}</h3>
                <p>{{ $category->products_count }} sản phẩm</p>
            </a>
        @empty
            <div class="empty-box">Danh mục đang được cập nhật.</div>
        @endforelse
    </div>
</section>

<section class="section reference-products">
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
            <div class="empty-box">Sản phẩm đang được cập nhật.</div>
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
            <p>Chọn phom vừa vặn hoặc tăng một size nếu bạn thích phong cách streetwear rộng thoải mái.</p>
        </article>
        <article class="support-card" id="return-policy">
            <i class="ti ti-refresh"></i>
            <h3>Chính sách đổi trả</h3>
            <p>Giữ lại hóa đơn hoặc mã đơn để cửa hàng hỗ trợ kiểm tra thông tin mua hàng.</p>
        </article>
        <article class="support-card" id="store-contact">
            <i class="ti ti-message-circle"></i>
            <h3>Liên hệ cửa hàng</h3>
            <p>Kênh hỗ trợ trực tuyến của KINETIC ROOTS đang được cập nhật.</p>
        </article>
    </div>
</section>
@endsection
