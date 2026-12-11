@php
    $image = optional($product->images->first())->image_url;
    $price = number_format($product->base_price, 0, ',', '.');

    $defaultSize = \App\Models\ProductSize::where('product_id', $product->id)->first();

@endphp

<article class="product-card">
    <a href="{{ route('products.show', $product->id) }}" class="product-image">
        @if($image)

            <img src="{{ $image }}" alt="{{ $product->name }}" >
        @else
            <i class="ti ti-shirt"></i>
        @endif
        <span class="badge">New</span>
        <button type="button" aria-label="Yeu thich"><i class="ti ti-heart"></i></button>
    </a>
    <div class="product-info">
        <span class="product-category">{{ $product->category?->name ?? 'San pham' }}</span>
        <h3>{{ $product->name }}</h3>
        <p>{{ \Illuminate\Support\Str::limit($product->description, 82) }}</p>
        <div class="product-bottom">
            <strong>{{ $price }}d</strong>

            <!-- <a href="#" class="mini-cart"><i class="ti ti-shopping-bag-plus"></i> Thêm</a> -->

            <!-- Chuyển đổi nút "Thêm vào giỏ hàng" tại trang Chi tiết sản phẩm / Danh sách sản phẩm -->
            @if($defaultSize)
                <form action="{{ route('cart.add') }}" method="POST" class="inline-block m-0" style="margin: 0;">
                    @csrf

                    <!-- TRUYỀN ĐÚNG ID CỦA PHÂN LOẠI SIZE ĐỂ CONTROLLER KHÔNG BỊ LỖI -->
                    <input type="hidden" name="product_size_id" value="{{ $defaultSize->id }}">
                    <input type="hidden" name="quantity" value="1">

                    <button type="submit"
                        class="bg-[#2f2418] text-[#fbf7ee] text-[11px] font-bold uppercase tracking-widest px-4 py-2.5 rounded hover:bg-[#b96535] transition shadow-sm cursor-pointer border-0 flex items-center justify-center gap-1">
                        Thêm
                    </button>
                </form>
            @else
                <!-- Trạng thái phòng hờ nếu sản phẩm trong DB chưa được cấu hình Size -->
                <button disabled
                    class="bg-[#e2d9cc] text-[#7b6d5d] text-[10px] font-bold uppercase tracking-widest px-3 py-2.5 rounded border-0 cursor-not-allowed">
                    HẾT HÀNG
                </button>
            @endif

        </div>
    </div>
</article>
