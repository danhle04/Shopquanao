@extends('layouts.admin')

@section('title', 'Chi tiết đơn hàng — KINETIC ROOTS')
@section('kicker', 'Hệ thống vận hành')
@section('page_title')
    ĐƠN HÀNG #RS-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
@endsection

@section('content')
<div style="display: flex; flex-direction: column; gap: 24px; width: 100%;">

    <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
        <a href="{{ route('admin.orders.index') }}" style="text-decoration: none; display: inline-flex; align-items: center; gap: 6px; font-family: var(--font-ui); font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.05em; transition: color 0.2s;" onmouseover="this.style.color='var(--text)'" onmouseout="this.style.color='var(--muted)'">
            <i class="ti ti-arrow-left" style="font-size: 14px;"></i> QUAY LẠI DANH SÁCH ĐƠN HÀNG
        </a>
        <a href="{{ route('admin.dashboard') }}" style="text-decoration:none;display:inline-flex;align-items:center;gap:7px;padding:9px 13px;border:1px solid var(--line-2);border-radius:5px;color:var(--text);font-family:var(--font-ui);font-size:11px;font-weight:700;">
            <i class="ti ti-layout-dashboard"></i> QUAY LẠI TRANG QUẢN TRỊ
        </a>
    </div>

    <div class="admin-order-grid">

        <div style="display: flex; flex-direction: column; gap: 24px; min-width: 0;">

            <div class="admin-panel" style="padding: 0; overflow: hidden;">
                <div style="padding: 14px 20px; background: var(--panel-2); border-bottom: 1px solid var(--line); font-family: var(--font-ui); font-size: 11px; font-weight: 700; color: var(--text); text-transform: uppercase; letter-spacing: 0.05em;">
                    SẢN PHẨM ĐÃ ĐẶT ({{ $order->items->count() }})
                </div>

                <div class="table-responsive">
                    <table class="admin-table" style="margin: 0;">
                        <thead>
                            <tr>
                                <th style="width: 70px; text-align: center;">ẢNH</th>
                                <th>SẢN PHẨM / THÔNG TIN</th>
                                <th style="width: 100px; text-align: right;">ĐƠN GIÁ</th>
                                <th style="width: 80px; text-align: center;">S.LƯỢNG</th>
                                <th style="width: 120px; text-align: right;">THÀNH TIỀN</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                                @php
                                    $product = $item->productSize->product;
                                    $itemImg = optional($product->images->first())->image_url;
                                @endphp
                                <tr>
                                    <td style="text-align: center; vertical-align: middle; padding: 12px;">
                                        <div style="width: 44px; height: 56px; background: var(--panel-2); border: 1px solid var(--line-2); border-radius: 4px; overflow: hidden; display: inline-flex; align-items: center; justify-content: center;">
                                            @if($itemImg)
                                                <img src="{{ (Str::startsWith($itemImg, ['http://', 'https://']) || Str::contains($itemImg, 'storage/')) ? $itemImg : asset('storage/' . $itemImg) }}"
                                                     alt="{{ $product->name }}"
                                                     style="width: 100%; height: 100%; object-fit: cover;">
                                            @else
                                                <i class="ti ti-shirt" style="font-size: 16px; color: var(--soft);"></i>
                                            @endif
                                        </div>
                                    </td>

                                    <td style="vertical-align: middle;">
                                        <div style="font-weight: 700; text-transform: uppercase; font-size: 13px; color: var(--text);">
                                            {{ $product->name }}
                                        </div>
                                        <div style="font-family: var(--font-ui); font-size: 11px; color: var(--muted); margin-top: 3px;">
                                            SIZE: <span style="color: var(--text); font-weight: 700;">{{ $item->productSize->name }}</span>
                                        </div>
                                    </td>

                                    <td style="text-align: right; font-family: var(--font-ui); color: var(--muted); vertical-align: middle;">
                                        {{ number_format($item->price / 1000, 0, ',', '.') }}K
                                    </td>

                                    <td style="text-align: center; font-family: var(--font-ui); font-weight: 600; vertical-align: middle;">
                                        {{ $item->quantity }}
                                    </td>

                                    <td style="text-align: right; font-family: var(--font-ui); font-weight: 700; color: var(--text); vertical-align: middle;">
                                        {{ number_format(($item->price * $item->quantity) / 1000, 0, ',', '.') }}K
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div style="padding: 20px; background: var(--panel-2); border-top: 1px solid var(--line); display: flex; justify-content: flex-end;">
                    <div style="width: 100%; max-width: 320px; display: flex; flex-direction: column; gap: 10px; font-family: var(--font-ui); font-size: 12px;">
                        <div style="display: flex; justify-content: space-between; color: var(--muted);">
                            <span>Tạm tính tiền hàng:</span>
                            <span style="color: var(--text); font-weight: 600;">{{ number_format($order->subtotal / 1000, 0, ',', '.') }}K</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; color: var(--muted);">
                            <span>Phí vận chuyển:</span>
                            <span style="color: var(--text); font-weight: 600;">+{{ number_format(($order->shipping_fee ?? 0) / 1000, 0, ',', '.') }}K</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; color: var(--muted);">
                            <span>Khấu trừ voucher:</span>
                            <span style="color: var(--text); font-weight: 600;">-{{ number_format(($order->discount_amount ?? 0) / 1000, 0, ',', '.') }}K</span>
                        </div>
                        <div style="display: flex; justify-content: space-between; align-items: baseline; border-top: 1px solid var(--line); padding-top: 12px; margin-top: 4px;">
                            <span style="font-weight: 700; color: var(--text);">TỔNG DOANH THU:</span>
                            <span style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 900; color: var(--accent);">
                                {{ number_format($order->total_amount, 0, ',', '.') }}₫
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="admin-panel" style="padding: 20px; display: flex; flex-direction: column; gap: 16px;">
                <div style="font-family: var(--font-ui); font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid var(--line); padding-bottom: 6px;">
                    THÔNG TIN GIAO NHẬN HÀNG HÓA
                </div>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; font-size: 13px;">
                    <div>
                        <span style="font-family: var(--font-ui); font-size: 10px; color: var(--muted); display: block; text-transform: uppercase; margin-bottom: 2px;">Tên người nhận</span>
                        <span style="font-weight: 700; text-transform: uppercase; color: var(--text);">{{ $order->shipping_name }}</span>
                    </div>
                    <div>
                        <span style="font-family: var(--font-ui); font-size: 10px; color: var(--muted); display: block; text-transform: uppercase; margin-bottom: 2px;">Số điện thoại</span>
                        <span style="font-family: var(--font-ui); font-weight: 700; color: var(--text);">{{ $order->shipping_phone }}</span>
                    </div>
                    <div style="grid-column: 1 / -1;">
                        <span style="font-family: var(--font-ui); font-size: 10px; color: var(--muted); display: block; text-transform: uppercase; margin-bottom: 2px;">Địa chỉ nhận hàng</span>
                        <p style="margin: 0; font-weight: 500; color: var(--text); line-height: 1.5;">{{ $order->shipping_address }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div style="display: flex; flex-direction: column; gap: 24px;">

            <div class="admin-panel" style="padding: 20px;">
                <div style="font-family: var(--font-ui); font-size: 11px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.05em; border-bottom: 1px solid var(--line); padding-bottom: 8px; margin-bottom: 16px;">
                    CẬP NHẬT TIẾN ĐỘ ĐƠN HÀNG
                </div>

                @if($order->delivery_status === 'ChoXuLy' && ($order->payment_method !== 'Online' || $order->payment_status === 'DaThanhToan'))
                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="delivery_status" value="DangXuLy">
                        <button type="submit" class="admin-btn-save" style="width:100%;background:#15803d;" onclick="return confirm('Xác nhận tiếp nhận và xử lý đơn hàng này?')">
                            <i class="ti ti-circle-check" style="font-size:16px;"></i> XÁC NHẬN ĐƠN HÀNG
                        </button>
                    </form>
                @elseif($order->delivery_status === 'ChoXuLy' && $order->payment_method === 'Online')
                    <p style="margin:0;padding:12px;background:#fff7ed;color:#9a3412;border-radius:5px;font-size:12px;">Chờ khách thanh toán VNPAY thành công mới xác nhận được đơn.</p>
                @endif

                <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" style="display: flex; flex-direction: column; gap: 16px;">
                    @csrf
                    @method('PUT')

                    <div>
                        <label style="display: block; font-family: var(--font-ui); font-size: 10px; font-weight: 700; text-transform: uppercase; color: var(--muted); margin-bottom: 6px;">
                            Trạng thái vận chuyển
                        </label>
                        <select name="delivery_status" class="admin-select-custom">
                            <option value="ChoXuLy" {{ $order->delivery_status === 'ChoXuLy' ? 'selected' : '' }}>CHỜ XỬ LÝ HỆ THỐNG</option>
                            <option value="DangXuLy" {{ $order->delivery_status === 'DangXuLy' ? 'selected' : '' }}>ĐANG ĐÓNG GÓI HÀNG</option>
                            <option value="DangGiao" {{ $order->delivery_status === 'DangGiao' ? 'selected' : '' }}>ĐANG GIAO ĐƠN VỊ VẬN CHUYỂN</option>
                            <option value="DaGiao" {{ $order->delivery_status === 'DaGiao' ? 'selected' : '' }}>ĐÃ GIAO THÀNH CÔNG</option>
                            <option value="DaHuy" {{ $order->delivery_status === 'DaHuy' ? 'selected' : '' }}>BẮT BUỘC HỦY ĐƠN HÀNG</option>
                        </select>
                    </div>

                    <div>
                        <label style="display: block; font-family: var(--font-ui); font-size: 10px; font-weight: 700; text-transform: uppercase; color: var(--muted); margin-bottom: 6px;">
                            Trạng thái thanh toán
                        </label>
                        <select name="payment_status" class="admin-select-custom">
                            <option value="ChuaThanhToan" {{ $order->payment_status === 'ChuaThanhToan' || $order->payment_status === 'Chưa thanh toán' ? 'selected' : '' }}>CHƯA THANH TOÁN</option>
                            <option value="DaThanhToan" {{ $order->payment_status === 'DaThanhToan' || $order->payment_status === 'Đã thanh toán' ? 'selected' : '' }}>ĐÃ THANH TOÁN THÀNH CÔNG</option>
                        </select>
                    </div>

                    <div style="padding-top: 4px;">
                        <button type="submit" class="admin-btn-save">
                            <i class="ti ti-device-floppy" style="font-size: 14px;"></i> LƯU THAY ĐỔI CẤP NHẬT
                        </button>
                    </div>
                </form>
            </div>

            <div class="admin-panel" style="padding: 20px; font-size: 12px; display: flex; flex-direction: column; gap: 8px;">
                <div style="color: var(--muted); font-weight: 500;">
                    Cổng thanh toán: <span style="color: var(--text); font-weight: 700; text-transform: uppercase; font-family: var(--font-ui);">{{ $order->payment_method }}</span>
                </div>
                <div style="color: var(--muted); font-weight: 500;">
                    Mã tài khoản đặt: <span style="color: var(--text); font-weight: 700; font-family: var(--font-ui);">#USER-{{ $order->user_id ?? 'GUEST' }}</span>
                </div>
                @if($order->promotion_code)
                    <div style="color: var(--muted); font-weight: 500;">Mã giảm giá: <strong style="color:var(--text);">{{ $order->promotion_code }}</strong></div>
                @endif
                @if($order->onlinePayment)
                    <div style="border-top:1px solid var(--line);margin-top:8px;padding-top:10px;color:var(--muted);font-weight:500;">Giao dịch VNPAY</div>
                    <div style="color:var(--muted);">Mã giao dịch: <strong style="color:var(--text);">{{ $order->onlinePayment->transaction_id }}</strong></div>
                    <div style="color:var(--muted);">Trạng thái: <strong style="color:var(--text);">{{ $order->onlinePayment->payment_status }}</strong></div>
                    @if($order->onlinePayment->gateway_response_code)
                        <div style="color:var(--muted);">Mã phản hồi: <strong style="color:var(--text);">{{ $order->onlinePayment->gateway_response_code }}</strong></div>
                    @endif
                @endif
            </div>

        </div>
    </div>
</div>

<style>
    /* Lưới chia cột thông minh */
    .admin-order-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 24px;
        align-items: start;
        width: 100%;
    }

    /* Ép Select box về cấu trúc mộc của file admin.css */
    .admin-select-custom {
        width: 100%;
        height: 40px;
        border: 1px solid var(--line-2);
        border-radius: var(--radius);
        outline: 0;
        padding: 0 12px;
        color: var(--text);
        background: #fffdf7;
        font-family: var(--font-ui);
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }
    .admin-select-custom:focus {
        border-color: var(--text);
    }

    /* Nút lưu thô ráp đặc trưng KINETIC ROOTS */
    .admin-btn-save {
        width: 100%;
        background: var(--text);
        color: var(--bg);
        border: 1px solid var(--text);
        border-radius: var(--radius);
        padding: 12px;
        font-family: var(--font-ui);
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        transition: all 0.2s;
    }
    .admin-btn-save:hover {
        background: var(--accent);
        border-color: var(--accent);
        color: #white;
    }

    .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    /* Tỷ lệ hiển thị chuẩn trên màn hình PC lớn */
    @media (min-width: 992px) {
        .admin-order-grid {
            grid-template-columns: 1fr 340px !important;
        }
    }
</style>
@endsection
