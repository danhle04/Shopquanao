# Thiết kế cơ sở dữ liệu

Tài liệu này mô tả các bảng nghiệp vụ được tạo bởi `database/migrations`. Khi chạy local theo README, ứng dụng dùng SQLite; các kiểu dữ liệu dưới đây viết theo kiểu Laravel Schema Builder và được chuyển thành kiểu tương ứng của driver đang dùng.

## Sơ đồ quan hệ

```mermaid
erDiagram
    USERS ||--o{ CART_ITEMS : owns
    PRODUCT_SIZES ||--o{ CART_ITEMS : selected_in
    CATEGORIES ||--o{ PRODUCTS : contains
    PRODUCTS ||--o{ PRODUCT_SIZES : offers
    PRODUCTS ||--o{ PRODUCT_IMAGES : has
    USERS ||--o{ ORDERS : places
    ORDERS ||--o{ ORDER_ITEMS : contains
    PRODUCT_SIZES ||--o{ ORDER_ITEMS : ordered_as
    ORDERS ||--o| ONLINE_PAYMENTS : records
    PROMOTIONS ||--o{ ORDERS : applied_to
    PRODUCTS ||--o{ PRODUCT_REVIEWS : receives
    USERS ||--o{ PRODUCT_REVIEWS : writes
```

`cart_items` nối người dùng với kích thước sản phẩm trong giỏ. `order_items` nối đơn hàng với kích thước sản phẩm đã đặt.

## Các bảng nghiệp vụ

### `users` — tài khoản

| Cột | Kiểu | Ràng buộc / ý nghĩa |
| --- | --- | --- |
| `id` | BIGINT, tự tăng | Khóa chính |
| `email` | VARCHAR(255) | Bắt buộc, duy nhất |
| `password` | VARCHAR(255) | Bắt buộc; ứng dụng lưu mật khẩu đã băm |
| `role` | ENUM | `Admin` hoặc `KhachHang` |
| `name` | VARCHAR(255) | Tên người dùng |
| `gender` | VARCHAR(10), nullable | Giới tính |
| `age` | TINYINT UNSIGNED, nullable | Tuổi |
| `birth_date` | DATE, nullable | Ngày sinh |
| `phone_number` | VARCHAR(20), nullable | Số điện thoại |
| `address` | VARCHAR(500), nullable | Địa chỉ |
| `is_active` | BOOLEAN | Mặc định `1` |
| `email_verified_at` | TIMESTAMP, nullable | Thời điểm xác minh email |
| `remember_token` | VARCHAR(100), nullable | Token ghi nhớ đăng nhập của Laravel |
| `created_at`, `updated_at` | TIMESTAMP | Laravel timestamps |

### `categories` — danh mục sản phẩm

| Cột | Kiểu | Ràng buộc / ý nghĩa |
| --- | --- | --- |
| `id` | BIGINT, tự tăng | Khóa chính |
| `name` | VARCHAR(255) | Tên danh mục |
| `is_active` | BOOLEAN | Mặc định `1`; bật/tắt hiển thị |
| `created_at`, `updated_at` | TIMESTAMP | Laravel timestamps |

### `products` — sản phẩm

| Cột | Kiểu | Ràng buộc / ý nghĩa |
| --- | --- | --- |
| `id` | BIGINT, tự tăng | Khóa chính |
| `category_id` | BIGINT | FK → `categories.id`, xóa danh mục thì xóa sản phẩm liên quan |
| `name` | VARCHAR(255) | Tên sản phẩm |
| `base_price` | DECIMAL(10,2) | Giá cơ bản, chưa cộng phụ phí kích thước |
| `description` | TEXT, nullable | Mô tả |
| `is_active` | BOOLEAN | Mặc định `1` |
| `created_at`, `updated_at` | TIMESTAMP | Laravel timestamps |

### `product_sizes` — kích thước và tồn kho

