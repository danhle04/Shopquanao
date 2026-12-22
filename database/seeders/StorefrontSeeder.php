<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSize;
use App\Models\Promotion;
use Illuminate\Database\Seeder;

/** Seed public catalog samples without creating predictable demo accounts. */
class StorefrontSeeder extends Seeder
{
    public function run(): void
    {
        $catalog = [
            ['Áo thun', 'Áo thun cotton basic', 249000, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=80', 'Áo thun cotton mềm, phom basic dễ phối đồ mỗi ngày.'],
            ['Áo thun', 'Áo thun graphic oversized', 289000, 'https://images.unsplash.com/photo-1503341455253-b2e723bb3dbb?auto=format&fit=crop&w=900&q=80', 'Phom oversized rộng thoải mái với phong cách graphic streetwear.'],
            ['Áo thun', 'Áo thun boxy cotton trắng', 269000, 'https://images.unsplash.com/photo-1523398002811-999ca8dec234?auto=format&fit=crop&w=900&q=80', 'Áo boxy màu trắng, chất cotton dày dặn và thoáng mát.'],
            ['Áo thun', 'Áo thun logo mini đen', 259000, 'https://images.unsplash.com/photo-1581655353564-df123a1eb820?auto=format&fit=crop&w=900&q=80', 'Thiết kế tối giản với logo nhỏ, hợp với nhiều kiểu quần.'],
            ['Áo thun', 'Áo thun washed street fit', 299000, 'https://images.unsplash.com/photo-1618354691373-d851c5c3a990?auto=format&fit=crop&w=900&q=80', 'Hiệu ứng màu washed cá tính cùng phom mặc rộng hiện đại.'],

            ['Áo sơ mi', 'Áo sơ mi form rộng', 389000, 'https://images.unsplash.com/photo-1596755094514-f87e34085b2c?auto=format&fit=crop&w=900&q=80', 'Áo sơ mi phom rộng có thể mặc riêng hoặc khoác ngoài áo thun.'],
            ['Áo sơ mi', 'Áo sơ mi Oxford trắng', 429000, 'https://images.unsplash.com/photo-1598033129183-c4f50c736f10?auto=format&fit=crop&w=900&q=80', 'Chất vải Oxford đứng phom, phù hợp cả đi học và đi làm.'],
            ['Áo sơ mi', 'Áo sơ mi denim xanh', 459000, 'https://images.unsplash.com/photo-1573662073208-1f58a071c756?auto=format&fit=crop&w=900&q=80', 'Sơ mi denim xanh dễ phối cùng quần jean hoặc quần kaki.'],
            ['Áo sơ mi', 'Áo sơ mi sọc casual', 399000, 'https://images.unsplash.com/photo-1602810318383-e386cc2a3ccf?auto=format&fit=crop&w=900&q=80', 'Họa tiết sọc thanh lịch với chất vải nhẹ, dễ mặc hằng ngày.'],
            ['Áo sơ mi', 'Áo sơ mi linen beige', 419000, 'https://images.unsplash.com/photo-1603252109303-2751441dd157?auto=format&fit=crop&w=900&q=80', 'Sơ mi linen màu beige thoáng nhẹ, mang phong cách tối giản.'],

            ['Quần', 'Quần kaki ống suông', 449000, 'https://images.unsplash.com/photo-1473966968600-fa801b869a1a?auto=format&fit=crop&w=900&q=80', 'Quần kaki ống suông tạo cảm giác thoải mái và dễ vận động.'],
            ['Quần', 'Quần jean wide-leg xanh', 499000, 'https://images.unsplash.com/photo-1542272604-787c3835535d?auto=format&fit=crop&w=900&q=80', 'Quần jean wide-leg xanh cổ điển, hợp với áo thun và sơ mi.'],
            ['Quần', 'Quần jean straight đen', 479000, 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?auto=format&fit=crop&w=900&q=80', 'Dáng straight màu đen dễ phối, giữ phom gọn gàng cả ngày.'],
            ['Quần', 'Quần cargo túi hộp', 529000, 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=900&q=80', 'Quần cargo nhiều túi mang lại vẻ năng động cho outfit đường phố.'],
            ['Quần', 'Quần short everyday', 329000, 'https://images.unsplash.com/photo-1591195853828-11db59a44f6b?auto=format&fit=crop&w=900&q=80', 'Quần short nhẹ, tiện dụng cho những ngày hoạt động ngoài trời.'],

            ['Áo khoác', 'Áo khoác streetwear', 599000, 'https://images.unsplash.com/photo-1551028719-00167b16eac5?auto=format&fit=crop&w=900&q=80', 'Áo khoác streetwear dễ phối, phù hợp mặc nhiều mùa trong năm.'],
            ['Áo khoác', 'Áo khoác bomber classic', 649000, 'https://images.unsplash.com/photo-1544923246-77307dd654cb?auto=format&fit=crop&w=900&q=80', 'Bomber classic với bo cổ tay gọn, tạo điểm nhấn cho trang phục.'],
            ['Áo khoác', 'Hoodie nỉ basic', 549000, 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?auto=format&fit=crop&w=900&q=80', 'Hoodie nỉ mềm ấm, phom rộng theo phong cách streetwear.'],
            ['Áo khoác', 'Áo khoác gió nhẹ', 579000, 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=900&q=80', 'Áo khoác gió nhẹ, tiện mang theo khi di chuyển ngoài trời.'],
            ['Áo khoác', 'Áo khoác denim xanh', 629000, 'https://images.unsplash.com/photo-1592878904946-b3cd8ae243d0?auto=format&fit=crop&w=900&q=80', 'Denim xanh bền phom, tạo lớp khoác ngoài cá tính.'],
        ];

        foreach ($catalog as [$categoryName, $name, $price, $image, $description]) {
            $category = Category::firstOrCreate(
                ['name' => $categoryName],
                ['is_active' => true],
            );

            $product = Product::firstOrCreate(
                ['category_id' => $category->id, 'name' => $name],
                ['base_price' => $price, 'description' => $description, 'is_active' => true],
            );

            ProductImage::firstOrCreate(['product_id' => $product->id, 'image_url' => $image]);

            foreach (['M', 'L', 'XL'] as $size) {
                ProductSize::firstOrCreate(
                    ['product_id' => $product->id, 'name' => $size],
                    ['extra_price' => 0, 'stock_quantity' => 20, 'is_active' => true],
                );
            }
        }

        foreach ([
            'ROOTS5' => 5,
            'ROOTS8' => 8,
            'ROOTS12' => 12,
            'ROOTS15' => 15,
            'ROOTS20' => 20,
        ] as $code => $percent) {
            Promotion::firstOrCreate(
                ['code' => $code],
                [
                    'discount_type' => 'percent',
                    'discount_value' => $percent,
                    'minimum_order_amount' => 0,
                    'maximum_discount_amount' => 100000,
                    'usage_limit' => 100,
                    'used_count' => 0,
                    'starts_at' => now(),
                    'ends_at' => now()->addYear(),
                    'is_active' => true,
                ],
            );
        }
    }
}
