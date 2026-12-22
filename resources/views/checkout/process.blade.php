@extends('layouts.customer')

@section('title', 'KINETIC ROOTS - Thanh toán an toàn')

@section('content')
<div class="shop-layout" style="margin-top: 30px; margin-bottom: 60px; align-items: start; gap: 40px; display: flex; flex-wrap: wrap;">

    <div style="flex: 1; min-width: 320px; display: flex; flex-direction: column; gap: 24px;">

        <div style="display: flex; align-items: center; justify-content: center; gap: 12px; padding: 16px; background: var(--panel); border: 1px solid var(--line); border-radius: var(--radius); user-select: none;">
            <div style="display: flex; align-items: center; gap: 8px; color: var(--muted);">
                <div style="width: 22px; height: 22px; border-radius: 50%; border: 1px solid var(--line-2); display: flex; align-items: center; justify-content: center; font-size: 10px; background: var(--panel-2); color: var(--text); font-weight: 700;">
                    <i class="ti ti-check" style="font-size: 11px;"></i>
                </div>
                <span style="font-family: var(--font-ui); font-size: 11px; font-weight: 700; letter-spacing: 0.05em;">TÚI HÀNG</span>
            </div>
            <div style="width: 32px; height: 1px; background: var(--line-2);"></div>

            <div id="step-header-info" style="display: flex; align-items: center; gap: 8px; color: var(--text); font-weight: 700;">
                <div id="step-num-info" style="width: 22px; height: 22px; border-radius: 50%; background: var(--text); color: var(--bg); display: flex; align-items: center; justify-content: center; font-size: 11px; font-family: var(--font-ui); font-weight: 700;">
                    2
                </div>
                <span style="font-family: var(--font-ui); font-size: 11px; letter-spacing: 0.05em; text-transform: uppercase;">Thông tin</span>
            </div>
            <div style="width: 32px; height: 1px; background: var(--line-2);"></div>

            <div id="step-header-payment" style="display: flex; align-items: center; gap: 8px; color: var(--soft);">
                <div id="step-num-payment" style="width: 22px; height: 22px; border-radius: 50%; border: 1px solid var(--line-2); display: flex; align-items: center; justify-content: center; font-size: 11px; font-family: var(--font-ui); font-weight: 700;">
                    3
                </div>
                <span style="font-family: var(--font-ui); font-size: 11px; letter-spacing: 0.05em; text-transform: uppercase;">Thanh toán</span>
            </div>
        </div>

        @if(session('success'))
            <div style="padding:12px 16px;background:#ecfdf5;color:#166534;border-radius:var(--radius);font-size:12px;font-weight:700;">{{ session('success') }}</div>
        @endif
        <div style="padding:18px;background:var(--panel);border:1px solid var(--line);border-radius:var(--radius);">
            <div style="font-weight:700;font-size:12px;margin-bottom:10px;">MÃ KHUYẾN MÃI</div>
            @if($promotion)
                <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;">
                    <span style="color:#15803d;font-weight:700;">{{ $promotionCode }} đã áp dụng — {{ $promotion?->discount_type === 'shipping' ? 'miễn phí vận chuyển' : 'giảm ' . number_format($discountAmount, 0, ',', '.') . '₫' }}</span>
                    <form method="POST" action="{{ route('checkout.promotion.remove') }}">@csrf @method('DELETE')<button type="submit" style="padding:8px 12px;border:1px solid var(--line-2);border-radius:5px;background:transparent;color:var(--text);cursor:pointer;">Gỡ mã</button></form>
                </div>
            @else
                <form method="POST" action="{{ route('checkout.promotion.apply') }}" style="display:flex;gap:8px;flex-wrap:wrap;">
                    @csrf
                    <input name="promo_code" maxlength="50" value="{{ old('promo_code') }}" placeholder="Nhập mã giảm giá" required style="flex:1;min-width:180px;padding:10px;border:1px solid var(--line-2);border-radius:5px;background:var(--bg);color:var(--text);">
                    <button type="submit" style="padding:10px 16px;border:0;border-radius:5px;background:var(--text);color:var(--bg);font-weight:700;cursor:pointer;">Áp dụng</button>
                </form>
            @endif
        </div>

        <form action="{{ route('checkout.process') }}" method="POST" id="checkout-form" style="margin: 0; display: flex; flex-direction: column; gap: 24px;">
            @csrf

            @if(session('error'))
                <div style="padding: 12px 16px; background: #fef2f2; border-left: 4px solid #ef4444; color: #991b1b; font-family: var(--font-ui); font-size: 12px; font-weight: 700; border-radius: var(--radius);">
                    {{ session('error') }}
                </div>
            @endif

            <div id="section-info" style="display: flex; flex-direction: column; gap: 24px;">
                <div style="background: var(--panel); border: 1px solid var(--line); border-radius: var(--radius); padding: 24px;">
                    <div style="font-family: var(--font-ui); font-size: 11px; font-weight: 700; letter-spacing: 0.1em; color: var(--text); margin-bottom: 20px; display: flex; align-items: center; gap: 8px; text-transform: uppercase;">
                        <i class="ti ti-map-pin" style="color: var(--accent); font-size: 16px;"></i> THÔNG TIN GIAO HÀNG
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 16px;">
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div style="display: flex; flex-direction: column; gap: 6px;">
                                <label style="font-family: var(--font-ui); font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted);">Họ</label>
                                <input type="text" name="last_name" id="last_name" value="{{ old('last_name') }}" required
                                    style="background: var(--bg); border: 1px solid var(--line-2); border-radius: 4px; padding: 10px 12px; font-size: 12px; outline: none; color: var(--text); font-family: var(--font-body);">
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 6px;">
                                <label style="font-family: var(--font-ui); font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted);">Tên</label>
                                <input type="text" name="first_name" id="first_name" value="{{ old('first_name', Auth::user()->name ?? '') }}" required
                                    style="background: var(--bg); border: 1px solid var(--line-2); border-radius: 4px; padding: 10px 12px; font-size: 12px; outline: none; color: var(--text); font-family: var(--font-body);">
                            </div>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 6px;">
                            <label style="font-family: var(--font-ui); font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted);">Địa chỉ Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', Auth::user()->email ?? '') }}" required
                                style="background: var(--bg); border: 1px solid var(--line-2); border-radius: 4px; padding: 10px 12px; font-size: 12px; outline: none; color: var(--text); font-family: var(--font-body);">
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 6px;">
                            <label style="font-family: var(--font-ui); font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted);">Số điện thoại nhận hàng</label>
                            <input type="tel" name="receiver_phone" id="receiver_phone" value="{{ old('receiver_phone', Auth::user()->phone ?? '') }}" required
                                style="background: var(--bg); border: 1px solid var(--line-2); border-radius: 4px; padding: 10px 12px; font-size: 12px; outline: none; color: var(--text); font-family: var(--font-ui); font-weight: 600;">
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 6px;">
                            <label style="font-family: var(--font-ui); font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted);">Địa chỉ nhận hàng (Số nhà, đường...)</label>
                            <input type="text" name="shipping_address" id="shipping_address" value="{{ old('shipping_address') }}" required placeholder="Ví dụ: 235 Nguyễn Văn Cừ..."
                                style="background: var(--bg); border: 1px solid var(--line-2); border-radius: 4px; padding: 10px 12px; font-size: 12px; outline: none; color: var(--text); font-family: var(--font-body);">
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
                            <div style="display: flex; flex-direction: column; gap: 6px;">
                                <label style="font-family: var(--font-ui); font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted);">Quận / Huyện</label>
                                <select name="district" required style="background: var(--bg); border: 1px solid var(--line-2); border-radius: 4px; padding: 10px 12px; font-size: 12px; outline: none; color: var(--text); font-family: var(--font-body); height: 38px; cursor: pointer;">
                                    <option value="Quận 5" @selected(old('district') === 'Quận 5')>Quận 5</option>
                                    <option value="Quận 1" @selected(old('district') === 'Quận 1')>Quận 1</option>
                                    <option value="Quận 3" @selected(old('district') === 'Quận 3')>Quận 3</option>
                                </select>
                            </div>
                            <div style="display: flex; flex-direction: column; gap: 6px;">
                                <label style="font-family: var(--font-ui); font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted);">Tỉnh / Thành phố</label>
                                <select name="city" required style="background: var(--bg); border: 1px solid var(--line-2); border-radius: 4px; padding: 10px 12px; font-size: 12px; outline: none; color: var(--text); font-family: var(--font-body); height: 38px; cursor: pointer;">
                                    <option value="TP. Hồ Chí Minh" @selected($selectedCity === 'TP. Hồ Chí Minh')>TP. Hồ Chí Minh</option>
                                    <option value="Hà Nội" @selected($selectedCity === 'Hà Nội')>Hà Nội</option>
                                    <option value="Tỉnh thành khác" @selected($selectedCity === 'Tỉnh thành khác')>Tỉnh thành khác</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <a href="{{ route('cart.index') }}" class="btn btn-light" style="text-decoration: none; font-family: var(--font-ui); font-size: 11px; font-weight: 700; letter-spacing: 0.05em; padding: 6px 20px; display: flex; align-items: center; gap: 6px; background: var(--panel); border: 1px solid var(--line-2); color: var(--text);">
                        <i class="ti ti-arrow-left"></i> SỬA GIỎ HÀNG
                    </a>
                    <button type="button" onclick="goToPaymentStep()" class="btn btn-accent" style="font-family: var(--font-ui); font-size: 11px; font-weight: 700; letter-spacing: 0.05em; padding: 12px 24px; display: flex; align-items: center; gap: 6px;">
                        TIẾP TỤC THANH TOÁN <i class="ti ti-arrow-right"></i>
                    </button>
                </div>
            </div>

            <div id="section-payment" style="display: none; flex-direction: column; gap: 24px;">
                <div style="background: var(--panel); border: 1px solid var(--line); border-radius: var(--radius); padding: 24px;">
                    <div style="font-family: var(--font-ui); font-size: 11px; font-weight: 700; letter-spacing: 0.1em; color: var(--text); margin-bottom: 20px; display: flex; align-items: center; gap: 8px; text-transform: uppercase;">
                        <i class="ti ti-credit-card" style="color: var(--accent); font-size: 16px;"></i> PHƯƠNG THỨC THANH TOÁN
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px;">
                        <label class="payment-box" style="border: 2px solid var(--text); border-radius: var(--radius); padding: 20px 12px; text-align: center; cursor: pointer; background: var(--panel); display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; transition: all 0.2s;">
                            <input type="radio" name="payment_method" value="COD" checked style="display: none;" onchange="updatePaymentUI(this)">
                            <i class="ti ti-cash" style="font-size: 24px; color: var(--text);" id="icon-COD"></i>
                            <span style="font-family: var(--font-ui); font-size: 11px; font-weight: 700; color: var(--text);" id="text-COD">COD (TIỀN MẶT)</span>
                        </label>

                        <label class="payment-box" style="border: 1px solid var(--line-2); border-radius: var(--radius); padding: 20px 12px; text-align: center; cursor: pointer; background: var(--panel); display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; transition: all 0.2s;">
                            <input type="radio" name="payment_method" value="VNPAYQR" style="display: none;" onchange="updatePaymentUI(this)">
                            <i class="ti ti-wallet" style="font-size: 24px; color: var(--soft);" id="icon-VNPAYQR"></i>
                            <span style="font-family: var(--font-ui); font-size: 11px; font-weight: 700; color: var(--muted);" id="text-VNPAYQR">VNPAY QR</span>
                        </label>

                        <label class="payment-box" style="border: 1px solid var(--line-2); border-radius: var(--radius); padding: 20px 12px; text-align: center; cursor: pointer; background: var(--panel); display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 6px; transition: all 0.2s;">
                            <input type="radio" name="payment_method" value="VNBANK" style="display: none;" onchange="updatePaymentUI(this)">
                            <i class="ti ti-building-bank" style="font-size: 24px; color: var(--soft);" id="icon-VNBANK"></i>
                            <span style="font-family: var(--font-ui); font-size: 11px; font-weight: 700; color: var(--muted);" id="text-VNBANK">THẺ ATM</span>
                        </label>
                    </div>
                </div>

                <div style="display: flex; justify-content: space-between; align-items: center;">
                    <button type="button" onclick="backToInfoStep()" class="btn btn-light" style="font-family: var(--font-ui); font-size: 11px; font-weight: 700; letter-spacing: 0.05em; padding: 8x 20px; display: flex; align-items: center; gap: 6px; background: var(--panel); border: 1px solid var(--line-2); color: var(--text);">
                        <i class="ti ti-arrow-left"></i> THÔNG TIN GIAO HÀNG
                    </button>
                    <button type="submit" class="btn btn-accent" style="font-family: var(--font-ui); font-size: 11px; font-weight: 700; letter-spacing: 0.05em; padding: 14px 32px; display: flex; align-items: center; gap: 6px; background: #dc2626; color: #fff;">
                        HOÀN TẤT ĐẶT HÀNG <i class="ti ti-check"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <aside class="filter-panel checkout-sidebar" style="display: flex; flex-direction: column; padding: 24px; gap: 20px; background: var(--panel); border: 1px solid var(--line); border-radius: var(--radius);">
        <div style="font-family: var(--font-display); font-size: 1.5rem; color: var(--text); border-bottom: 1px solid var(--line); padding-bottom: 10px; text-transform: uppercase; letter-spacing: 0.02em;">
            ĐƠN HÀNG CỦA BẠN
        </div>

        <div style="display: flex; flex-direction: column; gap: 14px; max-height: 280px; overflow-y: auto; padding-right: 4px;">
            @php $subtotalAmount = 0; @endphp
            @foreach($cartItems as $item)
                @php
                    $size = $item->productSize;
                    $product = $size->product;
                    $price = $product->base_price + $size->extra_price;
                    $totalItemPrice = $price * $item->quantity;
                    $subtotalAmount += $totalItemPrice;
                    $checkoutImg = optional($product->images->first())->image_url;
                @endphp
                <div style="display: flex; gap: 12px; padding-bottom: 12px; border-bottom: 1px solid var(--line); align-items: center; justify-content: space-between;">
                    <div style="display: flex; gap: 12px; flex: 1; min-width: 0;">
                        <div style="width: 48px; height: 60px; background: var(--panel-2); border: 1px solid var(--line); border-radius: 4px; overflow: hidden; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            @if($checkoutImg)
                                <img src="{{ Str::startsWith($checkoutImg, 'http') ? $checkoutImg : asset('storage/' . $checkoutImg) }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                                <i class="ti ti-shirt" style="font-size: 16px; color: var(--soft);"></i>
                            @endif
                        </div>
                        <div style="display: flex; flex-direction: column; justify-content: center; min-width: 0;">
                            <div style="font-size: 12px; font-weight: 700; color: var(--text); text-transform: uppercase; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $product->name }}
                            </div>
                            <div style="font-family: var(--font-ui); font-size: 10px; color: var(--muted); margin-top: 2px;">
                                SIZE: {{ $size->name }} × {{ $item->quantity }}
                            </div>
                        </div>
                    </div>
                    <div style="font-family: var(--font-ui); font-size: 13px; font-weight: 700; color: var(--text); flex-shrink: 0; text-align: right;">
                        {{ number_format($totalItemPrice / 1000, 0, ',', '.') }}K
                    </div>
                </div>
            @endforeach
        </div>

        <div style="display: flex; flex-direction: column; gap: 10px; font-size: 12px; font-family: var(--font-body); border-top: 1px solid var(--line); padding-top: 14px;">
            <div style="display: flex; justify-content: space-between; color: var(--muted);">
                <span>Tạm tính đợt hàng</span>
                <span id="ui-subtotal" data-value="{{ $subtotalAmount }}" style="font-family: var(--font-ui); color: var(--text); font-weight: 700;">
                    {{ number_format($subtotalAmount / 1000, 0, ',', '.') }}K
                </span>
            </div>
            <div style="display: flex; justify-content: space-between; color: var(--muted);">
                <span>Cước phí vận chuyển</span>
                <span id="ui-shipping" style="font-family: var(--font-ui); color: var(--text); font-weight: 700; font-size: 10px; letter-spacing: 0.05em;">{{ number_format($shippingFee / 1000, 0, ',', '.') }}K</span>
            </div>
            @if($promotion)
            <div style="display:flex;justify-content:space-between;color:#15803d;">
                <span>Giảm giá ({{ $promotionCode }})</span>
                <span id="ui-discount" data-value="{{ $discountAmount }}" data-shipping-promo="{{ $promotion?->discount_type === 'shipping' ? '1' : '0' }}">−{{ number_format($discountAmount, 0, ',', '.') }}₫</span>
            </div>
            @else
            <span id="ui-discount" data-value="0" style="display:none"></span>
            @endif

            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid var(--line); padding-top: 14px; margin-top: 4px;">
                <span style="font-family: var(--font-ui); font-size: 11px; font-weight: 700; color: var(--text);">TỔNG CỘNG CUỐI:</span>
                <span id="ui-total" style="font-family: var(--font-display); font-size: 2rem; color: var(--accent); font-weight: 900;">
                    {{ number_format($subtotalAmount, 0, ',', '.') }}₫
                </span>
            </div>
        </div>
    </aside>

