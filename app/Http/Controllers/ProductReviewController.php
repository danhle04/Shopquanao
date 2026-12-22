<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Support\FreeShippingReward;

class ProductReviewController extends Controller
{
    public function store(Request $request, Product $product)
    {
        $data = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:2000',
        ]);

        $purchasedAndDelivered = Order::where('user_id', Auth::id())
            ->where('delivery_status', 'DaGiao')
            ->whereHas('items.productSize', fn ($query) => $query->where('product_id', $product->id))
            ->exists();

        if (!$purchasedAndDelivered) {
            return back()->with('error', 'Bạn cần mua và nhận sản phẩm trước khi đánh giá.');
        }

        $existingReview = ProductReview::where('product_id', $product->id)
            ->where('user_id', Auth::id())->first();

        ProductReview::updateOrCreate(
            ['product_id' => $product->id, 'user_id' => Auth::id()],
            ['rating' => $data['rating'], 'comment' => $data['comment'] ?? null]
        );

        $coupon = FreeShippingReward::issue(Auth::user(), 'REVIEW', 'P' . $product->id);
        $message = $existingReview ? 'Đánh giá đã cập nhật.' : 'Đánh giá đã lưu.';
        return redirect()->to(route('products.show', $product->id) . '#reviews')
            ->with('success', $message . ' Mã miễn phí vận chuyển của bạn: ' . $coupon->code);
    }
}
