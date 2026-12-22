<?php

namespace App\Http\Controllers;
use App\Models\CartItem;
use App\Models\ProductSize;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class CartController extends Controller
{
    // hiển thị giỏ hàng
    public function index()
    {
        $userId = Auth::id();
        // Lấy giỏ hàng kèm theo sản phẩm, kích thước để truyền ra Blade
        $cartItems = CartItem::with(['productSize.product.images'])
            ->where('user_id', $userId)
            ->get();

        return view('cart.index', compact('cartItems'));
    }
    // thêm sản phẩm vào giỏ hàng
    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'product_size_id' => 'required|integer|exists:product_sizes,id',
            'quantity' => 'required|integer|min:1|max:99',
        ]);
        $userId = Auth::id();
        $productSizeId = $validated['product_size_id'];
        $quantity = $validated['quantity'];

        try {
            DB::transaction(function () use ($userId, $productSizeId, $quantity) {
                $size = ProductSize::with('product')->lockForUpdate()->findOrFail($productSizeId);
                abort_unless($size->is_active && $size->product->is_active, 404);

                $cartItem = CartItem::where('user_id', $userId)
                    ->where('product_size_id', $productSizeId)
                    ->lockForUpdate()
                    ->first();
                $targetQuantity = ($cartItem?->quantity ?? 0) + $quantity;

                if ($size->stock_quantity < $targetQuantity) {
                    throw new \RuntimeException('Số lượng tồn kho không đủ cho sản phẩm đã chọn.');
                }

                if ($cartItem) {
                    $cartItem->update(['quantity' => $targetQuantity]);
                } else {
                    CartItem::create([
                        'user_id' => $userId,
                        'product_size_id' => $productSizeId,
                        'quantity' => $quantity,
                    ]);
                }
            });
        } catch (\RuntimeException $e) {
            return redirect()->back()->with('error', $e->getMessage());
        } catch (QueryException $e) {
            // The unique index is the final guard if two add-to-cart requests race.
            $item = CartItem::where('user_id', $userId)->where('product_size_id', $productSizeId)->first();
            if (!$item) {
                throw $e;
            }
            $size = ProductSize::findOrFail($productSizeId);
            if ($item->quantity + $quantity > $size->stock_quantity) {
                return redirect()->back()->with('error', 'Tổng số lượng vượt quá tồn kho hiện tại!');
            }
            $item->increment('quantity', $quantity);
        }

        // Trở lại trang trước đó và hiển thị thông báo xanh (Session flash)
        return redirect()->back()->with('success', 'Đã thêm sản phẩm vào giỏ hàng thành công.');
    }

    // Cập nhật số lượng sản phẩm trong giỏ hàng
    public function updateQuantity(Request $request, $id)
    {
        $request->validate(['quantity' => 'required|integer|min:0|max:99']);
        $userId = Auth::id();
        $newQuantity = (int) $request->input('quantity'); // Lấy từ button submit

        // 1. Tìm trực tiếp CartItem theo ID nhận từ route và thuộc về User đó
        $cartItem = CartItem::where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$cartItem) {
            return redirect()->back()->with('error', 'Không tìm thấy sản phẩm này trong giỏ hàng.');
        }

        // Nếu số lượng nhấn xuống nhỏ hơn hoặc bằng 0, xóa luôn sản phẩm khỏi giỏ
        if ($newQuantity <= 0) {
            $cartItem->delete();
            return redirect()->back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        }

        // 2. Kiểm tra tồn kho thực tế thông qua mối quan hệ của cartItem (hoặc ProductSize)
        $size = ProductSize::findOrFail($cartItem->product_size_id);

        if ($size->stock_quantity < $newQuantity) {
            return redirect()->back()->with('error', "Số lượng tồn kho không đủ (Hiện còn {$size->stock_quantity} sản phẩm).");
        }

        // 3. Cập nhật số lượng mới
        $cartItem->update([
            'quantity' => $newQuantity
        ]);

        return redirect()->back()->with('success', 'Cập nhật số lượng thành công.');
    }

    // xóa sản phẩm khỏi giỏ hàng
    public function removeItem($id)
    {
        $userId = Auth::id();
        $cartItem = CartItem::where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if ($cartItem) {
            $cartItem->delete();
            return redirect()->back()->with('success', 'Đã xóa sản phẩm khỏi giỏ hàng thành công.');
        }

        return redirect()->back()->with('error', 'Sản phẩm không tồn tại trong giỏ hàng.');
    }
}