| Cột | Kiểu | Ràng buộc / ý nghĩa |
| --- | --- | --- |
| `id` | BIGINT, tự tăng | Khóa chính |
| `product_id` | BIGINT | FK → `products.id`, xóa sản phẩm thì xóa kích thước |
| `name` | VARCHAR(255) | Tên kích thước, ví dụ S/M/L |
| `extra_price` | DECIMAL(10,2) | Phụ phí của kích thước |
| `stock_quantity` | INT UNSIGNED | Số lượng tồn kho |
| `is_active` | BOOLEAN | Mặc định `1` |
| `created_at`, `updated_at` | TIMESTAMP | Laravel timestamps |

Giá bán ở thời điểm đặt hàng được tính bằng `products.base_price + product_sizes.extra_price`.

### `product_images` — ảnh sản phẩm

| Cột | Kiểu | Ràng buộc / ý nghĩa |
| --- | --- | --- |
| `id` | BIGINT, tự tăng | Khóa chính |
| `product_id` | BIGINT | FK → `products.id`, xóa sản phẩm thì xóa ảnh |
| `image_url` | VARCHAR(2048), nullable | URL ảnh |

> Bảng này không có `created_at`/`updated_at` trong migration hiện tại.

### `cart_items` — dòng hàng trong giỏ

| Cột | Kiểu | Ràng buộc / ý nghĩa |
| --- | --- | --- |
| `id` | BIGINT, tự tăng | Khóa chính |
| `user_id` | BIGINT | FK → `users.id`, xóa user thì xóa dòng giỏ hàng |
| `product_size_id` | BIGINT | FK → `product_sizes.id`, xóa kích thước thì xóa dòng giỏ hàng |
| `quantity` | INT UNSIGNED | Số lượng |
| `created_at`, `updated_at` | TIMESTAMP | Laravel timestamps |

Ràng buộc unique ghép trên (`user_id`, `product_size_id`) bảo đảm mỗi khách chỉ có một dòng cho cùng một size sản phẩm.

### `orders` — đơn hàng

| Cột | Kiểu | Ràng buộc / ý nghĩa |
| --- | --- | --- |
| `id` | BIGINT, tự tăng | Khóa chính |
| `user_id` | BIGINT | FK → `users.id`, xóa user thì xóa đơn hàng |
| `promotion_id` | BIGINT, nullable | FK → `promotions.id`, xóa mã thì giữ đơn và đặt FK về null |
| `promotion_code` | VARCHAR(50), nullable | Bản chụp mã khuyến mãi tại thời điểm đặt hàng |
| `shipping_name` | VARCHAR(255) | Tên người nhận |
| `shipping_address` | VARCHAR(500) | Địa chỉ nhận hàng |
| `shipping_phone` | VARCHAR(20) | Số điện thoại nhận hàng |
| `subtotal` | DECIMAL(12,2) | Tiền hàng trước phí vận chuyển/giảm giá |
| `shipping_fee` | DECIMAL(10,2) | Phí vận chuyển |
| `discount_amount` | DECIMAL(10,2) | Tiền giảm giá |
| `total_amount` | DECIMAL(12,2) | Tổng thanh toán |
| `delivery_status` | ENUM | `ChoXuLy`, `DangXuLy`, `DangGiao`, `DaGiao`, `DaHuy` |
| `payment_method` | ENUM | `COD` hoặc `Online` |
| `payment_status` | ENUM | `DaThanhToan` hoặc `ChuaThanhToan` |
| `created_at`, `updated_at` | TIMESTAMP | Laravel timestamps |

### `order_items` — chi tiết đơn hàng

| Cột | Kiểu | Ràng buộc / ý nghĩa |
| --- | --- | --- |
| `id` | BIGINT, tự tăng | Khóa chính |
| `order_id` | BIGINT | FK → `orders.id`, xóa đơn thì xóa chi tiết |
| `product_size_id` | BIGINT | FK → `product_sizes.id` |
| `quantity` | INT UNSIGNED | Số lượng đã đặt |
| `price` | DECIMAL(10,2) | Đơn giá được lưu tại lúc đặt hàng |

