<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductSize;
use App\Models\ProductImage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OnlinePayment;
use App\Models\CartItem;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Khởi tạo Faker tiếng Việt để đảm bảo mô tả sản phẩm và thông tin là Tiếng Việt
        $faker = Faker::create('vi_VN');

        // ==========================================
        // seed data USERS 
        // ==========================================
        $password = Hash::make('123456');

        for ($i = 1; $i <= 2; $i++) {
            User::create([
                'email' => "admin$i@gmail.com",
                'password' => $password,
                'role' => 'Admin',
                'name' => "Quản trị viên $i",
                'gender' => 'nam',
                'is_active' => 1,
            ]);
        }

        $khachHangIds = [];
        for ($i = 1; $i <= 15; $i++) {
            $user = User::create([
                'email' => "khachhang$i@gmail.com",
                'password' => $password,
                'role' => 'KhachHang',
                'name' => $faker->name,
                'gender' => $faker->randomElement(['nam', 'nữ']),
                'age' => $faker->numberBetween(18, 50),
                'birth_date' => $faker->date(),
                'phone_number' => $faker->phoneNumber,
                'address' => $faker->address,
                'is_active' => 1,
            ]);
            $khachHangIds[] = $user->id;
        }

        // ==========================================
        // seed data DANH MỤC, SẢN PHẨM VÀ ẢNH SẢN PHẨM
        // ==========================================
        $productData = [
            'Áo thun' => [
                ['name' => 'Áo thun cổ tròn nam tay ngắn', 'image' => 'https://lados.vn/wp-content/uploads/2024/12/1-NAU-LD9202.jpg', 'description' => 'Áo thun nam cổ tròn tay ngắn trẻ trung, năng động, chất liệu cotton thoáng mát thấm hút mồ hôi tốt.'],
                ['name' => 'Áo thun trơn cotton màu đen', 'image' => 'https://cavathanquoc.com/wp-content/uploads/2024/06/Ao-thun-tron-cotton-mau-den.jpg', 'description' => 'Áo thun basic màu đen cá tính, dễ dàng phối đồ cho mọi phong cách hàng ngày.'],
                ['name' => 'Áo thun raw basic thêu trắng', 'image' => 'https://product.hstatic.net/1000382882/product/79_ccbb57d7980e40c7b4cc66f22479af09_grande.png', 'description' => 'Áo thun phom chuẩn, điểm nhấn họa tiết thêu trắng tinh tế, phù hợp đi chơi và dạo phố.'],
                ['name' => 'Áo Thun Cổ Tròn Form Slimfit 02', 'image' => 'https://product.hstatic.net/200000588671/product/ao_thun_trang_9f53c2ea0d0b4956aa973722e11f182c_master.jpg', 'description' => 'Áo thun nam dáng ôm slimfit tôn dáng, mang lại vẻ ngoài nam tính và lịch lãm.'],
                ['name' => 'Áo Thun Trơn Màu Xanh Ngọc', 'image' => 'https://chuyensiaothun.com.vn/wp-content/uploads/ao-thun-tron-mau-xanh-ngoc-4041.jpg', 'description' => 'Áo thun trơn màu xanh ngọc tươi sáng, mang lại cảm giác mát mẻ, nhẹ nhàng cho người mặc.'],
                ['name' => 'Áo Thun Boxy Cotton Form Regular Xanh Dương', 'image' => 'https://cdn.hstatic.net/products/1000096703/329_84c961ab016a4fd69ccbf38620abe6d4_master.jpg', 'description' => 'Áo thun dáng boxy hiện đại, form regular rộng rãi thoải mái cho các hoạt động thường ngày.'],
            ],
            'Áo sơ mi' => [
                ['name' => 'Áo Sơ Mi Nam Trắng Art Vải Nhăn', 'image' => 'https://product.hstatic.net/200000588671/product/ao-so-mi-nam-bycotton-trang-art-nhan_8ec622a241ea4deb93a02bdbdcb87954.jpg', 'description' => 'Áo sơ mi nam trắng chất liệu vải nhăn thời trang, phong cách lãng tử và thanh lịch.'],
                ['name' => 'Áo sơ mi nam diện hàng ngày đi Lại Đơn Giản', 'image' => 'https://thuydungshop.vn/pub/media/catalog/product/cache/6a75adce96ed917ea4e1e4add712e4fa/s/m/smn02_5_.jpg', 'description' => 'Thiết kế sơ mi nam basic đơn giản, phù hợp để mặc đi học, đi làm hoặc dạo phố.'],
                ['name' => 'ÁO SƠ MI TAY DÀI TTT643 MÀU XANH NGỌC BÍCH', 'image' => 'https://navysi.vn/wp-content/uploads/2024/12/XANH-NGOC-BICH.jpg', 'description' => 'Áo sơ mi dài tay màu xanh ngọc bích sang trọng, phom dáng chuẩn mực cho phái mạnh.'],
                ['name' => 'Áo Sơ Mi Nữ Ngắn Tay Kiểu Công Sở - AIRUI', 'image' => 'https://airui.store/wp-content/uploads/2024/06/Ao-So-Mi-Cong-So-Nu-Ao-so-mi-coc-tay-cong-so-nu-AIRUI-AO-SO-MI-CONG-SO-MAU-VANG.jpg', 'description' => 'Áo sơ mi nữ công sở tay ngắn thanh lịch, chất vải mềm mịn tạo sự thoải mái cả ngày dài.'],
                ['name' => 'Áo Sơ mi nữ không pence dòng cổ điển quý cô công sở', 'image' => 'https://dongphuc.com/vnt_upload/product/11_2022/551_1.jpg', 'description' => 'Thiết kế sơ mi nữ cổ điển sang trọng, tôn lên vẻ đẹp chuyên nghiệp cho quý cô văn phòng.'],
                ['name' => 'Áo Sơ Mi Nữ Calvin Klein CK Màu Xanh Kẻ', 'image' => 'https://cdn.vuahanghieu.com/unsafe/0x900/left/top/smart/filters:quality(90)/https://admin.vuahanghieu.com/upload/product/2023/07/ao-so-mi-nu-calvin-klein-ck-mau-xanh-ke-size-xs-64b0eb4f54613-14072023132935.jpg', 'description' => 'Áo sơ mi nữ họa tiết kẻ xanh trẻ trung, hàng hiệu cao cấp mang đến sự tự tin.'],
            ],
            'Quần Jean' => [
                ['name' => 'Quần jeans nữ ống suông phối túi QJ-12', 'image' => 'https://cdn.kkfashion.vn/29293-large_default/quan-jeans-nu-ong-suong-phoi-tui-qj-12.jpg', 'description' => 'Quần jeans nữ dáng suông hiện đại, chi tiết phối túi cá tính giúp che khuyết điểm hiệu quả.'],
                ['name' => 'Quần Jean Thun Nữ Sắc Màu Thời Trang', 'image' => 'https://static.hotdeal.vn/images/1133/1133282/400x500/302022-quan-jean-thun-nu-sac-mau-thoi-trang-301949-vn-2-3-4.jpg', 'description' => 'Quần jean nữ chất liệu thun co giãn thoải mái, đa dạng màu sắc cho bạn tự do thể hiện cá tính.'],
                ['name' => 'Quần Jeans Nữ Xanh Đậm', 'image' => 'https://cms.anphuoc.com.vn/Data/Sites/1/Product/51804/quan-jeans-nu-j828-5962-(4).jpg', 'description' => 'Quần jeans màu xanh đậm truyền thống, dễ dàng kết hợp với nhiều loại áo khác nhau.'],
                ['name' => 'Quần Jeans Nam Form Vừa', 'image' => 'https://product.hstatic.net/1000402464/product/jn25ss10c-rg__1__48221e019b194151a6e8218e5c027b9c_master.jpg', 'description' => 'Quần jeans nam phom vừa vặn, không quá ôm sát, đem lại vẻ ngoài khỏe khoắn và năng động.'],
                ['name' => 'Quần jeans nam trắng', 'image' => 'https://product.hstatic.net/1000391576/product/anatolit-jeans-from-mng-1_57b9b86dd3e84e149974ac1fe9b15353.jpg', 'description' => 'Quần jeans nam màu trắng phá cách, chất vải denim dày dặn tạo phong cách thời trang ấn tượng.'],
                ['name' => 'QUẦN JEAN NAM XANH TRẮNG TRƠN CO GIÃN DÁNG ÔM ỐNG', 'image' => 'https://img.lazcdn.com/g/p/aa56fdbe2e15cae6841e3ee5a9981d04.jpg_720x720q80.jpg', 'description' => 'Quần jean dáng ôm sát tôn dáng, độ co giãn tốt giúp vận động dễ dàng.'],
            ],
            'Quần Tây' => [
                ['name' => 'Quần Tây Lưng Thun', 'image' => 'https://thoitrangbigsize.vn/wp-content/uploads/2023/05/BS2136.jpg', 'description' => 'Quần tây thiết kế lưng thun linh hoạt, mang lại cảm giác vô cùng dễ chịu.'],
                ['name' => 'Quần Tây Trơn Nam SlimFit', 'image' => 'https://product.hstatic.net/1000378223/product/2_f0d24027191240628987da902516c5a8.jpg', 'description' => 'Quần tây nam dáng slimfit chuẩn thanh lịch, ống gọn gàng phù hợp môi trường công sở.'],
                ['name' => 'Quần Tây NAZAFU', 'image' => 'https://4menshop.com/images/thumbs/2018/07/quan-tay-nazafu-vang-1103-9887.jpg', 'description' => 'Quần tây cao cấp thương hiệu NAZAFU, đường may tỉ mỉ, chất vải không nhăn giữ form cực tốt.'],
                ['name' => 'Quần tây nữ văn phòng màu nâu', 'image' => 'https://dongphucbonmua.com/wp-content/uploads/2024/11/quan-tay-nu-cong-so-mau-nau.jpg', 'description' => 'Quần tây nữ màu nâu nhã nhặn, thiết kế chuyên biệt cho chị em khối văn phòng.'],
                ['name' => 'quần dài nữ công sở ĐẸP cao cấp', 'image' => 'https://js0fpsb45jobj.vcdn.cloud/storage/upload/media/gumac3/lqf0429/2-den-lqf0429.jpg', 'description' => 'Quần công sở nữ cạp cao hack dáng, giúp đôi chân trông thon dài và thanh thoát hơn.'],
                ['name' => 'quần tây nữ công sở cao cấp', 'image' => 'https://dongphucthinhvuong.com/wp-content/uploads/2020/05/11.jpg', 'description' => 'Quần tây nữ form chuẩn thanh lịch, chất liệu vải âu đứng dáng, nâng tầm phong cách làm việc.'],
            ],
            'Áo khoác' => [
                ['name' => 'Áo khoác nữ hot hit nhất năm 2026', 'image' => 'https://onoff.vn/blog/wp-content/uploads/2024/11/cac-kieu-ao-khoac-nu-mua-dong-1.jpg', 'description' => 'Mẫu áo khoác nữ dẫn đầu xu hướng năm nay, thiết kế sành điệu, giữ ấm cực kỳ hiệu quả.'],
                ['name' => 'Áo khoác nữ 2 túi xéo', 'image' => 'https://sakurafashion.vn/upload/sanpham/large/227677-ao-khoac-nu-2-tui-xeo-1.jpg', 'description' => 'Áo khoác tiện lợi với hai túi xéo hai bên, vừa thời trang vừa giúp giữ ấm tay trong mùa lạnh.'],
                ['name' => 'Áo Khoác Nữ Xtep', 'image' => 'https://product.hstatic.net/200000456065/product/3k_2cc5d6b1cc0c41e294db15bf72c2edc7.jpg', 'description' => 'Áo khoác thể thao nữ Xtep năng động, chất liệu chống gió, thích hợp cho các hoạt động ngoài trời.'],
                ['name' => 'Áo khoác gió 2 lớp lót lông cổ cao basic', 'image' => 'https://cdn.hstatic.net/products/200000690725/_o_web_cd8fd19fbfc84caeb347ed40f2c32071.png', 'description' => 'Áo gió hai lớp siêu ấm với lớp lót lông mềm mại, cổ cao chắn gió tuyệt đối.'],
                ['name' => 'Áo khoác bomber nam', 'image' => 'https://aokhoacnam.vn/upload/product/akn-221/ao-khoac-bomber-nam-hang-hieu.jpg', 'description' => 'Áo khoác bomber nam phong cách bụi bặm, nam tính, là món đồ không thể thiếu trong tủ đồ.'],
                ['name' => 'Áo khoác gió 2 lớp cổ bombers', 'image' => 'https://cdn.hstatic.net/products/200000690725/9_56782065a5b940b8a60f339a732ba580.png', 'description' => 'Áo khoác gió kiểu dáng cổ bomber trẻ trung, form áo cực chuẩn, dễ dàng kết hợp trang phục.'],
            ]
        ];

        $productSizeIds = [];

        foreach ($productData as $categoryName => $products) {
            // Tạo Category
            $category = Category::create([
                'name' => $categoryName,
                'is_active' => 1,
            ]);

   
            foreach ($products as $item) {
                $product = Product::create([
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'base_price' => $faker->numberBetween(10, 50) * 10000,
                    'description' => $item['description'],
                    'is_active' => 1,
                ]);


                ProductImage::create([
                    'product_id' => $product->id,
                    'image_url' => $item['image'],
                ]);

    
                $sizes = [
                    ['name' => 'M', 'extra' => 0],
                    ['name' => 'L', 'extra' => 10000],
                    ['name' => 'XL', 'extra' => 20000]
                ];
                
                foreach ($sizes as $sizeInfo) {
                    $ps = ProductSize::create([
                        'product_id' => $product->id,
                        'name' => $sizeInfo['name'],
                        'extra_price' => $sizeInfo['extra'],
                        'stock_quantity' => $faker->numberBetween(10, 100),
                        'is_active' => 1,
                    ]);
                    $productSizeIds[] = $ps->id;
                }
            }
        }

        // ==========================================
        // seed data GIỎ HÀNG 
        // ==========================================
        foreach ($khachHangIds as $userId) {
            $cartCount = $faker->numberBetween(0, 3);
            for ($i = 0; $i < $cartCount; $i++) {
                CartItem::create([
                    'user_id' => $userId,
                    'product_size_id' => $faker->randomElement($productSizeIds),
                    'quantity' => $faker->numberBetween(1, 3),
                ]);
            }
        }

        // ==========================================
        //  seed data ĐƠN HÀNG, chi tiết đơn hàng, THANH TOÁN ONLINE
        // ==========================================
        for ($i = 1; $i <= 10; $i++) {
            $randomUserId = $faker->randomElement($khachHangIds); 
            $deliveryStatus = $faker->randomElement(['ChoXuLy', 'DangXuLy', 'DangGiao', 'DaGiao', 'DaHuy']);
            $paymentMethod = $faker->randomElement(['COD', 'Online']);
            $shippingFee = 30000;
            $discount = $faker->randomElement([0, 20000, 50000]);

           
            if ($paymentMethod === 'Online' || $deliveryStatus === 'DaGiao') {
                $paymentStatus = 'DaThanhToan';
            } else {
                $paymentStatus = 'ChuaThanhToan';
            }

            $order = Order::create([
                'user_id' => $randomUserId,
                'shipping_name' => $faker->name, 
                'shipping_address' =>  $faker->address,
                'shipping_phone' => $faker->phoneNumber,
                'subtotal' => 0, 
                'shipping_fee' => $shippingFee,
                'discount_amount' => $discount,
                'total_amount' => 0, 
                'delivery_status' => $deliveryStatus,
                'payment_method' => $paymentMethod,
                'payment_status' => $paymentStatus,
            ]);

            $itemCount = $faker->numberBetween(1, 4);
            $subtotal = 0;

            for ($j = 0; $j < $itemCount; $j++) {
                $randomSizeId = $faker->randomElement($productSizeIds);
                
                $ps = ProductSize::with('product')->find($randomSizeId);
                $unitPrice = $ps->product->base_price + $ps->extra_price;
                $qty = $faker->numberBetween(1, 3);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_size_id' => $randomSizeId,
                    'quantity' => $qty,
                    'price' => $unitPrice,
                ]);

                $subtotal += ($unitPrice * $qty);
            }

            $totalAmount = $subtotal + $shippingFee - $discount;
            if ($totalAmount < 0) $totalAmount = 0;

            $order->update([
                'subtotal' => $subtotal,
                'total_amount' => $totalAmount
            ]);

            if ($paymentMethod === 'Online') {
                OnlinePayment::create([
                    'order_id' => $order->id,
                    'transaction_id' => 'VNPT' . strtoupper(uniqid()),
                    'payment_status' => 'ThanhToanThanhCong',
                    'amount' => $totalAmount,
                ]);
            }
        }
    }
}