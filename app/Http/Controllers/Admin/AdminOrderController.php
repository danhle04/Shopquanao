<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductSize;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    // 1. Hiển thị danh sách đơn hàng toàn hệ thống kèm thống kê cho FE
    public function index(Request $request)
    {
        // Kiểm tra quyền Admin đồng bộ từ AuthController
        if (!Auth::check() || Auth::user()->role !== 'Admin') {
            abort(403, 'Bạn không có quyền truy cập trang quản trị này.');
        }

        $rawStats = Order::select('delivery_status', \DB::raw('count(*) as total'))
            ->groupBy('delivery_status')
            ->pluck('total', 'delivery_status')
            ->toArray();

        // Tính toán số liệu thống kê truyền ra các hộp đếm tổng quan ở FE
        $ordersCount = [
            'all_count' => array_sum($rawStats),
            'today_count' => Order::whereDate('created_at', now()->today())->count(),
            'cho_xu_ly_count' => Order::where('delivery_status', 'ChoXuLy')->count(),
            'dang_xu_ly_count' => Order::where('delivery_status', 'DangXuLy')->count(),
            'shipping_count' => Order::where('delivery_status', 'DangGiao')->count(),
            'delivered_count' => Order::where('delivery_status', 'DaGiao')->count(),
            'cancelled_count' => Order::where('delivery_status', 'DaHuy')->count(),
        ];
        $ordersCount['processing_total'] = $ordersCount['cho_xu_ly_count'] + $ordersCount['dang_xu_ly_count'];

        // Xử lý bộ lọc tìm kiếm và trạng thái
        $query = Order::with(['user', 'items.productSize.product']);

        // 1. Xử lý tìm kiếm theo từ khóa
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('id', 'LIKE', "%{$search}%")
                    ->orWhere('shipping_name', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('delivery_status') && $request->delivery_status !== 'all') {
            $query->where('delivery_status', $request->delivery_status);
        }

        $orders = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('admin.orders.index', compact('orders', 'ordersCount'));
    }

    // 2. Xem chi tiết một đơn hàng phía Admin
    public function show($id)
    {
        // Thêm kiểm tra quyền nghiêm ngặt giống hàm index
        if (!Auth::check() || Auth::user()->role !== 'Admin') {
            abort(403, 'Bạn không có quyền truy cập trang quản trị này.');
        }

        $order = Order::with(['user', 'items.productSize.product.images', 'onlinePayment'])
            ->findOrFail($id);

        return view('admin.orders.show', compact('order'));
    }

    // 3. Cập nhật trạng thái đơn hàng (Duyệt đơn, giao hàng, hủy đơn)
    public function updateStatus(Request $request, $id)
    {
        // Thêm kiểm tra quyền nghiêm ngặt giống hàm index
        if (!Auth::check() || Auth::user()->role !== 'Admin') {
            abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }

        $request->validate([
            'delivery_status' => 'required|in:ChoXuLy,DangXuLy,DangGiao,DaGiao,DaHuy',
            'payment_status' => 'sometimes|in:ChuaThanhToan,DaThanhToan',
        ]);

        return DB::transaction(function () use ($request, $id) {
            $order = Order::lockForUpdate()->findOrFail($id);

            if ($order->delivery_status === 'DaHuy') {
                return redirect()->back()->with('error', 'Đơn hàng đã hủy không thể đổi trạng thái nữa.');
            }

            if ($order->payment_method === 'Online'
                && $order->payment_status !== 'DaThanhToan'
                && in_array($request->input('delivery_status'), ['DangXuLy', 'DangGiao', 'DaGiao'], true)) {
                return redirect()->back()->with('error', 'Đơn VNPAY chưa thanh toán thành công nên chưa thể xác nhận hoặc giao hàng.');
            }

            // Trường hợp: Admin yêu cầu HỦY ĐƠN
            if ($request->input('delivery_status') === 'DaHuy') {
                // Hoàn trả số lượng sản phẩm về lại kho hàng
                $items = OrderItem::where('order_id', $order->id)->get();
                foreach ($items as $item) {
                    ProductSize::where('id', $item->product_size_id)
                        ->increment('stock_quantity', $item->quantity);
                }

                $order->update(['delivery_status' => 'DaHuy']);
                return redirect()->back()->with('success', 'Đã hủy đơn và hoàn lại số lượng kho hàng thành công.');
            }

            $updateData = $request->only(['delivery_status', 'payment_status']);

            // Nếu đổi trạng thái thành Đã Giao, tự động cập nhật Đã Thanh Toán (nếu là COD)
            if ($request->input('delivery_status') === 'DaGiao') {
                $updateData['payment_status'] = 'DaThanhToan';
            }

            $order->update($updateData);

            return redirect()->back()->with('success', 'Cập nhật trạng thái đơn hàng thành công!');
        });
    }
}