</div>

<style>
    /* Khi xem trên máy tính (Màn hình lớn) */
    @media (min-width: 992px) {
        .checkout-sidebar {
            width: 380px !important; /* Cố định bề ngang tóm tắt đơn hàng */
            flex-shrink: 0;
        }
    }
    /* Khi xem trên điện thoại hoặc máy tính bảng */
    @media (max-width: 991px) {
        .checkout-sidebar {
            width: 100% !important; /* Trở lại full width trên điện thoại */
        }
    }
</style>

<script>
    const subtotal = parseInt(document.getElementById('ui-subtotal').getAttribute('data-value')) || 0;
    const discountElement = document.getElementById('ui-discount');
    const discount = parseInt(discountElement.getAttribute('data-value')) || 0;
    const freeShippingPromo = discountElement.getAttribute('data-shipping-promo') === '1';

    document.querySelector('select[name="city"]').addEventListener('change', function () {
        let city = this.value;
        let shippingFee = 0;

        if (city === 'TP. Hồ Chí Minh' || city === 'Hà Nội') {
            shippingFee = 20000;
        } else if (city === 'Tỉnh thành khác') {
            shippingFee = 35000;
        }

        updateShippingUI(shippingFee);
    });

    function updateShippingUI(fee) {
        const effectiveDiscount = freeShippingPromo ? fee : discount;
        const shippingEl = document.getElementById('ui-shipping');
        const totalEl = document.getElementById('ui-total');

        if (fee === 0) {
            shippingEl.innerText = "MIỄN PHÍ";
            shippingEl.style.color = "#10b981";
        } else {
            shippingEl.innerText = (fee / 1000) + "K";
            shippingEl.style.color = "var(--text)";
        }

        discountElement.innerText = '−' + effectiveDiscount.toLocaleString('vi-VN') + '₫';
        let finalTotal = Math.max(0, subtotal + fee - effectiveDiscount);
        totalEl.innerText = finalTotal.toLocaleString('vi-VN') + "₫";
    }

    updateShippingUI({{ $shippingFee }});

    function goToPaymentStep() {
        const inputs = ['last_name', 'first_name', 'email', 'receiver_phone', 'shipping_address'];
        let valid = true;

        inputs.forEach(id => {
            const el = document.getElementById(id);
            if (!el.value.trim()) {
                el.style.borderColor = '#dc2626';
                valid = false;
            } else {
                el.style.borderColor = 'var(--line-2)';
            }
        });

        if (!valid) {
            alert('Vui lòng điền đầy đủ thông tin giao hàng trước khi tiếp tục.');
            return;
        }

        document.getElementById('section-info').style.display = 'none';
        document.getElementById('section-payment').style.display = 'flex';

        document.getElementById('step-header-info').style.color = 'var(--soft)';
        document.getElementById('step-num-info').style.background = 'var(--panel-2)';
        document.getElementById('step-num-info').style.color = 'var(--text)';
        document.getElementById('step-num-info').style.border = '1px solid var(--line-2)';
        document.getElementById('step-num-info').innerHTML = '<i class="ti ti-check" style="font-size:11px;"></i>';

        document.getElementById('step-header-payment').style.color = 'var(--text)';
        document.getElementById('step-header-payment').style.fontWeight = '700';
        document.getElementById('step-num-payment').style.background = 'var(--text)';
        document.getElementById('step-num-payment').style.color = 'var(--bg)';

        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function backToInfoStep() {
        document.getElementById('section-info').style.display = 'flex';
        document.getElementById('section-payment').style.display = 'none';

        document.getElementById('step-header-info').style.color = 'var(--text)';
        document.getElementById('step-num-info').style.background = 'var(--text)';
        document.getElementById('step-num-info').style.color = 'var(--bg)';
        document.getElementById('step-num-info').innerText = '2';

        document.getElementById('step-header-payment').style.color = 'var(--soft)';
        document.getElementById('step-header-payment').style.fontWeight = 'normal';
        document.getElementById('step-num-payment').style.background = 'transparent';
        document.getElementById('step-num-payment').style.color = 'var(--text)';
    }

    function updatePaymentUI(radioInput) {
        document.querySelectorAll('.payment-box').forEach(box => {
            box.style.border = '1px solid var(--line-2)';
            let icon = box.querySelector('i');
            let text = box.querySelector('span');
            if(icon) icon.style.color = 'var(--soft)';
            if(text) text.style.color = 'var(--muted)';
        });

        const activeBox = radioInput.closest('.payment-box');
        activeBox.style.border = '2px solid var(--text)';

        let activeIcon = activeBox.querySelector('i');
        let activeText = activeBox.querySelector('span');
        if(activeIcon) activeIcon.style.color = 'var(--text)';
        if(activeText) activeText.style.color = 'var(--text)';
    }
</script>
@endsection