> Bảng này không có timestamps trong migration hiện tại.

### `online_payments` — thông tin thanh toán trực tuyến

| Cột | Kiểu | Ràng buộc / ý nghĩa |
| --- | --- | --- |
| `id` | BIGINT, tự tăng | Khóa chính |
| `order_id` | BIGINT | FK → `orders.id`, unique; xóa đơn thì xóa bản ghi thanh toán |
| `transaction_id` | VARCHAR(255) | Mã giao dịch |
| `gateway_response_code` | VARCHAR(20), nullable | Mã phản hồi VNPAY |
| `gateway_transaction_status` | VARCHAR(20), nullable | Trạng thái giao dịch VNPAY |
| `payment_status` | ENUM | `DangThanhToan`, `ThanhToanThatBai`, `ThanhToanThanhCong`; mặc định `DangThanhToan` |
| `amount` | DECIMAL(12,2) | Số tiền giao dịch |
| `created_at`, `updated_at` | TIMESTAMP | Laravel timestamps |

### `promotions` — mã khuyến mãi

Lưu mã duy nhất, loại giảm (`percent` hoặc `fixed`), giá trị giảm, mức đơn tối thiểu, mức giảm tối đa tùy chọn, giới hạn/lượt dùng, thời hạn và trạng thái bật/tắt.

### `product_reviews` — đánh giá sản phẩm

Lưu sản phẩm, khách hàng, số sao từ 1 đến 5, nhận xét và thời điểm tạo. Mỗi khách chỉ có một đánh giá cho một sản phẩm; chỉ khách đã nhận sản phẩm mới được gửi hoặc cập nhật đánh giá.

## Quan hệ Eloquent

- `Category hasMany Product`; `Product belongsTo Category`.
- `Product hasMany ProductSize` và `ProductImage`.
- `User hasMany CartItem` và `Order`.
- `CartItem belongsTo User` và `ProductSize`.
- `Order hasMany OrderItem`, belongsTo Promotion và có một OnlinePayment; `OrderItem belongsTo Order` và `ProductSize`.
- `Product hasMany ProductReview`; `ProductReview belongsTo Product` và User.
- `ProductSize belongsTo Product`, đồng thời có nhiều `CartItem` và `OrderItem`.

Các khóa ngoại dùng cascade hoặc set-null theo mục đích lưu lịch sử đơn. `users.email`, mã khuyến mãi, cặp giỏ hàng và cặp đánh giá sản phẩm/người dùng có ràng buộc duy nhất.

## Luồng dữ liệu đặt hàng

Controller tính đơn giá từ giá cơ bản và phụ phí kích thước, áp dụng mã khuyến mãi hợp lệ, lưu đơn hàng cùng chi tiết, rồi khóa và trừ tồn kho trong một database transaction. Khi tạo thanh toán VNPAY, hệ thống tạo bản ghi `online_payments`; callback hợp lệ cập nhật mã giao dịch, mã phản hồi và trạng thái giao dịch. Nếu thanh toán thất bại/hủy, hệ thống ghi nhận thất bại và hoàn tồn kho. Phương thức `VNPAYQR`/`VNBANK` từ form được lưu trong `orders.payment_method` dưới giá trị `Online`.

Mã khuyến mãi được quản trị viên tạo trong trang quản trị; khách nhập mã ở bước checkout. Đánh giá chỉ được gửi bởi tài khoản có đơn hàng đã giao sản phẩm tương ứng.

## Bảng Laravel hỗ trợ

Ngoài bảng nghiệp vụ, các migration mặc định của Laravel tạo bảng phục vụ session, password reset, cache và queue jobs (ví dụ `sessions`, `password_reset_tokens`, `cache`, `jobs`). Các bảng này không nằm trong sơ đồ nghiệp vụ phía trên.
