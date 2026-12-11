@extends('layouts.customer')

@section('title', 'KINETIC ROOTS - Túi hàng của bạn')

@section('content')
    <div class="container" style="padding-top: 40px; padding-bottom: 80px;">

        <!-- Tiêu đề trang đơn giản, đậm chất KINETIC ROOTS -->
        <h1
            style="font-family: var(--font-display); font-size: 2.5rem; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 30px; color: var(--text); padding-left:40px;">
            TÚI HÀNG <span
                style="font-family: var(--font-ui); font-size: 1.2rem; color: var(--muted); font-weight: normal;">({{ count($cartItems) }}
                MẶT HÀNG)</span>
        </h1>

        @if(session('success'))
            <div
                style="padding: 12px 16px; background: #f0fdf4; border-left: 4px solid #16a34a; color: #166534; font-family: var(--font-ui); font-size: 12px; font-weight: 700; border-radius: var(--radius); margin-bottom: 24px;">
                {{ session('success') }}
            </div>
        @endif

        @if($cartItems->isEmpty())
            <!-- Trạng thái giỏ hàng trống -->
            <div
                style="text-align: center; padding: 60px 20px; background: var(--panel); border: 1px solid var(--line); border-radius: var(--radius);">
                <i class="ti ti-shopping-cart-x"
                    style="font-size: 48px; color: var(--soft); margin-bottom: 16px; display: block;"></i>
                <p style="font-family: var(--font-body); font-size: 14px; color: var(--muted); margin-bottom: 24px;">Túi hàng
                    của bạn hiện tại đang trống.</p>
                <a href="{{ route('products.index') }}" class="btn btn-accent"
                    style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px; padding: 12px 24px;">
                    TIẾP TỤC MUA SẮM <i class="ti ti-arrow-right"></i>
                </a>
            </div>
        @else
            <!-- Bố cục chính: Sử dụng Flex thay vì Grid co giãn tự do -->
            <div class="shop-layout" style="align-items: start; gap: 40px; display: flex; flex-wrap: wrap; margin-top: 0;">

                <!-- CỘT TRÁI: DANH SÁCH SẢN PHẨM TRONG GIỎ (Tự động chiếm không gian lớn còn lại) -->
                <div style="flex: 1; min-width: 320px; display: flex; flex-direction: column; gap: 16px;">
                    @foreach($cartItems as $item)
                        @php
                            $size = $item->productSize;
                            $product = $size->product;
                            $price = $product->base_price + $size->extra_price;
                            $itemImg = optional($product->images->first())->image_url;
                        @endphp

                        <!-- Khung của một item sản phẩm -->
                        <div
                            style="background: var(--panel); border: 1px solid var(--line); border-radius: var(--radius); padding: 16px; display: flex; gap: 16px; position: relative; align-items: center;">

                            <!-- Ảnh sản phẩm -->
                            <div
                                style="width: 80px; height: 100px; background: var(--panel-2); border: 1px solid var(--line-2); border-radius: 4px; overflow: hidden; flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
                                @if($itemImg)
                                    <img src="{{ Str::startsWith($itemImg, 'http') ? $itemImg : asset('storage/' . $itemImg) }}"
                                        alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <i class="ti ti-shirt" style="font-size: 24px; color: var(--soft);"></i>
                                @endif
                            </div>

                            <!-- Thông tin sản phẩm chi tiết -->
                            <div style="display: flex; flex-direction: column; flex: 1; min-width: 0; gap: 4px;">
                                <a
                                    style="text-decoration: none; font-size: 14px; font-weight: 700; color: var(--text); text-transform: uppercase; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: block;">
                                    {{ $product->name }}
                                </a>
                                <div
                                    style="font-family: var(--font-ui); font-size: 11px; color: var(--muted); display: flex; gap: 12px;">
                                    <span>SIZE: <strong style="color: var(--text)">{{ $size->name }}</strong></span>
                                    <span>ĐƠN GIÁ: <strong
                                            style="color: var(--text)">{{ number_format($price / 1000, 0, ',', '.') }}K</strong></span>
                                </div>

                                <!-- Cụm tăng giảm số lượng thô mộc -->
                                <form action="{{ route('cart.update', $item->id) }}" method="POST"
                                    style="margin: 6px 0 0 0; display: flex; align-items: center; gap: 2px;">
                                    @csrf
                                    @method('PUT')

                                    <button type="submit" name="quantity" value="{{ $item->quantity - 1 }}" {{ $item->quantity <= 1 ? 'disabled' : '' }}
                                        style="width: 28px; height: 28px; background: var(--panel-2); border: 1px solid var(--line-2); color: var(--text); font-weight: bold; cursor: pointer; display: flex; align-items: center; justify-content: center; border-radius: 4px 0 0 4px;">-</button>

                                    <input type="text" value="{{ $item->quantity }}" readonly
                                        style="width: 36px; height: 28px; background: var(--bg); border-top: 1px solid var(--line-2); border-bottom: 1px solid var(--line-2); border-left: none; border-right: none; text-align: center; font-family: var(--font-ui); font-size: 12px; font-weight: 700; color: var(--text);">

                                    <button type="submit" name="quantity" value="{{ $item->quantity + 1 }}" {{ $item->quantity >= $size->stock_quantity ? 'disabled' : '' }}
                                        style="width: 28px; height: 28px; background: var(--panel-2); border: 1px solid var(--line-2); color: var(--text); font-weight: bold; cursor: pointer; display: flex; align-items: center; justify-content: center; border-radius: 0 4px 4px 0;">+</button>
                                </form>
                            </div>

                            <!-- Thành tiền của sản phẩm & Nút xóa bên phải -->
                            <div
                                style="display: flex; flex-direction: column; align-items: flex-end; justify-content: space-between; height: 100px; min-width: 80px;">
                                <!-- Nút xóa (Thùng rác) -->
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST" style="margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        style="background: none; border: none; color: var(--soft); cursor: pointer; padding: 4px; transition: color 0.2s;"
                                        onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='var(--soft)'">
                                        <i class="ti ti-trash" style="font-size: 18px;"></i>
                                    </button>
                                </form>

                                <!-- Tổng giá trị của item -->
                                <div style="font-family: var(--font-ui); font-size: 14px; font-weight: 700; color: var(--text);">
                                    {{ number_format(($price * $item->quantity) / 1000, 0, ',', '.') }}K
                                </div>
                            </div>

                        </div>
                    @endforeach
                </div>

                <!-- CỘT PHẢI: KHỐI TẠM TÍNH HÓA ĐƠN (Đã khống chế max-width 380px cân đối) -->
                <aside class="filter-panel cart-sidebar"
                    style="display: flex; flex-direction: column; padding: 24px; gap: 20px; background: var(--panel); border: 1px solid var(--line); border-radius: var(--radius);">
                    <div
                        style="font-family: var(--font-display); font-size: 1.5rem; color: var(--text); border-bottom: 1px solid var(--line); padding-bottom: 10px; text-transform: uppercase; letter-spacing: 0.02em;">
                        TÓM TẮT ĐƠN HÀNG
                    </div>

                    @php
                        $totalCartPrice = $cartItems->sum(function ($item) {
                            return ($item->productSize->product->base_price + $item->productSize->extra_price) * $item->quantity;
                        });
                    @endphp

                    <!-- Chi tiết dòng tiền -->
                    <div
                        style="display: flex; flex-direction: column; gap: 12px; font-size: 12px; font-family: var(--font-body);">
                        <div style="display: flex; justify-content: space-between; color: var(--muted);">
                            <span>Tạm tính hàng hóa</span>
                            <span style="font-family: var(--font-ui); color: var(--text); font-weight: 700;">
                                {{ number_format($totalCartPrice / 1000, 0, ',', '.') }}K
                            </span>
                        </div>
                        <div style="display: flex; justify-content: space-between; color: var(--muted);">
                            <span>Giao hàng toàn quốc</span>
                            <span
                                style="font-family: var(--font-ui); color: var(--text); font-weight: 500; font-size: 11px;">Tính
                                khi thanh toán</span>
                        </div>

                        <!-- Tổng thanh toán dự kiến -->
                        <div
                            style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--line); padding-top: 16px; margin-top: 8px;">
                            <span
                                style="font-family: var(--font-ui); font-size: 11px; font-weight: 700; color: var(--text);">TỔNG
                                CỘNG TẠM:</span>
                            <span
                                style="font-family: var(--font-display); font-size: 1.8rem; color: var(--accent); font-weight: 900;">
                                {{ number_format($totalCartPrice, 0, ',', '.') }}₫
                            </span>
                        </div>
                    </div>

                    <!-- Nút điều hướng tiến hành Đặt hàng -->
                    <a href="{{ route('checkout.index') }}" class="btn btn-accent"
                        style="text-decoration: none; font-family: var(--font-ui); font-size: 11px; font-weight: 700; letter-spacing: 0.05em; padding: 14px; display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 10px; text-transform: uppercase;">
                        TIẾN HÀNH THANH TOÁN <i class="ti ti-credit-card"></i>
                    </a>

                    <a href="{{ route('products.index') }}"
                        style="text-decoration: none; font-family: var(--font-ui); font-size: 11px; font-weight: 700; color: var(--muted); text-align: center; text-transform: uppercase; letter-spacing: 0.05em; padding: 4px 0; display: block;"
                        onmouseover="this.style.color='var(--text)'" onmouseout="this.style.color='var(--muted)'">
                        <i class="ti ti-arrow-left"></i> Tiếp tục mua sản phẩm khác
                    </a>
                </aside>

            </div>
        @endif
    </div>


    <style>
        @media (min-width: 992px) {
            .cart-sidebar {
                width: 380px !important;
                flex-shrink: 0;
            }
        }

        @media (max-width: 991px) {
            .cart-sidebar {
                width: 100% !important;
            }
        }
    </style>
@endsection