@extends('layouts.admin')

@section('title', 'Quản lý đơn hàng — KINETIC ROOTS')
@section('kicker', 'Hệ thống vận hành')
@section('page_title', 'Danh sách đơn hàng')

@section('content')
<div style="display: flex; flex-direction: column; gap: 24px; width: 100%;">

    <div>
        <a href="{{ route('admin.dashboard') }}" style="display:inline-flex;align-items:center;gap:7px;padding:9px 13px;border:1px solid var(--line-2);border-radius:5px;color:var(--text);text-decoration:none;font-family:var(--font-ui);font-size:11px;font-weight:700;">
            <i class="ti ti-arrow-left"></i> VỀ TRANG QUẢN TRỊ
        </a>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <span class="stat-label">TỔNG ĐƠN HÀNG</span>
            <span class="stat-value">{{ $ordersCount['today_count'] ?? 0 }}</span>
        </div>
        <div class="stat-card" style="border-left: 4px solid var(--amber);">
            <span class="stat-label">CHỜ XỬ LÝ</span>
            <span class="stat-value" style="color: var(--amber);">{{ $ordersCount['cho_xu_ly_count'] ?? 0 }}</span>
        </div>
        <div class="stat-card" style="border-left: 4px solid var(--blue);">
            <span class="stat-label">ĐANG XỬ LÝ / GIAO</span>
            <span class="stat-value" style="color: var(--blue);">
                {{ ($ordersCount['dang_xu_ly_count'] ?? 0) + ($ordersCount['shipping_count'] ?? 0) }}
            </span>
        </div>
        <div class="stat-card" style="border-left: 4px solid var(--green);">
            <span class="stat-label">HOÀN THÀNH</span>
            <span class="stat-value" style="color: var(--green);">{{ $ordersCount['delivered_count'] ?? 0 }}</span>
        </div>
    </div>

    <div class="admin-panel" style="padding: 16px 20px;">
        <div style="display: flex; gap: 8px; flex-wrap: wrap; font-family: var(--font-ui); font-size: 11px; font-weight: 600;">
            <a href="?delivery_status=all" class="rebel-chip {{ request('delivery_status', 'all') == 'all' ? 'active' : '' }}">
                TẤT CẢ ({{ $ordersCount['all_count'] ?? 0 }})
            </a>
            <a href="?delivery_status=ChoXuLy" class="rebel-chip {{ request('delivery_status') == 'ChoXuLy' ? 'active' : '' }}">
                CHỜ XỬ LÝ ({{ $ordersCount['cho_xu_ly_count'] ?? 0 }})
            </a>
            <a href="?delivery_status=DangXuLy" class="rebel-chip {{ request('delivery_status') == 'DangXuLy' ? 'active' : '' }}">
                ĐANG XỬ LÝ ({{ $ordersCount['dang_xu_ly_count'] ?? 0 }})
            </a>
            <a href="?delivery_status=DangGiao" class="rebel-chip {{ request('delivery_status') == 'DangGiao' ? 'active' : '' }}">
                ĐANG GIAO ({{ $ordersCount['shipping_count'] ?? 0 }})
            </a>
            <a href="?delivery_status=DaGiao" class="rebel-chip {{ request('delivery_status') == 'DaGiao' ? 'active' : '' }}">
                HOÀN THÀNH ({{ $ordersCount['delivered_count'] ?? 0 }})
            </a>
            <a href="?delivery_status=DaHuy" class="rebel-chip {{ request('delivery_status') == 'DaHuy' ? 'active' : '' }}">
                ĐÃ HỦY ({{ $ordersCount['cancelled_count'] ?? 0 }})
            </a>
        </div>
    </div>

    <div class="admin-panel" style="padding: 0; overflow: hidden;">
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 110px;">MÃ ĐƠN</th>
                        <th>KHÁCH HÀNG</th>
                        <th>SỐ ĐIỆN THOẠI</th>
                        <th style="width: 110px; text-align: center;">NGÀY ĐẶT</th>
                        <th style="text-align: right;">TỔNG TIỀN</th>
                        <th style="text-align: center;">P.THỨC</th>
                        <th style="text-align: center; width: 130px;">TRẠNG THÁI</th>
                        <th style="text-align: center; width: 190px;">THAO TÁC</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr>
                            <td style="font-family: var(--font-ui); font-weight: 700;">
                                #RS-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
                            </td>
                            <td style="font-weight: 600; text-transform: uppercase;">
                                {{ $order->shipping_name }}
                            </td>
                            <td style="font-family: var(--font-ui); color: var(--muted);">
                                {{ $order->shipping_phone }}
                            </td>
                            <td style="text-align: center; font-family: var(--font-ui); font-size: 13px; color: var(--muted);">
                                {{ $order->created_at->format('d/m/Y') }}
                            </td>
                            <td style="text-align: right; font-family: var(--font-ui); font-weight: 700; color: var(--accent);">
                                {{ number_format($order->total_amount, 0, ',', '.') }}₫
                            </td>
                            <td style="text-align: center;">
                                <span style="font-family: var(--font-ui); font-size: 11px; font-weight: 700; background: var(--panel-2); padding: 2px 6px; border-radius: 4px;">
                                    {{ strtoupper($order->payment_method) }}
                                </span>
                            </td>
                            <td style="text-align: center;">
                                @if($order->delivery_status == 'ChoXuLy')
                                    <span class="status-badge" style="background: #fffbeb; border: 1px solid #fde68a; color: var(--amber);">CHỜ XỬ LÝ</span>
                                @elseif($order->delivery_status == 'DangXuLy')
                                    <span class="status-badge" style="background: #eff6ff; border: 1px solid #bfdbfe; color: var(--blue);">ĐANG XỬ LÝ</span>
                                @elseif($order->delivery_status == 'DangGiao')
                                    <span class="status-badge" style="background: #f0f5ff; border: 1px solid #c7d2fe; color: #4338ca;">ĐANG GIAO</span>
                                @elseif($order->delivery_status == 'DaGiao')
                                    <span class="status-badge" style="background: #f0fdf4; border: 1px solid #bbf7d0; color: var(--green);">HOÀN THÀNH</span>
                                @else
                                    <span class="status-badge" style="background: var(--panel-2); border: 1px solid var(--line-2); color: var(--muted);">ĐÃ HỦY</span>
                                @endif
                            </td>
                            <td style="text-align: center;">
                                @if($order->delivery_status === 'ChoXuLy' && ($order->payment_method !== 'Online' || $order->payment_status === 'DaThanhToan'))
                                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" style="display:inline-block;">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="delivery_status" value="DangXuLy">
                                        <button type="submit" class="action-btn" title="Xác nhận đơn hàng" style="width:auto;padding:0 8px;border:0;background:#15803d;color:#fff;font-size:11px;font-weight:700;" onclick="return confirm('Xác nhận tiếp nhận và xử lý đơn hàng này?')">
                                            <i class="ti ti-circle-check" style="font-size:15px;"></i> XÁC NHẬN
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="action-btn" title="Xem chi tiết" style="color: var(--text);">
                                    <i class="ti ti-eye" style="font-size: 18px;"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="empty-cell" style="padding: 60px 0; font-family: var(--font-ui); font-size: 12px; letter-spacing: 0.05em;">
                                KHÔNG CÓ ĐƠN HÀNG NÀO PHÙ HỢP VỚI BỘ LỌC
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; font-family: var(--font-ui); font-size: 11px; font-weight: 700; color: var(--muted); margin-top: 8px;">
        <div style="text-transform: uppercase; letter-spacing: 0.02em;">
            Hiển thị: {{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }} / {{ $orders->total() }} ĐƠN HÀNG
        </div>
        <div class="pagination-wrap">
            {{ $orders->appends(request()->query())->links() }}
        </div>
    </div>

</div>

<style>
    /* Hạt bộ lọc (Chips) đồng bộ */
    .rebel-chip {
        text-decoration: none;
        padding: 6px 14px;
        border-radius: 4px;
        border: 1px solid var(--line-2);
        background: var(--panel);
        color: var(--muted);
        transition: all 0.2s ease;
    }
    .rebel-chip:hover {
        border-color: var(--text);
        color: var(--text);
    }
    .rebel-chip.active {
        background: var(--text) !important;
        color: var(--bg) !important;
        border-color: var(--text) !important;
    }

    /* Tag trạng thái thô mộc */
    .status-badge {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 4px;
        font-family: var(--font-ui);
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    /* Khung cuộn mượt cho Table khi xem trên thiết bị nhỏ */
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 4px;
        transition: all 0.2s;
    }
    .action-btn:hover {
        background: var(--panel-2);
    }
</style>
@endsection
