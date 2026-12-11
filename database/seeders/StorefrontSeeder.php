<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSize;
use Illuminate\Database\Seeder;

/** Seed public catalog samples without creating predictable demo accounts. */
class StorefrontSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            ['Áo thun', 'Áo thun cotton basic', 249000, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=80'],
            ['Áo sơ mi', 'Áo sơ mi form rộng', 389000, 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=900&q=80'],
            ['Quần', 'Quần kaki ống suông', 449000, 'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?auto=format&fit=crop&w=900&q=80'],
            ['Áo khoác', 'Áo khoác streetwear', 599000, 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=900&q=80'],
        ];

        foreach ($catalog as [$categoryName, $name, $price, $image]) {
            $category = Category::firstOrCreate(
                ['name' => $categoryName],
                ['is_active' => true],
            );

            $product = Product::firstOrCreate(
                ['category_id' => $category->id, 'name' => $name],
                ['base_price' => $price, 'description' => 'Thiết kế trẻ trung, dễ phối đồ, phù hợp phong cách KINETIC ROOTS.', 'is_active' => true],
            );

            ProductImage::firstOrCreate(['product_id' => $product->id, 'image_url' => $image]);

            foreach (['M', 'L', 'XL'] as $size) {
                ProductSize::firstOrCreate(
                    ['product_id' => $product->id, 'name' => $size],
                    ['extra_price' => 0, 'stock_quantity' => 20, 'is_active' => true],
                );
            }
        }
    }
}
