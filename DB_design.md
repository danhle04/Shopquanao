CÁC MỐI QUAN HỆ TRONG BẢNG:

1 users - product_sizes (n - n): 1 user sẽ có 1 hoặc nhiều sản phẩm trong giỏ và 1 sản phẩm nằm trong nhiều giỏ hàng của các users, bảng trung gian cart_items.
2 users - orders (1 - n): 1 users sẽ không có hoặc có nhiều đơn hàng, 1 đơn hàng chỉ thuộc về 1 users.
3 orders - online_payments (1 - n): 1 orders có 0, 1 hoặc nhiều online_payments với nhiều trạng thái khác nhau, 1 online_payments chỉ thuộc về 1 orders.
4 orders - product_sizes: 1 orders sẽ có 1 hoặc nhiều product_sizes và 1 product_sizes có thể nằm trong nhiều orders, thông qua bảng trung gian là order_items.
5 categories - products (1 - n): 1 categories sẽ có 1 hoặc nhiều products và 1 products chỉ thuộc về 1 danh mục.
6 products - product_sizes (1 - n): 1 products sẽ có 1 hoặc nhiều product_sizes và 1 product_sizes chỉ thuộc về 1 products.
7 products - product_images (1 - n): 1 products sẽ có 1 hoặc nhiều ảnh và 1 product_images sẽ chỉ thuộc về 1 products.

VERSION TIẾNG VIỆT:

danh sách các bảng của project quan-ao-shop:
1 người dùng
2 chi tiết giỏ hàng
3 danh mục
4 sản phẩm
5 kích thước sản phẩm
6 đơn hàng
7 chi tiết đơn hàng
8 ảnh sản phẩm.
9 thanh toán online.

thông tin thuộc tính cửa từng bảng và mô tả thuộc tính

người dùng:

- id (not nul, tự tăng)
- email (not null, không trùng)
- mật khẩu (not null)
- role (not null ) (chỉ nhận 2 giá trị Admin và KhachHang)
- tên (not null )
- giới tính (null) (nhận các giá trị nam, nữ, khác)
- tuổi (null)
- ngày sinh (null)
- số điện thoại (null)
- địa chỉ (null)
- thời gian xác thực email (null)
- ngày bắt đầu tạo (not null )
- ngày cập nhật (not null )
- trạng thái hoạt động (not null, mặc định là 1) (nhận 2 giá trị 1 còn hoạt động, 0 tài khoản đã bị khóa)

chi tiết giỏ hàng:

- id (BIGINT UNSIGNED)
- user_id (mã người dùng, not null)
- id kích thước sản phẩm (not null)
- số lượng sản phẩm (not null)
- ngày tạo (not null)
- ngày bắt đầu cập nhật.

danh mục:

- id (not nul, tự tăng)
- tên danh mục (not null)
- trạng thái hoạt động (not null, mặc định 1) (nhận 2 giá trị 0 không còn hoạt động và 1 còn hoạt động)
- ngày tạo (not null)
- ngày cập nhật (not null)

sản phẩm:

- id (not nul, tự tăng)
- id danh mục (not null)
- tên sản phẩm (not null)
- giá mặc định (not null, giá phải >= 0) (giá khi chưa tính thêm giá tiền của kích thước sản phẩm)
- mô tả (null)
- trạng thái hoạt động (not null, mặc định 1) (nhận 2 giá trị 0 không hoạt động và 1 còn hoạt động)
- ngày tạo (not null)
- ngày cập nhật (not null)

kích thước sản phảm:

- id (not null, tự tăng)
- id sản phẩm (not null)
- tên kích thước (not null)
- giá thêm (not null, giá phải >= 0) (GIÁ THÊM KHI KÍCH THƯỚC CÙNG SẢN PHẨM NHƯNG GIÁ KHÁC NHAU)
- số lượng tồn kho (not null, giá phải >= 0)
- trạng thái hoạt động (not nul, mặc định 1) (nhận 2 giá trị 0 không hoạt động và 1 còn hoạt động)
- ngày tạo (not null)
- ngày cập nhật (not null)

ảnh sản phẩm:

- id (not null, tự tăng)
- id sản phẩm (not null)
- link ảnh sản phẩm (null)

đơn hàng

- id (not null, tự tăng)
- user_id (not null)
- tên người nhận hàng (not null)
- địa chỉ người nhận hàng (not null)
- số điện thoại nhận hàng (not null)
- tổng tiền tạm tính (not null, phải >= 0) (mô tả: giá tiền chưa tính phí vận chuyển và giảm giá).
- phí vận chuyển (not null, phải >= 0)
- giảm giá (not null, phải >= 0)
- tổng tiền đơn hàng (not null, giá phải >= 0) (mô tả: giá đã tính luôn cả phí vận chuyển và giảm giá)
- trạng thái giao hàng (not null) (chỉ nhận các giá trị ChoXuLy, DangXuLy, DangGiao, DaGiao, DaHuy)
- phương thức thanh toán (not null) (nhận vào 2 giá trị COD và Online)
- trạng thái thanh toán (DaThanhToan, ChuaThanhToan)
- ngày tạo (not null)
- ngày cập nhật (not null)

chi tiết đơn hàng:

- id
- id đơn hàng (not null )
- id kích thước sản phẩm (not null)
- số lượng (not null)
- giá tiền (not null)

thanh toán online:

- id (not null, tự tăng)
- id đơn hàng (not null)
- mã giao dịch (not null)
- trạng thái thanh toán (not null, mặc định DangThanhToan) (chỉ nhận các giá trị DangThanhToan, ThanhToanThatBai, ThanhToanThanhCong)
- số tiền thanh toán (not null, >= 0)
- ngày tạo (not null)
- ngày cập nhật (not null)

