@extends('layouts.customer')

@section('title', 'KINETIC ROOTS - Sản phẩm')

@section('content')
<section class="shop-hero">
    <div>
        <span class="section-kicker">Cửa hàng khách hàng</span>
        <h1>Danh sách sản phẩm</h1>
        <p>Hiển thị sản phẩm đang bán, hỗ trợ tìm kiếm, lọc theo giá và lọc theo danh mục.</p>
    </div>
    <div class="shop-count">{{ $products->total() }} sản phẩm phù hợp</div>
</section>

<section class="shop-layout">
    <aside class="filter-panel">
        <div class="filter-title">
            <i class="ti ti-adjustments-horizontal"></i>
            <span>Bộ lọc sản phẩm</span>
        </div>

        <form action="{{ route('products.index') }}" method="GET">
            <label>
                Tìm kiếm
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Tên sản phẩm...">
            </label>

            <label>
                Danh mục
                <select name="category">
                    <option value="">Tất cả danh mục</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </label>

            <div class="price-row">
                <label>
                    Giá từ
                    <input type="number" name="min_price" value="{{ request('min_price') }}" min="0" step="10000" placeholder="0">
                </label>
                <label>
                    Giá đến
                    <input type="number" name="max_price" value="{{ request('max_price') }}" min="0" step="10000" placeholder="500000">
                </label>
            </div>

            <label>
                Sắp xếp
                <select name="sort">
                    <option value="">Mới nhất</option>
                    <option value="price_asc" @selected(request('sort') === 'price_asc')>Giá tăng dần</option>
                    <option value="price_desc" @selected(request('sort') === 'price_desc')>Giá giảm dần</option>
                    <option value="name_asc" @selected(request('sort') === 'name_asc')>Tên A-Z</option>
                </select>
            </label>

            <button type="submit" class="btn btn-accent">Áp dụng bộ lọc</button>
            <a href="{{ route('products.index') }}" class="reset-filter">Xóa bộ lọc</a>
        </form>
    </aside>

    <div class="shop-results">
        @if(request()->hasAny(['q', 'category', 'min_price', 'max_price', 'sort']))
            <div class="active-filter">
                <span>Đang lọc:</span>
                @if(request('q')) <b>Từ khóa "{{ request('q') }}"</b> @endif
                @if(request('min_price')) <b>Từ {{ number_format(request('min_price'), 0, ',', '.') }}đ</b> @endif
                @if(request('max_price')) <b>Đến {{ number_format(request('max_price'), 0, ',', '.') }}đ</b> @endif
            </div>
        @endif

        <div class="product-grid shop-grid">
            @forelse($products as $product)
                @include('customer.products.partials.card', ['product' => $product])
            @empty
                <div class="empty-state">
                    <i class="ti ti-search-off"></i>
                    <h3>Không tìm thấy sản phẩm</h3>
                    <p>Thử đổi từ khóa, danh mục hoặc khoảng giá để xem kết quả khác.</p>
                    <a href="{{ route('products.index') }}" class="btn btn-light">Xem tất cả</a>
                </div>
            @endforelse
        </div>

        <div class="pagination-wrap">
            {{ $products->links() }}
        </div>
    </div>
</section>
@endsection
    

