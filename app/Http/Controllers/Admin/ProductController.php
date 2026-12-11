<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSize;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ProductController extends Controller
{
    // ------------------------------------------------------------------ //
    //  Helpers Cloudinary
    // ------------------------------------------------------------------ //

    private function uploadToCloudinary($file): string
    {
        $cloudName = config('services.cloudinary.cloud_name');
        $apiKey    = config('services.cloudinary.api_key');
        $apiSecret = config('services.cloudinary.api_secret');

        $timestamp   = time();
        $params      = ['folder' => 'quan-ao-shop', 'timestamp' => $timestamp];
        ksort($params);
        $paramString = http_build_query($params, '', '&', PHP_QUERY_RFC3986);
        $signature   = hash('sha256', $paramString . $apiSecret);

        $response = Http::attach('file', file_get_contents($file->getRealPath()), $file->getClientOriginalName())
            ->post("https://api.cloudinary.com/v1_1/{$cloudName}/image/upload", [
                'api_key'   => $apiKey,
                'timestamp' => $timestamp,
                'signature' => $signature,
                'folder'    => 'quan-ao-shop',
            ]);

        if ($response->failed()) {
            throw new \Exception('Cloudinary upload failed: ' . $response->body());
        }

        return $response->json('secure_url');
    }

    private function deleteFromCloudinary(string $imageUrl): void
    {
        try {
            $cloudName = config('services.cloudinary.cloud_name');
            $apiKey    = config('services.cloudinary.api_key');
            $apiSecret = config('services.cloudinary.api_secret');

            preg_match('/\/v\d+\/(.+)\.\w+$/', $imageUrl, $matches);
            if (empty($matches[1])) return;

            $publicId    = $matches[1];
            $timestamp   = time();
            $paramString = "public_id={$publicId}&timestamp={$timestamp}";
            $signature   = hash('sha256', $paramString . $apiSecret);

            Http::post("https://api.cloudinary.com/v1_1/{$cloudName}/image/destroy", [
                'public_id' => $publicId,
                'api_key'   => $apiKey,
                'timestamp' => $timestamp,
                'signature' => $signature,
            ]);
        } catch (\Exception $e) {
            logger()->warning('Cloudinary delete failed: ' . $e->getMessage());
        }
    }

    // ------------------------------------------------------------------ //
    //  CRUD
    // ------------------------------------------------------------------ //

    public function index()
    {
        $products = Product::with(['category', 'images', 'sizes'])->latest()->paginate(10);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'          => 'required|exists:categories,id',
            'name'                 => 'required|string|max:255',
            'base_price'           => 'required|numeric|min:0',
            'description'          => 'nullable|string',
            'images'               => 'nullable|array|max:10',
            'images.*'             => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            // sizes
            'sizes'                => 'nullable|array',
            'sizes.*.name'         => 'required|string|max:50',
            'sizes.*.extra_price'  => 'required|numeric|min:0',
            'sizes.*.stock_quantity' => 'required|integer|min:0',
            'sizes.*.is_active'    => 'nullable|boolean',
        ]);

        $product = Product::create([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'base_price'  => $request->base_price,
            'description' => $request->description,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        // Upload ảnh
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $url = $this->uploadToCloudinary($image);
                ProductImage::create(['product_id' => $product->id, 'image_url' => $url]);
            }
        }

        // Lưu sizes
        if ($request->filled('sizes')) {
            foreach ($request->input('sizes') as $size) {
                ProductSize::create([
                    'product_id'     => $product->id,
                    'name'           => $size['name'],
                    'extra_price'    => $size['extra_price'],
                    'stock_quantity' => $size['stock_quantity'],
                    'is_active'      => isset($size['is_active']) ? (bool)$size['is_active'] : true,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Thêm sản phẩm thành công!');
    }

    public function edit(Product $product)
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $product->load(['images', 'sizes']);
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id'              => 'required|exists:categories,id',
            'name'                     => 'required|string|max:255',
            'base_price'               => 'required|numeric|min:0',
            'description'              => 'nullable|string',
            'new_images'               => 'nullable|array|max:10',
            'new_images.*'             => 'image|mimes:jpeg,png,jpg,webp|max:5120',
            'delete_images'            => 'nullable|array',
            'delete_images.*'          => 'integer|exists:product_images,id',
            // sizes mới
            'sizes'                    => 'nullable|array',
            'sizes.*.name'             => 'required|string|max:50',
            'sizes.*.extra_price'      => 'required|numeric|min:0',
            'sizes.*.stock_quantity'   => 'required|integer|min:0',
            'sizes.*.is_active'        => 'nullable|boolean',
            // sizes đã có (update)
            'existing_sizes'                   => 'nullable|array',
            'existing_sizes.*.id'              => 'required|integer|exists:product_sizes,id',
            'existing_sizes.*.name'            => 'required|string|max:50',
            'existing_sizes.*.extra_price'     => 'required|numeric|min:0',
            'existing_sizes.*.stock_quantity'  => 'required|integer|min:0',
            'existing_sizes.*.is_active'       => 'nullable|boolean',
            // sizes bị xóa
            'delete_sizes'             => 'nullable|array',
            'delete_sizes.*'           => 'integer|exists:product_sizes,id',
        ]);

        $product->update([
            'category_id' => $request->category_id,
            'name'        => $request->name,
            'base_price'  => $request->base_price,
            'description' => $request->description,
            'is_active'   => $request->boolean('is_active'),
        ]);

        // Xóa ảnh được chọn
        if ($request->filled('delete_images')) {
            $toDelete = ProductImage::whereIn('id', $request->delete_images)
                ->where('product_id', $product->id)->get();
            foreach ($toDelete as $img) {
                $this->deleteFromCloudinary($img->image_url);
                $img->delete();
            }
        }

        // Upload ảnh mới
        if ($request->hasFile('new_images')) {
            foreach ($request->file('new_images') as $image) {
                $url = $this->uploadToCloudinary($image);
                ProductImage::create(['product_id' => $product->id, 'image_url' => $url]);
            }
        }

        // Xóa sizes được chọn
        if ($request->filled('delete_sizes')) {
            ProductSize::whereIn('id', $request->delete_sizes)
                ->where('product_id', $product->id)->delete();
        }

        // Cập nhật sizes hiện có
        if ($request->filled('existing_sizes')) {
            foreach ($request->input('existing_sizes') as $sizeData) {
                ProductSize::where('id', $sizeData['id'])
                    ->where('product_id', $product->id)
                    ->update([
                        'name'           => $sizeData['name'],
                        'extra_price'    => $sizeData['extra_price'],
                        'stock_quantity' => $sizeData['stock_quantity'],
                        'is_active'      => isset($sizeData['is_active']) ? (bool)$sizeData['is_active'] : false,
                    ]);
            }
        }

        // Thêm sizes mới
        if ($request->filled('sizes')) {
            foreach ($request->input('sizes') as $size) {
                ProductSize::create([
                    'product_id'     => $product->id,
                    'name'           => $size['name'],
                    'extra_price'    => $size['extra_price'],
                    'stock_quantity' => $size['stock_quantity'],
                    'is_active'      => isset($size['is_active']) ? (bool)$size['is_active'] : true,
                ]);
            }
        }

        return redirect()->route('admin.products.index')
            ->with('success', 'Cập nhật sản phẩm thành công!');
    }

    public function destroy(Product $product)
    {
        foreach ($product->images as $img) {
            $this->deleteFromCloudinary($img->image_url);
        }
        $product->delete();
        return redirect()->route('admin.products.index')
            ->with('success', 'Xóa sản phẩm thành công!');
    }
}