VERSION TIẾNG ANH (dùng cho database trong mysql)

danh sách các bảng của project quan-ao-shop:
1 users
2 cart_items
3 categories
4 products
5 product_sizes
6 orders
7 order_items
8 product_images
9 online_payments

thông tin thuộc tính cửa từng bảng và mô tả thuộc tính

users:

- id (not nul, tự tăng) (BIGINT UNSIGNED)
- email (not null, không trùng) (VARCHAR(255))
- password (not null, sẽ được băm) (VARCHAR(255))
- role (not null ) (chỉ nhận 2 giá trị Admin và KhachHang)
- name (not null ) (VARCHAR(255))
- gender (null) (nhận các giá trị nam, nữ, khác) (VARCHAR(10))
- age (null) (TINYINT UNSIGNED)
- birth_date (null) (DATE)
- phone_number (null) (VARCHAR(20))
- address (null) (VARCHAR(500))
- created_at (not null ) (TIMESTAMP)
- updated_at (not null ) (TIMESTAMP)
- email_verified_at (null ) (TIMESTAMP)
- is_active (not null, mặc định là 1) (nhận 2 giá trị 1 còn hoạt động, 0 tài khoản đã bị khóa) (TINYINT(1))

cart_items:

- id (BIGINT UNSIGNED)
- user_id (mã người dùng, not null) (BIGINT UNSIGNED)
- product_size_id (not null) (BIGINT UNSIGNED)
- quantity (not null) (INT UNSIGNED)
- created_at (not null) (TIMESTAMP)
- updated_at (not null) (TIMESTAMP)

categories:

- id (not nul, tự tăng) (BIGINT UNSIGNED)
- name (not null) (VARCHAR(255))
- is_active (not null, mặc định 1) (nhận 2 giá trị 0 không còn hoạt động và 1 còn hoạt động) (TINYINT(1))
- created_at (not null) (TIMESTAMP)
- updated_at (not null) (TIMESTAMP)

products:

- id (not nul, tự tăng) (BIGINT UNSIGNED)
- category_id (not null) (BIGINT UNSIGNED)
- name (not null) (VARCHAR(255))
- base_price (not null, giá phải >= 0) (giá khi chưa tính thêm giá tiền của kích thước sản phẩm) (DECIMAL(10,2))
- description (null) (TEXT)
- is_active (not null, mặc định 1) (nhận 2 giá trị 0 không hoạt động và 1 còn hoạt động) (TINYINT(1))
- created_at (not null) (TIMESTAMP)
- updated_at (not null) (TIMESTAMP)

product_sizes:

- id (not null, tự tăng) (BIGINT UNSIGNED)
- product_id (not null) (BIGINT UNSIGNED)
- name (VARCHAR(255))
- extra_price (not null, giá phải >= 0) (DECIMAL(10,2))
- stock_quantity (not null, giá phải >= 0) (INT UNSIGNED)
- is_active (not nul, mặc định 1) (nhận 2 giá trị 0 không hoạt động và 1 còn hoạt động) (TINYINT(1))
- created_at (not null) (TIMESTAMP)
- updated_at (not null) (TIMESTAMP)

product_images:

- id (not null, tự tăng) (BIGINT UNSIGNED)
- product_id (not null) (BIGINT UNSIGNED)
- image_url (null) (VARCHAR(2048))

orders:

- id (not null, tự tăng) (BIGINT UNSIGNED)
- user_id (not null) (BIGINT UNSIGNED)
- shipping_name (not null) (VARCHAR(255))
- shipping_address (not null) (VARCHAR(500))
- shipping_phone (not null) (VARCHAR(20))
- subtotal (not null, phải >= 0) (mô tả: giá tiền chưa tính phí vận chuyển và giảm giá). (DECIMAL(12,2))
- shipping_fee (not null, phải >= 0) (DECIMAL(10,2))
- discount_amount (not null, phải >= 0) (DECIMAL(10,2))
- total_amount (not null, giá phải >= 0) (mô tả: giá đã tính luôn cả phí vận chuyển và giảm giá) (DECIMAL(12,2))
- delivery_status (not null) (chỉ nhận các giá trị ChoXuLy, DangXuLy, DangGiao, DaGiao, DaHuy) (ENUM('ChoXuLy', 'DangXuLy', 'DangGiao', 'DaGiao', 'DaHuy'))
- payment_method (not null) (nhận vào 2 giá trị COD và Online) (ENUM('COD', 'Online'))
- payment_status (DaThanhToan, ChuaThanhToan) (ENUM('DaThanhToan', 'ChuaThanhToan'))
- created_at (not null) (TIMESTAMP)
- updated_at (not null) (TIMESTAMP)

order_items:

- id (BIGINT UNSIGNED)
- order_id (not null ) (BIGINT UNSIGNED)
- product_size_id (not null) (BIGINT UNSIGNED)
- quantity (not null) (INT UNSIGNED)
- price (not null) (DECIMAL(10,2))

online_payments:

- id (not null, tự tăng) (BIGINT UNSIGNED)
- order_id (not null) (BIGINT UNSIGNED)
- transaction_id (not null) (VARCHAR(255))
- payment_status (not null, mặc định DangThanhToan) (chỉ nhận các giá trị DangThanhToan, ThanhToanThatBai, ThanhToanThanhCong) ENUM('DangThanhToan', 'ThanhToanThatBai', 'ThanhToanThanhCong')
- amount (not null, >= 0) (DECIMAL(12,2))
- created_at (not null) (TIMESTAMP)
- updated_at (not null) (TIMESTAMP)
