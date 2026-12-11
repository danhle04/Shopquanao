@extends('layouts.customer')

@section('title', 'KINETIC ROOTS - ' . $product->name)

@section('content')
<div class="container" style="max-width: 1200px; margin: 40px auto; padding: 0 20px; font-family: var(--font-ui, sans-serif);">

    <!-- Nút quay lại danh sách -->
    <a href="{{ route('products.index') }}" style="display: inline-flex; align-items: center; gap: 8px; color: var(--text); text-decoration: none; font-size: 14px; margin-bottom: 24px;">
        <i class="ti ti-arrow-left"></i> Quay lại cửa hàng
    </a>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 40px;">

        <!-- CỘT BÊN TRÁI: HÌNH ẢNH SẢN PHẨM -->
        <div>
            <div style="background: var(--panel-2, #f5f5f5); border: 1px solid var(--line-2, #ddd); border-radius: 8px; overflow: hidden; display: flex; align-items: center; justify-content: center; min-height: 450px;">
                @if($product->images->isNotEmpty())
                    <img src="{{ $product->images->first()->image_url }}" alt="{{ $product->name }}" style="width: 100%; height: auto; object-fit: cover;">
                @else
                    <i class="ti ti-shirt" style="font-size: 80px; color: #ccc;"></i>
                @endif
            </div>

            <!-- Danh sách ảnh phụ nếu có -->
            @if($product->images->count() > 1)
                <div style="display: flex; gap: 10px; margin-top: 15px;">
                    @foreach($product->images as $img)
                        <div style="width: 80px; height: 80px; border: 1px solid var(--line-2, #ddd); border-radius: 4px; overflow: hidden; cursor: pointer;">
                            <img src="{{ $img->image_url }}" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- CỘT BÊN PHẢI: THÔNG TIN SẢN PHẨM & ĐẶT HÀNG -->
        <div>
            <span style="font-size: 13px; color: var(--text-muted, #777); uppercase tracking-wider;">
                {{ $product->category?->name ?? 'Sản phẩm' }}
            </span>
            <h1 style="font-size: 32px; margin: 8px 0 16px; color: var(--text, #222);">{{ $product->name }}</h1>

            <div style="font-size: 24px; font-weight: bold; color: #b96535; margin-bottom: 24px;">
                {{ number_format($product->base_price, 0, ',', '.') }}đ
            </div>

            <div style="border-top: 1px solid var(--line-2, #ddd); padding-top: 20px; margin-bottom: 24px;">
                <h3 style="font-size: 16px; margin-bottom: 10px;">Mô tả sản phẩm</h3>
                <p style="color: #555; line-height: 1.6; font-size: 14px; white-space: pre-line;">
                    {{ $product->description }}
                </p>
            </div>

            <!-- FORM THÊM VÀO GIỎ HÀNG -->
            @if($product->sizes->isNotEmpty())
                <form action="{{ route('cart.add') }}" method="POST">
                    @csrf

                    <!-- 1. Chọn Size -->
                    <div style="margin-bottom: 24px;">
                        <h3 style="font-size: 14px; font-weight: 600; margin-bottom: 10px; uppercase">Chọn Kích Cỡ:</h3>
                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                            @foreach($product->sizes as $index => $size)
                                <label style="cursor: pointer;">
                                    <input type="radio" name="product_size_id" value="{{ $size->id }}" {{ $index == 0 ? 'checked' : '' }} style="display: none;" class="size-radio">
                                    <span class="size-box" style="display: inline-block; padding: 8px 16px; border: 1px solid var(--line-2, #ddd); border-radius: 4px; font-size: 14px; font-weight: bold; min-width: 45px; text-align: center; transition: all 0.2s;">
                                        {{ $size->name }} <small style="font-size: 10px; font-weight: normal; block">(Còn {{ $size->stock_quantity }})</small>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <!-- 2. Chọn Số Lượng -->
                    <div style="margin-bottom: 30px;">
                        <h3 style="font-size: 14px; font-weight: 600; margin-bottom: 10px;">Số lượng:</h3>
                        <div style="display: flex; align-items: center; gap: 2px;">
                            <button type="button" onclick="changeQty(-1)" style="width: 32px; height: 32px; background: var(--panel-2, #eee); border: 1px solid var(--line-2, #ddd); cursor: pointer; border-radius: 4px 0 0 4px; font-weight: bold;">-</button>

                            <input type="text" id="quantity_input" name="quantity" value="1" readonly style="width: 45px; height: 32px; text-align: center; border-top: 1px solid var(--line-2, #ddd); border-bottom: 1px solid var(--line-2, #ddd); border-left: none; border-right: none; font-weight: bold; font-size: 14px;">

                            <button type="button" onclick="changeQty(1)" style="width: 32px; height: 32px; background: var(--panel-2, #eee); border: 1px solid var(--line-2, #ddd); cursor: pointer; border-radius: 0 4px 4px 0; font-weight: bold;">+</button>
                        </div>
                    </div>

                    <!-- 3. Nút hành động -->
                    <button type="submit" style="width: 100%; max-width: 300px; background: #2f2418; color: #fbf7ee; border: none; padding: 14px; font-size: 14px; font-weight: bold; text-transform: uppercase; letter-spacing: 1px; border-radius: 4px; cursor: pointer; transition: background 0.2s;">
                        <i class="ti ti-shopping-bag-plus"></i> Thêm vào giỏ hàng
                    </button>
                </form>
            @else
                <button disabled style="width: 100%; max-width: 300px; background: #e2d9cc; color: #7b6d5d; border: none; padding: 14px; font-size: 14px; font-weight: bold; border-radius: 4px; cursor: not-allowed;">
                    HẾT HÀNG / CHƯA PHÂN LOẠI
                </button>
            @endif

        </div>
    </div>
</div>

<!-- Thêm tí CSS inline style cho radio chọn size hoạt động mượt mà hơn -->
<style>
    .size-radio:checked + .size-box {
        background: #2f2418 !important;
        color: #fbf7ee !important;
        border-color: #2f2418 !important;
    }
</style>

<!-- Script tăng giảm số lượng ở Front-end trước khi submit -->
<script>
    function changeQty(amount) {
        var input = document.getElementById('quantity_input');
        var currentVal = parseInt(input.value);
        if (!isNaN(currentVal)) {
            var newVal = currentVal + amount;
            if (newVal >= 1) { // Đảm bảo số lượng tối thiểu là 1
                input.value = newVal;
            }
        }
    }
</script>
@endsection
