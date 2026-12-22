@extends('layouts.customer')

@section('content')
    <div class="account-main-content" style="display: flex; flex-direction: column; gap: 24px;">
        <!-- TIÊU ĐỀ VÀ THÀNH PHẦN CHIPS ĐIỀU HƯỚNG BỘ LỌC -->
                <div
                    style="display: flex; flex-direction: column; gap: 16px; border-bottom: 1px solid var(--line); padding-bottom: 20px;">
                    <h2
                        style="font-family: var(--font-display); font-size: 2rem; font-weight: 900; color: var(--text); margin: 0; text-transform: uppercase;">
                        ĐƠN HÀNG CỦA TÔI
                    </h2>

                    <!-- Các nút Filter trạng thái dạng Chips cuốn hút -->
                    <div
                        style="display: flex; gap: 6px; flex-wrap: wrap; font-family: var(--font-ui); font-size: 9px; font-weight: 700; letter-spacing: 0.05em;">
                        <a href="?delivery_status=all"
                            class="chip-filter {{ (request('delivery_status') == 'all' || !request()->has('delivery_status')) ? 'active' : '' }}">
                            TẤT CẢ ({{ $ordersCount['all_count'] ?? 12 }})
                        </a>
                        <a href="?delivery_status=ChoXuLy"
                            class="chip-filter {{ request('delivery_status') == 'ChoXuLy' ? 'active' : '' }}">
                            CHỜ XỬ LÝ ({{ $ordersCount['processing_count'] ?? 2 }})
                        </a>
                        <a href="?delivery_status=DangXuLy"
                            class="chip-filter {{ request('delivery_status') == 'DangXuLy' ? 'active' : '' }}">
                            ĐANG XỬ LÝ ({{ $ordersCount['in_progress_count'] ?? 2 }})
                        </a>
                        <a href="?delivery_status=DangGiao"
                            class="chip-filter {{ request('delivery_status') == 'DangGiao' ? 'active' : '' }}">
                            ĐANG GIAO ({{ $ordersCount['shipping_count'] ?? 1 }})
                        </a>
                        <a href="?delivery_status=DaGiao"
                            class="chip-filter {{ request('delivery_status') == 'DaGiao' ? 'active' : '' }}">
                            HOÀN THÀNH ({{ $ordersCount['delivered_count'] ?? 9 }})
                        </a>
                        <a href="?delivery_status=DaHuy"
                            class="chip-filter {{ request('delivery_status') == 'DaHuy' ? 'active' : '' }}">
                            ĐÃ HỦY ({{ $ordersCount['cancelled_count'] ?? 1 }})
                        </a>
                    </div>
                </div>

                <!-- DANH SÁCH THẺ ĐƠN HÀNG LẶP ĐỘNG -->
                <div style="display: flex; flex-direction: column; gap: 20px; padding-bottom: 60px;">
                    @forelse($orders as $order)
                        <div
                            style="border: 1px solid var(--line); border-radius: var(--radius); overflow: hidden; background: var(--panel);">

                            <!-- Header thẻ: Mã đơn, Tag màu trạng thái, Ngày mua -->
                            <div
                                style="padding: 12px 18px; background: var(--panel-2); border-bottom: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px;">
                                <div style="display: flex; align-items: center; gap: 10px;">
                                    <span
                                        style="font-family: var(--font-ui); font-size: 12px; font-weight: 700; color: var(--text);">
                                        #RS{{ $order->created_at->format('Y') }}-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                                    </span>

                                    <!-- Render màu tag đồng bộ thô mộc chuẩn mực -->
                                    @if($order->delivery_status == 'ChoXuLy')
                                        <span
                                            style="padding: 2px 6px; border-radius: 4px; font-family: var(--font-ui); font-size: 8px; font-weight: 700; letter-spacing: 0.05em; background: #fffbeb; border: 1px solid #fde68a; color: #b45309;">CHỜ
                                            XỬ LÝ</span>
                                    @elseif($order->delivery_status == 'DangXuLy')
                                        <span
                                            style="padding: 2px 6px; border-radius: 4px; font-family: var(--font-ui); font-size: 8px; font-weight: 700; letter-spacing: 0.05em; background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8;">ĐANG
                                            XỬ LÝ</span>
                                    @elseif($order->delivery_status == 'DangGiao')
                                        <span
                                            style="padding: 2px 6px; border-radius: 4px; font-family: var(--font-ui); font-size: 8px; font-weight: 700; letter-spacing: 0.05em; background: #f0f5ff; border: 1px solid #c7d2fe; color: #4338ca;">ĐANG
                                            GIAO</span>
                                    @elseif($order->delivery_status == 'DaGiao')
                                        <span
                                            style="padding: 2px 6px; border-radius: 4px; font-family: var(--font-ui); font-size: 8px; font-weight: 700; letter-spacing: 0.05em; background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534;">HOÀN
                                            THÀNH</span>
                                    @else
                                        <span
                                            style="padding: 2px 6px; border-radius: 4px; font-family: var(--font-ui); font-size: 8px; font-weight: 700; letter-spacing: 0.05em; background: var(--panel-2); border: 1px solid var(--line-2); color: var(--muted);">ĐÃ
                                            HỦY</span>
                                    @endif
                                </div>
                                <span
                                    style="font-family: var(--font-ui); font-size: 10px; font-weight: 600; color: var(--muted);">
                                    {{ $order->created_at->format('d/m/Y') }}
                                </span>
                            </div>

                            <!-- Body thẻ: Danh sách chi tiết các mặt hàng trong đơn -->
                            <div style="padding: 18px; display: flex; flex-direction: column; gap: 16px;">
                                @foreach($order->items as $item)
                                    @php
                                        $size = $item->productSize;
                                        $product = $size->product;
                                        $itemImg = optional($product->images->first())->image_url;
                                    @endphp
                                    <div style="display: flex; align-items: center; gap: 16px;">
                                        <!-- Khung ảnh mini -->
                                        <div
                                            style="width: 44px; height: 56px; background: var(--panel-2); border: 1px solid var(--line-2); border-radius: 4px; display: flex; align-items: center; justify-content: center; overflow: hidden; flex-shrink: 0;">
                                            @if($itemImg)
                                                <img src="{{ $itemImg }}"
                                                    alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                            @else
                                                <i class="ti ti-shirt" style="font-size: 16px; color: var(--soft);"></i>
                                            @endif
                                        </div>

                                        <!-- Chi tiết text mô tả -->
                                        <div style="flex: 1; min-width: 0;">
                                            <div
                                                style="font-family: var(--font-ui); font-size: 12px; font-weight: 700; color: var(--text); text-transform: uppercase; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                {{ $product->name }} <span
                                                    style="color: var(--muted); font-weight: 500; text-transform: lowercase;">×
                                                    {{ $item->quantity }}</span>
                                            </div>
                                            <div
                                                style="font-family: var(--font-body); font-size: 10px; color: var(--muted); margin-top: 2px;">
                                                SIZE: {{ $size->name }} · {{ $product->category->name ?? 'COLLECTION' }}
                                            </div>
                                            @if($order->delivery_status === 'DaGiao')
                                                <a href="{{ route('products.show', $product->id) }}#reviews" style="display:inline-block;margin-top:6px;font-size:10px;font-weight:700;color:var(--accent);text-decoration:underline;">ĐÁNH GIÁ SẢN PHẨM NÀY</a>
                                            @endif
                                        </div>

                                        <!-- Giá tiền dòng -->
                                        <div
                                            style="font-family: var(--font-ui); font-size: 13px; font-weight: 700; color: var(--text); flex-shrink: 0;">
                                            {{ number_format(($item->price * $item->quantity) / 1000, 0, ',', '.') }}K
                                        </div>
                                    </div>
                                @endforeach

                                <!-- Footer thẻ: Tổng tiền hàng & Toàn bộ nút chức năng điều khiển hành động -->
                                <div
                                    style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 14px; border-top: 1px solid var(--line-2); padding-top: 14px; margin-top: 6px;">
                                    <span
                                        style="font-family: var(--font-ui); font-size: 11px; font-weight: 700; color: var(--muted); letter-spacing: 0.02em;">
                                        {{ $order->items->sum('quantity') }} SẢN PHẨM ·
                                        <strong
                                            style="color: var(--text); font-size: 12px;">{{ number_format($order->total_amount, 0, ',', '.') }}₫</strong>
                                    </span>

                                    <div style="display: flex; gap: 8px; align-items: center;">
                                        @if($order->delivery_status == 'ChoXuLy')
                                            <form action="{{ route('customer.orders.cancel', $order->id) }}" method="POST"
                                                style="margin: 0;">
                                                @csrf
                                                <button type="submit"
                                                    onclick="return confirm('Bạn có chắc chắn muốn yêu cầu hủy đơn hàng này không?')"
                                                    class="btn-order-action secondary">
                                                    HỦY ĐƠN
                                                </button>
                                            </form>
                                        @elseif($order->delivery_status == 'DangXuLy' || $order->delivery_status == 'DangGiao')
                                            <a href="{{ route('customer.orders.show', $order->id) }}"
                                                class="btn-order-action secondary" style="text-decoration: none;">
                                                THEO DÕI
                                            </a>
                                        @elseif($order->delivery_status == 'DaGiao')
                                            @if($order->items->isNotEmpty())
                                            <a href="{{ route('products.show', $order->items->first()->productSize->product_id) }}#reviews" class="btn-order-action secondary" style="text-decoration:none;">
                                                ĐÁNH GIÁ
                                            </a>
                                            @endif
                                            <form action="{{ route('customer.orders.reorder', $order->id) }}" method="POST" style="margin: 0; display: inline-block;">
                                                @csrf
                                                <button type="submit" class="btn-order-action primary" style="background: var(--text); color: var(--bg); font-family: var(--font-ui); font-size: 11px; font-weight: 700; border: none; padding: 8px 16px; border-radius: 4px; cursor: pointer; text-transform: uppercase; letter-spacing: 0.05em;">
                                                    <i class="ti ti-refresh" style="margin-right: 4px;"></i> MUA LẠI
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ route('customer.orders.show', $order->id) }}"
                                            class="btn-order-action primary" style="text-decoration: none;">
                                            XEM CHI TIẾT
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    @empty
                        <!-- Trạng thái trống đơn hàng -->
                        <div
                            style="text-align: center; padding: 60px 20px; border: 1px dashed var(--line-2); border-radius: var(--radius); background: var(--panel);">
                            <i class="ti ti-package"
                                style="font-size: 40px; color: var(--soft); margin-bottom: 12px; display: block;"></i>
                            <p
                                style="font-family: var(--font-ui); font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.05em; margin: 0;">
                                Không tìm thấy đơn hàng nào phù hợp bộ lọc
                            </p>
                        </div>
                    @endforelse
                </div>

                

    </div>

    <!-- BLOCK CSS GIA CỐ NỘI BỘ: Thay thế hoàn toàn Tailwind mượt mà trên PC & Mobile -->
    <style>
        /* 1. Ép bố cục chia cột Sidebar tỉ lệ 3-9 bằng Grid nâng cao trên PC */
        @media (min-width: 992px) {
            .shop-layout {
                grid-template-columns: 280px 1fr !important;
            }
        }

        @media (max-width: 991px) {
            .shop-layout {
                grid-template-columns: 1fr !important;
                gap: 24px !important;
            }
        }

        /* 2. Style các đường link Sidebar */
        .sidebar-link:hover {
            color: var(--text) !important;
            background: var(--panel-2) !important;
        }

        /* 3. Style các hạt bộ lọc Chips */
        .chip-filter {
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 20px;
            border: 1px solid var(--line-2);
            background: var(--panel);
            color: var(--muted);
            transition: all 0.2s ease;
        }

        .chip-filter:hover {
            border-color: var(--text);
            color: var(--text);
        }

        .chip-filter.active {
            background: var(--text) !important;
            color: var(--bg) !important;
            border-color: var(--text) !important;
        }

        /* 4. Style hệ thống nút bấm hành động tinh giản */
        .btn-order-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-family: var(--font-ui);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
        }

        .btn-order-action.primary {
            background: var(--text);
            color: var(--bg);
        }

        .btn-order-action.primary:hover {
            opacity: 0.85;
        }

        .btn-order-action.secondary {
            background: var(--panel);
            border: 1px solid var(--line-2);
            color: var(--text);
        }

        .btn-order-action.secondary:hover {
            background: var(--panel-2);
            border-color: var(--text);
        }
    </style>
@endsection
