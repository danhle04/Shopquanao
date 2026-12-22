<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\CartItem;
use App\Models\OrderItem;
use App\Models\ProductSize;
use App\Models\Promotion;
use App\Models\OnlinePayment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Hiển thị danh sách lịch sử đơn hàng của chính Khách hàng đó
    public function myOrders(Request $request)
    {
        $userId = Auth::id();
        $status = $request->query('delivery_status', 'all');

        // 1. Lấy danh sách đơn hàng có phân trang
        $query = $this->customerVisibleOrders(Order::with(['items.productSize.product'])
            ->where('user_id', $userId));

        // Lọc theo tab nếu khách hàng bấm vào link bộ lọc
        if ($status !== 'all') {
            $query->where('delivery_status', $status);
        }

        $orders = $query->latest('created_at')->paginate(10);

        // 2. LOGIC ĐẾM THỐNG KÊ ĐỒNG BỘ CHUẨN XÁC THEO ADMIN
        $rawStats = $this->customerVisibleOrders(Order::where('user_id', $userId))
            ->select('delivery_status', \DB::raw('count(*) as total'))
            ->groupBy('delivery_status')
            ->pluck('total', 'delivery_status')
            ->toArray();

        // Ánh xạ chuẩn từ database sang các key ngoài View của Khách hàng
        $ordersCount = [
            'all_count' => array_sum($rawStats),
            'processing_count' => $rawStats['ChoXuLy'] ?? 0,
            'in_progress_count' => $rawStats['DangXuLy'] ?? 0,
            'shipping_count' => $rawStats['DangGiao'] ?? 0,
            'delivered_count' => $rawStats['DaGiao'] ?? 0,
            'cancelled_count' => $rawStats['DaHuy'] ?? 0,
        ];

        return view('customer.orders.index', compact('orders', 'ordersCount'));
    }

    /** Hide unpaid VNPAY checkouts from a customer's order history. */
    private function customerVisibleOrders($query)
    {
        return $query->where(function ($visible) {
            $visible->where('payment_method', 'COD')
                ->orWhere(function ($online) {
                    $online->where('payment_method', 'Online')
                        ->where('payment_status', 'DaThanhToan');
                });
        });
    }

    // Xem chi tiết một đơn hàng cụ thể của khách hàng
    public function orderDetail($id)
    {
        $userId = Auth::id();

        // Tìm đơn hàng thỏa mãn đúng mã đơn và phải thuộc về chính chủ tài khoản đang đăng nhập
        $order = Order::with(['items.productSize.product.images'])
            ->where('id', $id)
            ->where('user_id', $userId)
            ->tap(fn ($query) => $this->customerVisibleOrders($query))
            ->first();

        if (!$order) {
            abort(404, 'Không tìm thấy đơn hàng hoặc bạn không có quyền xem đơn hàng này.');
        }

        return view('customer.orders.order_detail', compact('order'));
    }

    public function cancelOrder($id)
    {
        $result = DB::transaction(function () use ($id) {
            $order = Order::where('id', $id)->where('user_id', Auth::id())->lockForUpdate()->firstOrFail();
            if ($order->delivery_status !== 'ChoXuLy') {
                return 'processed';
            }

            $paidOnline = $order->payment_method === 'Online' && $order->payment_status === 'DaThanhToan';

            foreach (OrderItem::where('order_id', $order->id)->get() as $item) {
                ProductSize::whereKey($item->product_size_id)->increment('stock_quantity', $item->quantity);
            }
            if ($order->promotion_id) {
                Promotion::whereKey($order->promotion_id)->where('used_count', '>', 0)->decrement('used_count');
            }
            $order->update(['delivery_status' => 'DaHuy']);
            return $paidOnline ? 'cancelled_paid_online' : 'cancelled';
        });

        if ($result === 'processed') {
            return redirect()->back()->with('error', 'Đơn hàng đã được xử lý hoặc đang giao, không thể tự hủy.');
        }
        if ($result === 'cancelled_paid_online') {
            return redirect()->back()->with('success', 'Đơn hàng đã được hủy trước khi cửa hàng xác nhận. Khoản VNPAY đã thanh toán cần cửa hàng xử lý hoàn tiền thủ công.');
        }

        return redirect()->back()->with('success', 'Đơn hàng của bạn đã được hủy thành công.');
    }

    // Tạo đơn hàng mới từ giỏ hàng và xử lý thanh toán
    public function checkout(Request $request)
    {
        // 1. Cấu hình kiểm tra đầu vào
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'receiver_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'district' => 'required|string|in:Quận 5,Quận 1,Quận 3',
            'city' => 'required|string|in:TP. Hồ Chí Minh,Hà Nội,Tỉnh thành khác',
            'payment_method' => 'required|in:COD,VNPAYQR,VNBANK',
        ]);

        $user = Auth::user();

        // 2. Lấy danh sách sản phẩm trong giỏ hàng
        $cartItems = CartItem::with(['productSize.product'])
            ->where('user_id', $user->id)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống!');
        }

        // 3. Tính toán tổng tiền ở phía Backend để bảo mật dữ liệu
        $subtotal = 0;
        foreach ($cartItems as $item) {
            $size = $item->productSize;
            $itemPrice = $size->product->base_price + $size->extra_price;
            $subtotal += $itemPrice * $item->quantity;
        }

        $shippingFee = 0;
        if ($request->city === 'TP. Hồ Chí Minh' || $request->city === 'Hà Nội') {
            $shippingFee = 20000;
        } elseif ($request->city === 'Tỉnh thành khác') {
            $shippingFee = 35000;
        }

        $promotionCode = session('promotion_code');
        $discountAmount = 0;
        $totalAmount = $subtotal + $shippingFee;

        // Do not create an order or reserve stock if the VNPAY sandbox is not configured.
        if ($request->payment_method !== 'COD'
            && (!config('services.vnpay.tmn_code') || !config('services.vnpay.hash_secret'))) {
            return redirect()->back()->withInput()->with(
                'error',
                'Thanh toán VNPAY chưa được cấu hình. Vui lòng chọn COD hoặc liên hệ cửa hàng.'
            );
        }

        // 4. Sử dụng Database Transaction để xử lý tạo đơn hàng & trừ kho hàng
        DB::beginTransaction();
        try {
            $promotion = null;
            if ($promotionCode) {
                $promotion = Promotion::where('code', strtoupper($promotionCode))
                    ->where(fn ($query) => $query->whereNull('assigned_user_id')->orWhere('assigned_user_id', $user->id))
                    ->lockForUpdate()->first();
                if (!$promotion || !$promotion->isAvailableFor($subtotal)) {
                    throw new \RuntimeException('Mã khuyến mãi không còn hợp lệ hoặc đơn hàng chưa đạt giá trị tối thiểu.');
                }
                $discountAmount = $promotion->discountFor($subtotal, $shippingFee);
                $totalAmount = max(0, $subtotal + $shippingFee - $discountAmount);
                $promotion->increment('used_count');
            }

            $order = new Order();
            $order->user_id = $user->id;
            $order->promotion_id = $promotion?->id;
            $order->promotion_code = $promotion?->code;
            $order->shipping_name = $request->first_name . ' ' . $request->last_name;
            $order->shipping_address = $request->shipping_address . ', ' . $request->district . ', ' . $request->city;
            $order->shipping_phone = $request->receiver_phone;
            $order->total_amount = $totalAmount;
            $order->subtotal = $subtotal;
            $order->shipping_fee = $shippingFee;
            $order->discount_amount = $discountAmount;

            if ($request->payment_method === 'COD') {
                $order->payment_method = 'COD';
            } else {
                $order->payment_method = 'Online';
            }

            $order->delivery_status = 'ChoXuLy';
            $order->payment_status = 'ChuaThanhToan';
            $order->save();

            if ($request->payment_method !== 'COD') {
                OnlinePayment::updateOrCreate(
                    ['order_id' => $order->id],
                    [
                        'transaction_id' => 'PENDING-' . $order->id,
                        'gateway_response_code' => null,
                        'gateway_transaction_status' => null,
                        'payment_status' => 'DangThanhToan',
                        'amount' => $totalAmount,
                    ]
                );
            }

            // Kiểm tra kho và tạo chi tiết đơn hàng
            foreach ($cartItems as $item) {
                $size = ProductSize::with('product')->lockForUpdate()->findOrFail($item->product_size_id);

                if ($size->stock_quantity < $item->quantity) {
                    throw new \Exception("Sản phẩm {$size->product->name} (Size {$size->name}) đã hết hàng trong kho.");
                }

                // Trừ số lượng tồn kho sản phẩm
                $size->decrement('stock_quantity', $item->quantity);

                $itemPrice = $size->product->base_price + $size->extra_price;
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_size_id' => $size->id,
                    'quantity' => $item->quantity,
                    'price' => $itemPrice
                ]);
            }

            DB::commit();

            // Nếu phương thức thanh toán là COD, xóa giỏ hàng ngay lập tức và chuyển hướng
            if ($request->payment_method === 'COD') {
                CartItem::where('user_id', $user->id)->delete();
                session()->forget('promotion_code');
                return redirect()->route('checkout.success')->with('success', 'Đặt hàng thành công.');
            }

            // Nếu là VNPAYQR hoặc VNBANK, chuyển hướng sang cổng thanh toán VNPAY
            if ($request->payment_method === 'VNPAYQR' || $request->payment_method === 'VNBANK') {
                $vnp_Url = config('services.vnpay.url');
                $vnp_Returnurl = route('checkout.success');
                $vnp_TmnCode = config('services.vnpay.tmn_code');
                $vnp_HashSecret = config('services.vnpay.hash_secret');

                $vnp_TxnRef = $order->id;
                // VNPAY OrderInfo must be unaccented and should not contain special characters.
                $vnp_OrderInfo = "Thanh toan don hang " . $order->id . " KINETIC ROOTS";
                $vnp_OrderType = "billpayment";
                $vnp_Amount = $totalAmount * 100; // Nhân 100 theo cấu trúc tiền tệ VNPAY
                $vnp_Locale = "vn";
                $vnp_IpAddr = $request->ip();
                $vnp_Now = now('Asia/Ho_Chi_Minh');

                $inputData = array(
                    "vnp_Version" => "2.1.0",
                    "vnp_TmnCode" => $vnp_TmnCode,
                    "vnp_Amount" => $vnp_Amount,
                    "vnp_Command" => "pay",
                    "vnp_CreateDate" => $vnp_Now->format('YmdHis'),
                    "vnp_CurrCode" => "VND",
                    "vnp_IpAddr" => $vnp_IpAddr,
                    "vnp_Locale" => $vnp_Locale,
                    "vnp_OrderInfo" => $vnp_OrderInfo,
                    "vnp_OrderType" => $vnp_OrderType,
                    "vnp_ReturnUrl" => $vnp_Returnurl,
                    "vnp_TxnRef" => $vnp_TxnRef,
                    "vnp_ExpireDate" => $vnp_Now->copy()->addMinutes(15)->format('YmdHis')
                );

                ksort($inputData);
                $query = "";
                $i = 0;
                $hashdata = "";
                foreach ($inputData as $key => $value) {
                    if ($i == 1) {
                        $hashdata .= '&' . urlencode($key) . "=" . urlencode($value);
                    } else {
                        $hashdata .= urlencode($key) . "=" . urlencode($value);
                        $i = 1;
                    }
                    $query .= urlencode($key) . "=" . urlencode($value) . '&';
                }

                $vnp_Url = $vnp_Url . "?" . $query;
                if (isset($vnp_HashSecret)) {
                    $vnpSecureHash = hash_hmac('sha512', $hashdata, $vnp_HashSecret);
                    $vnp_Url .= 'vnp_SecureHash=' . $vnpSecureHash;
                }

                return redirect()->away($vnp_Url);
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }
    }

    public function reorder($id)
    {
        $userId = Auth::id();

        // 1. Tìm đơn hàng cũ thuộc về chính user này kèm danh sách mặt hàng
        $order = Order::where('id', $id)->where('user_id', $userId)->with('items')->first();

        if (!$order) {
            return redirect()->back()->with('error', 'Không tìm thấy đơn hàng hợp lệ để mua lại.');
        }

        $addedCount = 0;
        $errors = [];

        // 2. Chạy Transaction để xử lý đẩy sản phẩm vào giỏ
        DB::transaction(function () use ($order, $userId, &$addedCount, &$errors) {
            foreach ($order->items as $item) {
                $productSizeId = $item->product_size_id;
                $quantity = $item->quantity;

                // Kiểm tra xem biến thể Size này còn tồn tại và còn hàng không
                $size = ProductSize::find($productSizeId);
                if (!$size || $size->stock_quantity <= 0) {
                    $errors[] = "Sản phẩm \"" . ($item->productSize->product->name ?? 'Mặt hàng cũ') . "\" hiện tại đã hết hàng.";
                    continue;
                }

                // Nếu số lượng mua cũ vượt quá tồn kho hiện tại, lấy tối đa số lượng đang còn
                if ($size->stock_quantity < $quantity) {
                    $quantity = $size->stock_quantity;
                }

                // Kiểm tra xem sản phẩm đã nằm sẵn trong giỏ hàng của khách chưa
                $cartItem = CartItem::where('user_id', $userId)
                    ->where('product_size_id', $productSizeId)
                    ->first();

                if ($cartItem) {
                    // Nếu đã có sẵn, cộng dồn số lượng nhưng không vượt quá tồn kho thực tế
                    $newQuantity = $cartItem->quantity + $quantity;
                    if ($newQuantity > $size->stock_quantity) {
                        $newQuantity = $size->stock_quantity;
                    }
                    $cartItem->update(['quantity' => $newQuantity]);
                } else {
                    // Nếu chưa có, tạo mới bản ghi giỏ hàng
                    CartItem::create([
                        'user_id' => $userId,
                        'product_size_id' => $productSizeId,
                        'quantity' => $quantity
                    ]);
                }
                $addedCount++;
            }
        });

        // 3. Trả về thông báo dựa trên kết quả xử lý vòng lặp
        if ($addedCount > 0) {
            if (count($errors) > 0) {
                // Có sản phẩm được thêm, nhưng cũng có một số sản phẩm bị lỗi hết hàng
                return redirect()->route('cart.index')->with('success', "Đã thêm lại {$addedCount} sản phẩm vào giỏ. Tuy nhiên: " . implode(' ', $errors));
            }
            // Mọi mặt hàng đều được thêm lại trơn tru vào giỏ
            return redirect()->route('cart.index')->with('success', 'Đã thêm toàn bộ sản phẩm của đơn hàng cũ vào giỏ hàng của bạn.');
        }

        // Trường hợp xấu nhất: tất cả sản phẩm trong đơn hàng đó đều đã hết hàng hoàn toàn ngoài hệ thống
        return redirect()->back()->with('error', 'Không thể mua lại. Tất cả sản phẩm trong đơn hàng này hiện đã hết hàng hoặc ngừng kinh doanh.');
    }

    public function checkoutPage()
    {
        $userId = Auth::id();
        $cartItems = CartItem::with(['productSize.product'])
            ->where('user_id', $userId)
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Giỏ hàng của bạn đang trống!');
        }

        $subtotal = $cartItems->sum(function ($item) {
            return ($item->productSize->product->base_price + $item->productSize->extra_price) * $item->quantity;
        });
        $selectedCity = old('city', 'TP. Hồ Chí Minh');
        $shippingFee = in_array($selectedCity, ['TP. Hồ Chí Minh', 'Hà Nội'], true) ? 20000 : 35000;
        $promotionCode = session('promotion_code');
        $promotion = $promotionCode ? Promotion::where('code', strtoupper($promotionCode))->first() : null;
        if (!$promotion || ($promotion->assigned_user_id && (int) $promotion->assigned_user_id !== Auth::id()) || !$promotion->isAvailableFor((float) $subtotal)) {
            $promotion = null;
            $promotionCode = null;
            session()->forget('promotion_code');
        }
        $discountAmount = $promotion?->discountFor((float) $subtotal, (float) $shippingFee) ?? 0;

        return view('checkout.process', compact('cartItems', 'subtotal', 'promotion', 'promotionCode', 'discountAmount', 'shippingFee', 'selectedCity'));
    }

    public function applyPromotion(Request $request)
    {
        $data = $request->validate(['promo_code' => 'required|string|max:50']);
        $cartItems = CartItem::with('productSize.product')->where('user_id', Auth::id())->get();
        $subtotal = $cartItems->sum(fn ($item) => ($item->productSize->product->base_price + $item->productSize->extra_price) * $item->quantity);
        $code = strtoupper(trim($data['promo_code']));
        $promotion = Promotion::where('code', $code)
            ->where(fn ($query) => $query->whereNull('assigned_user_id')->orWhere('assigned_user_id', Auth::id()))
            ->first();

        if (!$promotion || !$promotion->isAvailableFor((float) $subtotal)) {
            return redirect()->route('checkout.index')->withInput()->with('error', 'Mã không hợp lệ, đã hết lượt hoặc đơn hàng chưa đạt giá trị tối thiểu.');
        }

        session(['promotion_code' => $promotion->code]);
        return redirect()->route('checkout.index')->with('success', 'Đã áp dụng mã ' . $promotion->code . '.');
    }

    public function removePromotion()
    {
        session()->forget('promotion_code');
        return redirect()->route('checkout.index')->with('success', 'Đã gỡ mã khuyến mãi.');
    }

    /** Handle VNPAY's server-to-server payment notification. */
    public function vnpayIpn(Request $request)
    {
        $data = $request->query();
        $receivedHash = (string) ($data['vnp_SecureHash'] ?? '');
        unset($data['vnp_SecureHash'], $data['vnp_SecureHashType']);

        ksort($data);
        $hashParts = [];
        foreach ($data as $key => $value) {
            if (is_scalar($value)) {
                $hashParts[] = urlencode((string) $key) . '=' . urlencode((string) $value);
            }
        }
        $expectedHash = hash_hmac('sha512', implode('&', $hashParts), (string) config('services.vnpay.hash_secret'));

        if (!$receivedHash || !hash_equals($expectedHash, $receivedHash)) {
            return response()->json(['RspCode' => '97', 'Message' => 'Invalid signature']);
        }

        if (($data['vnp_TmnCode'] ?? '') !== (string) config('services.vnpay.tmn_code')) {
            return response()->json(['RspCode' => '97', 'Message' => 'Invalid merchant']);
        }

        $order = Order::find($data['vnp_TxnRef'] ?? null);
        if (!$order) {
            return response()->json(['RspCode' => '01', 'Message' => 'Order not found']);
        }

        if ((int) ($data['vnp_Amount'] ?? 0) !== (int) $order->total_amount * 100) {
            return response()->json(['RspCode' => '04', 'Message' => 'Invalid amount']);
        }

        if ($order->payment_status === 'DaThanhToan') {
            return response()->json(['RspCode' => '02', 'Message' => 'Order already confirmed']);
        }

        $success = ($data['vnp_ResponseCode'] ?? '') === '00'
            && ($data['vnp_TransactionStatus'] ?? '') === '00';
        $providerTransactionId = trim((string) ($data['vnp_TransactionNo'] ?? ''));
        OnlinePayment::updateOrCreate(
            ['order_id' => $order->id],
            [
                'transaction_id' => $providerTransactionId !== '' ? $providerTransactionId : 'VNPAY-REF-' . $order->id,
                'gateway_response_code' => (string) ($data['vnp_ResponseCode'] ?? ''),
                'gateway_transaction_status' => (string) ($data['vnp_TransactionStatus'] ?? ''),
                'payment_status' => $success ? 'ThanhToanThanhCong' : 'ThanhToanThatBai',
                'amount' => $order->total_amount,
            ]
        );

        // A valid notification for an unsuccessful transaction must not mark the order paid.
        if ($success) {
            $order->update(['payment_status' => 'DaThanhToan']);
        } else {
            DB::transaction(function () use ($order) {
                $lockedOrder = Order::whereKey($order->id)->lockForUpdate()->first();
                if (!$lockedOrder || $lockedOrder->delivery_status === 'DaHuy' || $lockedOrder->payment_status === 'DaThanhToan') {
                    return;
                }
                foreach (OrderItem::where('order_id', $lockedOrder->id)->get() as $item) {
                    ProductSize::whereKey($item->product_size_id)->increment('stock_quantity', $item->quantity);
                }
                if ($lockedOrder->promotion_id) {
                    Promotion::whereKey($lockedOrder->promotion_id)->where('used_count', '>', 0)->decrement('used_count');
                }
                $lockedOrder->update(['delivery_status' => 'DaHuy']);
            });
        }

        return response()->json(['RspCode' => '00', 'Message' => 'Confirm Success']);
    }

    public function checkoutSuccess(Request $request)
    {
        $user = Auth::user();

        // 1. KIỂM TRA XEM CÓ PHẢI QUAY VỀ TỪ VNPAY KHÔNG
        if ($request->has('vnp_SecureHash')) {
            $vnp_SecureHash = $request->vnp_SecureHash;
            $inputData = $request->all();

            unset($inputData['vnp_SecureHash']);
            unset($inputData['vnp_SecureHashType']);

            ksort($inputData);

            // SỬA LỖI: Tạo chuỗi hash thủ công theo đúng tài liệu kỹ thuật chuẩn của VNPAY
            $hashData = "";
            $i = 0;
            foreach ($inputData as $key => $value) {
                if ($i == 1) {
                    $hashData .= '&' . urlencode($key) . "=" . urlencode($value);
                } else {
                    $hashData .= urlencode($key) . "=" . urlencode($value);
                    $i = 1;
                }
            }

            $secureHash = hash_hmac('sha512', $hashData, (string) config('services.vnpay.hash_secret'));

            if ($secureHash !== $vnp_SecureHash) {
                return redirect()->route('cart.index')->with('error', 'Chữ ký phản hồi từ cổng thanh toán không hợp lệ.');
            }

            $orderId = $request->vnp_TxnRef;
            $order = Order::where('id', $orderId)->where('user_id', $user->id)->first();

            if (!$order) {
                return redirect()->route('cart.index')->with('error', 'Không tìm thấy thông tin đơn hàng trên hệ thống.');
            }

            // Kiểm tra trạng thái giao dịch thành công từ VNPAY
            if ($request->vnp_ResponseCode == '00' && $request->vnp_TransactionStatus == '00') {

                // Đồng bộ hóa text trạng thái của hệ thống
                $order->payment_status = 'DaThanhToan';
                $order->save();

                $providerTransactionId = trim((string) $request->input('vnp_TransactionNo', ''));
                OnlinePayment::updateOrCreate(
                    ['order_id' => $order->id],
                    [
                        'transaction_id' => $providerTransactionId !== '' ? $providerTransactionId : 'VNPAY-REF-' . $order->id,
                        'gateway_response_code' => (string) $request->vnp_ResponseCode,
                        'gateway_transaction_status' => (string) $request->vnp_TransactionStatus,
                        'payment_status' => 'ThanhToanThanhCong',
                        'amount' => $order->total_amount,
                    ]
                );

                // Xóa sạch giỏ hàng của khách sau khi thanh toán thành công
                CartItem::where('user_id', $user->id)->delete();
                session()->forget('promotion_code');

                session()->flash('success', 'Thanh toán đơn hàng qua cổng VNPAY thành công!');
            } else {
                // SỬA LỖI: Trường hợp khách hủy thanh toán -> Hoàn trả lại số lượng kho hàng
                DB::transaction(function () use ($order, $request) {
                    $payment = OnlinePayment::updateOrCreate(
                        ['order_id' => $order->id],
                        [
                            'transaction_id' => trim((string) $request->input('vnp_TransactionNo', '')) ?: 'VNPAY-REF-' . $order->id,
                            'gateway_response_code' => (string) $request->vnp_ResponseCode,
                            'gateway_transaction_status' => (string) $request->vnp_TransactionStatus,
                            'payment_status' => 'ThanhToanThatBai',
                            'amount' => $order->total_amount,
                        ]
                    );
                    if ($order->delivery_status !== 'DaHuy') {
                        foreach (OrderItem::where('order_id', $order->id)->get() as $item) {
                            ProductSize::whereKey($item->product_size_id)->increment('stock_quantity', $item->quantity);
                        }
                        if ($order->promotion_id) {
                            Promotion::whereKey($order->promotion_id)->where('used_count', '>', 0)->decrement('used_count');
                        }
                        $order->update(['delivery_status' => 'DaHuy', 'payment_status' => 'ChuaThanhToan']);
                    }
                });
                session()->forget('promotion_code');

                return redirect()->route('cart.index')->with('error', 'Giao dịch không thành công. Bạn đã hủy thanh toán hoặc tài khoản không đủ số dư.');
            }
        }

        // 2. HIỂN THỊ GIAO DIỆN THÀNH CÔNG CHO CẢ COD VÀ ONLINE
        $order = Order::where('user_id', $user->id)->latest('created_at')->first();

        if (!$order) {
            return redirect()->route('home');
        }

        return view('checkout.success', compact('order'));
    }
}
