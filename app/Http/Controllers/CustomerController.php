<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\ProductReview;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function home()
    {
        $categories = Category::where('is_active', true)
            ->withCount(['products' => fn($query) => $query->where('is_active', true)])
            ->orderBy('name')
            ->get();

        $featuredProducts = Product::with(['category', 'images'])
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        return view('customer.home', compact('categories', 'featuredProducts'));
    }

    public function show($id)
    {
        // Lấy sản phẩm cùng với mối quan hệ images và sizes (để tối ưu query)
        $product = Product::with(['images', 'sizes', 'reviews.user'])->findOrFail($id);

        // Lấy các sản phẩm liên quan cùng danh mục (bỏ qua sản phẩm hiện tại) để hiển thị ở dưới
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $id)
            ->take(4)
            ->get();

        $reviewCount = $product->reviews->count();
        $averageRating = $reviewCount ? round($product->reviews->avg('rating'), 1) : null;
        $existingReview = Auth::check()
            ? ProductReview::where('product_id', $product->id)->where('user_id', Auth::id())->first()
            : null;
        $canReview = Auth::check() && Order::where('user_id', Auth::id())
            ->where('delivery_status', 'DaGiao')
            ->whereHas('items.productSize', fn ($query) => $query->where('product_id', $product->id))
            ->exists();

        return view('customer.products.show', compact('product', 'relatedProducts', 'reviewCount', 'averageRating', 'existingReview', 'canReview'));
    }

    public function products(Request $request)
    {
        $categories = Category::where('is_active', true)
            ->orderBy('name')
            ->get();

        $products = Product::query()
            ->with(['category', 'images'])
            ->where('is_active', true)
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = trim($request->q);

                $query->where(function ($subQuery) use ($keyword) {
                    $subQuery->where('name', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%");
                });
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->category);
            })
            ->when($request->filled('min_price'), function ($query) use ($request) {
                $query->where('base_price', '>=', (int) $request->min_price);
            })
            ->when($request->filled('max_price'), function ($query) use ($request) {
                $query->where('base_price', '<=', (int) $request->max_price);
            });

        match ($request->get('sort')) {
            'price_asc' => $products->orderBy('base_price'),
            'price_desc' => $products->orderByDesc('base_price'),
            'name_asc' => $products->orderBy('name'),

            'created_desc' => $products->latest(),

            default => $products->latest(),
        };

        $products = $products->paginate(12)->withQueryString();

        return view('customer.products.index', compact('categories', 'products'));
    }
}
