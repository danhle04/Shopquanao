@extends('layouts.customer')

@section('content')
<div style="width: 100%; min-height: 80vh; background: var(--bg); display: flex; flex-direction: column;">

    <!-- THANH ĐIỀU HƯỚNG PHỤ: QUAY LẠI TÀI KHOẢN -->
    <div style="max-width: 1200px; width: 100%; margin: 24px auto 0 auto; padding: 0 24px;">
        <a href="{{ route('customer.orders.index') }}" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-family: var(--font-ui); font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.05em; transition: color 0.2s;" onmouseover="this.style.color='var(--text)'" onmouseout="this.style.color='var(--muted)'">
            <i class="ti ti-arrow-left" style="font-size: 14px;"></i> QUAY LẠI ĐƠN HÀNG
        </a>
    </div>

    <!-- KHU VỰC CHÍNH: CHIA LƯỚI 2 CỘT (DANH SÁCH MẶT HÀNG & THÔNG TIN GIAO NHẬN) -->
    <div class="shop-layout" style="max-width: 1200px; width: 100%; margin: 20px auto 60px auto; padding: 0 24px; display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 32px; align-items: start;">

        <!-- CỘT TRÁI (CHIẾM DIỆN TÍCH LỚN): CHI TIẾT SẢN PHẨM & DÒNG TIỀN -->
        <div style="display: flex; flex-direction: column; gap: 24px;">

            <!-- Header Tiêu đề đơn hàng & Tag trạng thái -->
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; border-bottom: 1px solid var(--line); padding-bottom: 16px;">
                <div>
                    <h1 style="font-family: var(--font-display); font-size: 1.75rem; font-weight: 900; color: var(--text); margin: 0; text-transform: uppercase; letter-spacing: 0.02em;">
                        CHI TIẾT ĐƠN HÀNG #RS-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                    </h1>
                    <p style="font-family: var(--font-ui); font-size: 11px; color: var(--muted); margin: 4px 0 0 0;">
                        Ngày đặt hàng: {{ $order->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>

                <div>
                    @if($order->delivery_status === 'ChoXuLy')
                        <span style="padding: 4px 10px; border-radius: 4px; font-family: var(--font-ui); font-size: 9px; font-weight: 700; letter-spacing: 0.05em; background: #fffbeb; border: 1px solid #fde68a; color: #b45309; text-transform: uppercase;">CHỜ XỬ LÝ</span>
                    @elseif($order->delivery_status === 'DangXuLy')
                        <span style="padding: 4px 10px; border-radius: 4px; font-family: var(--font-ui); font-size: 9px; font-weight: 700; letter-spacing: 0.05em; background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; text-transform: uppercase;">ĐANG XỬ LÝ</span>
                    @elseif($order->delivery_status === 'DangGiao')
                        <span style="padding: 4px 10px; border-radius: 4px; font-family: var(--font-ui); font-size: 9px; font-weight: 700; letter-spacing: 0.05em; background: #f0f5ff; border: 1px solid #c7d2fe; color: #4338ca; text-transform: uppercase;">ĐANG GIAO HÀNG</span>
                    @elseif($order->delivery_status === 'DaGiao')
                        <span style="padding: 4px 10px; border-radius: 4px; font-family: var(--font-ui); font-size: 9px; font-weight: 700; letter-spacing: 0.05em; background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; text-transform: uppercase;">Đmap ĐÃ GIAO</span>
                    @else
                        <span style="padding: 4px 10px; border-radius: 4px; font-family: var(--font-ui); font-size: 9px; font-weight: 700; letter-spacing: 0.05em; background: var(--panel-2); border: 1px solid var(--line-2); color: var(--muted); text-transform: uppercase;">ĐÃ HỦY</span>
                    @endif
                </div>
            </div>

            <!-- Khung danh sách sản phẩm lặp -->
            <div style="border: 1px solid var(--line); border-radius: var(--radius); background: var(--panel); overflow: hidden;">
                <div style="padding: 12px 18px; background: var(--panel-2); border-bottom: 1px solid var(--line); font-family: var(--font-ui); font-size: 10px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.05em;">
                    SẢN PHẨM ĐÃ ĐẶT ({{ $order->items->count() }})
                </div>

                <!-- Danh sách hàng hóa -->
                <div style="display: flex; flex-direction: column;">
                    @foreach($order->items as $item)
                        @php
                            $product = $item->productSize->product;
                            // Đồng bộ cách lấy ảnh thô mộc an toàn giống product-card của bạn
                            $itemImg = optional($product->images->first())->image_url;
                        @endphp
                        <div style="padding: 16px 18px; display: flex; gap: 16px; align-items: center; border-bottom: 1px solid var(--line-2);">

                            <!-- Khung ảnh sản phẩm đã sửa lỗi đường dẫn hiển thị -->
                            <div style="width: 52px; height: 68px; background: var(--panel-2); border: 1px solid var(--line-2); border-radius: 4px; overflow: hidden; flex-shrink: 0; display: flex; align-items: center; justify-content: center;">
                                @if($itemImg)
                                    <img src="{{ (Str::startsWith($itemImg, ['http://', 'https://']) || Str::contains($itemImg, 'storage/')) ? $itemImg : asset('storage/' . $itemImg) }}"
                                         alt="{{ $product->name }}"
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                @else
                                    <i class="ti ti-shirt" style="font-size: 20px; color: var(--soft);"></i>
                                @endif
                            </div>

                            <!-- Thông tin sản phẩm -->
                            <div style="flex: 1; min-width: 0;">
                                <h4 style="font-family: var(--font-ui); font-size: 13px; font-weight: 700; color: var(--text); text-transform: uppercase; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                    {{ $product->name }}
                                </h4>
                                <p style="font-family: var(--font-body); font-size: 11px; color: var(--muted); margin: 4px 0 0 0; text-transform: uppercase;">
                                    SIZE: <span style="color: var(--text); font-weight: 700;">{{ $item->productSize->name }}</span>
                                </p>
                                <p style="font-family: var(--font-body); font-size: 11px; color: var(--muted); margin: 2px 0 0 0;">
                                    SỐ LƯỢNG: <span style="color: var(--text); font-weight: 700;">{{ $item->quantity }}</span>
                                </p>
                            </div>

                            <!-- Thành tiền dòng sản phẩm -->
                            <div style="font-family: var(--font-ui); font-size: 13px; font-weight: 700; color: var(--text); flex-shrink: 0; text-align: right;">
                                {{ number_format(($item->price * $item->quantity) / 1000, 0, ',', '.') }}K
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Khối dòng tiền hóa đơn chi tiết bên dưới -->
                <div style="padding: 18px; background: var(--panel-2); display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 20px; border-top: 1px solid var(--line);">
                    <div style="font-family: var(--font-body); font-size: 11px; color: var(--muted); display: flex; flex-direction: column; justify-content: center; gap: 6px;">
                        <div>PHƯƠNG THỨC THANH TOÁN: <span style="color: var(--text); font-weight: 700; text-transform: uppercase;">{{ $order->payment_method }}</span></div>
                        <div>TRẠNG THÁI THANH TOÁN:
                            <span style="font-weight: 700; color: {{ $order->payment_status === 'Đã thanh toán' ? '#10b981' : '#ef4444' }};">
                                {{ $order->payment_status }}
                            </span>
                        </div>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 10px; font-family: var(--font-ui); font-size: 11px;">
                        <div style="display: flex; justify-content: space-between; color: var(--muted);">
                            <span>Tạm tính tiền hàng</span>
                            <span style="color: var(--text); font-weight: 600;">{{ number_format($order->subtotal / 1000, 0, ',', '.') }}K</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; color: var(--muted);">
                            <span>Phí vận chuyển</span>
                            <span style="color: var(--text); font-weight: 600;">+{{ number_format(($order->shipping_fee ?? 0) / 1000, 0, ',', '.') }}K</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; color: var(--muted);">
                            <span>Khấu trừ giảm giá{{ $order->promotion_code ? ' (' . $order->promotion_code . ')' : '' }}</span>
                            <span style="color: var(--text); font-weight: 600;">-{{ number_format(($order->discount_amount ?? 0) / 1000, 0, ',', '.') }}K</span>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: baseline; border-top: 1px solid var(--line); padding-top: 12px; margin-top: 4px;">
                            <span style="font-weight: 700; color: var(--text);">TỔNG THỰC CHI</span>
                            <span style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 900; color: var(--accent);">
                                {{ number_format($order->total_amount, 0, ',', '.') }}₫
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- CỘT PHẢI (SIDEBAR BÓP GỌN): ĐỊA CHỈ GIAO NHẬN VÀ CSKH -->
        <div style="display: flex; flex-direction: column; gap: 24px;">

            <!-- Khung thông tin giao nhận -->
            <div style="border: 1px solid var(--line); border-radius: var(--radius); padding: 20px; background: var(--panel); display: flex; flex-direction: column; gap: 14px;">
                <div style="font-family: var(--font-ui); font-size: 10px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid var(--line-2); padding-bottom: 6px;">
                    THÔNG TIN NHẬN HÀNG
                </div>

                <div style="display: flex; flex-direction: column; gap: 12px; font-size: 12px; color: var(--text);">
                    <div>
                        <span style="font-family: var(--font-ui); font-size: 9px; color: var(--muted); display: block; text-transform: uppercase; margin-bottom: 2px;">Họ và tên người nhận</span>
                        <span style="font-weight: 700; text-transform: uppercase;">{{ $order->shipping_name }}</span>
                    </div>
                    <div>
                        <span style="font-family: var(--font-ui); font-size: 9px; color: var(--muted); display: block; text-transform: uppercase; margin-bottom: 2px;">Số điện thoại liên hệ</span>
                        <span style="font-family: var(--font-ui); font-weight: 700;">{{ $order->shipping_phone }}</span>
                    </div>
                    <div>
                        <span style="font-family: var(--font-ui); font-size: 9px; color: var(--muted); display: block; text-transform: uppercase; margin-bottom: 2px;">Địa chỉ giao nhận hàng</span>
                        <p style="margin: 0; line-height: 1.5; font-weight: 500; color: var(--text);">{{ $order->shipping_address }}</p>
                    </div>
                </div>
            </div>

            <!-- Khung trợ giúp CSKH -->
            <div style="border: 1px solid var(--line); border-radius: var(--radius); padding: 20px; background: var(--panel-2); font-size: 11px; line-height: 1.6;">
                <div style="font-family: var(--font-ui); font-size: 10px; font-weight: 700; color: var(--text); text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 6px;">
                    HỖ TRỢ ĐƠN HÀNG
                </div>
                <p style="margin: 0; color: var(--muted); font-weight: 500;">
                    Nếu bạn có bất kỳ thắc mắc hay yêu cầu chỉnh sửa nào liên quan đến đơn hàng này, vui lòng liên hệ trực tiếp với bộ phận CSKH của **KINETIC ROOTS** để được xử lý nhanh nhất.
                </p>
            </div>
        </div>

    </div>
</div>

<!-- BLOCK CSS CÂN BẰNG TỶ LỆ TRÊN PC -->
<style>
    @media (min-width: 992px) {
        .shop-layout {
            /* Ép cột trái danh sách rộng rãi, cột phải thông tin nhận hàng khóa gọn 340px */
            grid-template-columns: 1fr 340px !important;
        }
    }
    @media (max-width: 991px) {
        .shop-layout {
            grid-template-columns: 1fr !important;
            gap: 24px !important;
        }
    }
</style>
@endsection
