@extends('layouts.customer')

@section('content')
<!-- Container chính dọn sạch Tailwind, bóp gọn bề ngang 780px để nội dung tập trung, cân đối -->
<div style="max-width: 780px; margin: 40px auto 80px auto; padding: 0 24px; font-family: var(--font-body); min-height: 70vh; display: flex; flex-direction: column; justify-content: center;">

    <!-- Hiệu ứng Confetti bắn pháo hoa khi tải xong trang -->
    <div id="confetti-wrap" style="position: fixed; inset: 0; pointer-events: none; z-index: 50;"></div>

    <!-- KHỐI 1: THÔNG BÁO TRẠNG THÁI ĐẶT HÀNG -->
    <div style="text-align: center; padding-top: 20px; padding-bottom: 30px; border-bottom: 1px solid var(--line); margin-bottom: 32px;">
        <!-- Vòng tròn Check xanh thô mộc -->
        <div style="width: 72px; height: 72px; border-radius: 50%; background: #f0fdf4; border: 2px solid #34d399; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px auto;">
            <i class="ti ti-check" style="font-size: 32px; color: #10b981;"></i>
        </div>
        <h1 style="font-family: var(--font-display); font-size: 2rem; font-weight: 900; color: var(--text); uppercase; letter-spacing: 0.05em; margin: 0 0 8px 0;">
            ĐẶT HÀNG THÀNH CÔNG!
        </h1>
        <p style="font-family: var(--font-ui); font-size: 11px; color: var(--muted); margin: 0; letter-spacing: 0.02em;">
            Cảm ơn bạn đã mua sắm. Mã đơn hàng của bạn là: <span style="color: var(--text); font-weight: 700;">#RS-{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
        </p>
    </div>

    <!-- KHỐI 2: CHI TIẾT ĐƠN HÀNG & THÔNG TIN GIAO NHẬN (Chia 2 cột mượt mà bằng Grid hệ thống) -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 24px; margin-bottom: 40px;">

        <!-- CỘT TRÁI: CHI TIẾT DÒNG TIỀN ĐƠN HÀNG -->
        <div style="border: 1px solid var(--line); border-radius: var(--radius); padding: 20px; background: var(--panel); display: flex; flex-direction: column; justify-content: space-between;">
            <div style="display: flex; flex-direction: column; gap: 12px; font-family: var(--font-ui); font-size: 11px; letter-spacing: 0.02em;">
                <div style="display: flex; justify-content: space-between; color: var(--muted);">
                    <span>Phương thức thanh toán:</span>
                    <span style="color: var(--text); font-weight: 700; text-transform: uppercase;">{{ $order->payment_method }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; color: var(--muted);">
                    <span>Trạng thái tiền tệ:</span>
                    <span style="font-weight: 700; color: {{ $order->payment_status === 'Đã thanh toán' ? '#10b981' : '#ef4444' }};">
                        {{ $order->payment_status }}
                    </span>
                </div>
                <div style="display: flex; justify-content: space-between; color: var(--muted); border-top: 1px solid var(--line-2); padding-top: 10px; margin-top: 4px;">
                    <span>Tạm tính tiền hàng:</span>
                    <span style="color: var(--text); font-weight: 600;">{{ number_format($order->subtotal, 0, ',', '.') }}₫</span>
                </div>
                <div style="display: flex; justify-content: space-between; color: var(--muted);">
                    <span>Cước phí giao hàng:</span>
                    <span style="color: var(--text); font-weight: 600;">+{{ number_format($order->shipping_fee ?? 0, 0, ',', '.') }}₫</span>
                </div>
            </div>

            <!-- Tổng cộng tiền lớn -->
            <div style="display: flex; justify-content: space-between; align-items: baseline; border-top: 1px solid var(--line); padding-top: 16px; margin-top: 20px;">
                <span style="font-family: var(--font-ui); font-size: 11px; font-weight: 700; color: var(--text);">TỔNG TIỀN ĐÃ CHI:</span>
                <span style="font-family: var(--font-display); font-size: 1.8rem; font-weight: 900; color: var(--accent);">
                    {{ number_format($order->total_amount, 0, ',', '.') }}₫
                </span>
            </div>
        </div>

        <!-- CỘT PHẢI: ĐỊA CHỈ NHẬN HÀNG CHI TIẾT -->
        <div style="border: 1px solid var(--line); border-radius: var(--radius); padding: 20px; background: var(--panel); display: flex; flex-direction: column; gap: 14px;">
            <div style="font-family: var(--font-ui); font-size: 10px; font-weight: 700; color: var(--muted); tracking-wider: uppercase; border-bottom: 1px solid var(--line-2); padding-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em;">
                ĐỊA CHỈ NHẬN HÀNG CHI TIẾT
            </div>

            <div style="font-size: 12px; color: var(--text); line-height: 1.6;">
                <strong style="font-family: var(--font-ui); font-size: 13px; font-weight: 700; text-transform: uppercase; display: block; margin-bottom: 6px;">
                    {{ $order->shipping_name }}
                </strong>
                <span style="color: var(--muted)">Số điện thoại:</span> {{ $order->shipping_phone }}<br>
                <span style="color: var(--muted)">Địa chỉ nhận:</span> {{ $order->shipping_address }}
            </div>

            <!-- Trạng thái đếm thời gian vận chuyển ước tính -->
            <div style="border-top: 1px solid var(--line-2); padding-top: 12px; margin-top: auto; display: flex; align-items: center; gap: 8px;">
                <div style="width: 6px; height: 6px; border-radius: 50%; background: #3b82f6; animation: rebel-pulse 2s infinite ease-in-out;"></div>
                <div style="font-family: var(--font-ui); font-size: 10px; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.02em;">
                    Dự kiến giao: {{ $order->created_at->addDays(3)->format('d/m/Y') }}
                </div>
            </div>
        </div>
    </div>

    <!-- KHỐI 3: HỆ THỐNG NÚT ĐIỀU HƯỚNG (Kế thừa hoàn toàn class .btn từ customer.css) -->
    <div style="display: flex; gap: 16px; justify-content: center; flex-wrap: wrap;">
        <a href="{{ route('customer.orders.index') }}" class="btn btn-light" style="text-decoration: none; font-family: var(--font-ui); font-size: 11px; font-weight: 700; letter-spacing: 0.05em; padding: 12px 24px; display: inline-flex; align-items: center; gap: 8px; background: var(--panel); border: 1px solid var(--line-2); color: var(--text);">
            <i class="ti ti-package" style="font-size: 14px;"></i> THEO DÕI ĐƠN HÀNG
        </a>
        <a href="{{ route('home') }}" class="btn btn-accent" style="text-decoration: none; font-family: var(--font-ui); font-size: 11px; font-weight: 700; letter-spacing: 0.05em; padding: 12px 28px; display: inline-flex; align-items: center; gap: 8px;">
            <i class="ti ti-shopping-bag" style="font-size: 14px;"></i> TIẾP TỤC MUA SẮM
        </a>
    </div>

</div>

<!-- Định nghĩa Animation nội bộ thay thế class ẩn của Tailwind -->
<style>
    @keyframes rebel-pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: .4; transform: scale(1.2); }
    }
</style>

<!-- SCRIPT BẮN PHÁO HOA ĂN MỪNG ĐƠN HÀNG (Đồng bộ dải màu thương hiệu: Đen, Đỏ KINETIC ROOTS, Xanh lá thành công) -->
<script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
<script>
    window.addEventListener('DOMContentLoaded', () => {
        var duration = 2 * 1000;
        var end = Date.now() + duration;

        (function frame() {
            confetti({
                particleCount: 3,
                angle: 60,
                spread: 55,
                origin: { x: 0, y: 0.8 },
                colors: ['#000000', '#dc2626', '#10b981'] // Đen - Đỏ - Xanh lá
            });
            confetti({
                particleCount: 3,
                angle: 120,
                spread: 55,
                origin: { x: 1, y: 0.8 },
                colors: ['#000000', '#dc2626', '#10b981']
            });

            if (Date.now() < end) {
                requestAnimationFrame(frame);
            }
        }());
    });
</script>
@endsection
