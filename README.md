# KINETIC ROOTS

Ứng dụng cửa hàng quần áo xây dựng bằng Laravel. Dự án có giao diện mua sắm cho khách hàng và khu vực quản trị sản phẩm, danh mục, tài khoản và đơn hàng.

## Chức năng

- Xem danh mục, tìm kiếm và lọc sản phẩm; xem chi tiết sản phẩm, kích thước và tồn kho.
- Đăng ký bằng email OTP, đăng nhập, cập nhật hồ sơ và đăng nhập Google (cần cấu hình dịch vụ).
- Thêm sản phẩm vào giỏ, cập nhật số lượng, đặt hàng COD hoặc thanh toán VNPAY sandbox.
- Xem lịch sử đơn hàng, hủy đơn đang chờ xử lý và đặt lại đơn.
- Quản trị: dashboard, tài khoản, danh mục, sản phẩm và trạng thái đơn hàng.
- Chatbot hỗ trợ khách hàng; endpoint giới hạn 10 yêu cầu mỗi phút.

## Công nghệ

- PHP 8.2 trở lên, Laravel 12, Composer.
- SQLite để chạy nhanh ở môi trường local; Laravel cũng hỗ trợ MySQL nếu cấu hình `.env`.
- Blade, CSS, JavaScript, Vite, Tailwind CSS.
- Tích hợp tùy chọn: Resend API để gửi OTP trên Render, SMTP khi chạy local, Google OAuth, Cloudinary để lưu ảnh và VNPAY sandbox.

## Cài đặt trên Windows

Cài PHP, Composer, Node.js và npm; bảo đảm các lệnh `php`, `composer`, `node`, `npm` chạy được trong PowerShell. Sau khi clone repo, mở PowerShell tại thư mục dự án và chạy:

```powershell
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
if (-not (Test-Path .\database\database.sqlite)) {
    New-Item -ItemType File -Path .\database\database.sqlite | Out-Null
}

composer install
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Thiết lập mặc định trong `.env.example` dùng SQLite tại `database/database.sqlite`. Lệnh `migrate --seed` tạo các bảng và dữ liệu mẫu. Khi PowerShell hiện `Server running`, mở <http://127.0.0.1:8000> và giữ cửa sổ PowerShell đó mở.

Nếu chọn MySQL thay SQLite, tạo database trước rồi sửa `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` và `DB_PASSWORD` trong `.env`.

### Tích hợp ngoài (tùy chọn)

- **Email OTP:** trên Render, tạo API key Resend rồi đặt `RESEND_API_KEY`, `MAIL_FROM_ADDRESS` và `MAIL_FROM_NAME` trong Environment của dịch vụ `kinetic-roots`. Địa chỉ gửi phải là sender/domain đã xác minh trong Resend; sender thử nghiệm của Resend chỉ gửi tới địa chỉ email của chủ tài khoản. Ứng dụng gửi qua HTTPS API, vì Render Free chặn kết nối SMTP đi ra các cổng 25, 465 và 587. Ở local có thể dùng SMTP bằng các biến `MAIL_*`.
- **Google:** tạo OAuth client dạng Web application, rồi điền `GOOGLE_CLIENT_ID` và `GOOGLE_CLIENT_SECRET`. Trong Google Cloud, thêm callback `https://<địa-chỉ-web>/auth/google/callback` vào Authorized redirect URIs. Trên Render, đặt hai biến môi trường này trong dịch vụ `kinetic-roots`; ứng dụng tự dùng `RENDER_EXTERNAL_URL` để tạo callback nếu `GOOGLE_REDIRECT_URI` chưa được đặt.
- **Cloudinary:** điền `CLOUDINARY_CLOUD_NAME`, `CLOUDINARY_API_KEY`, `CLOUDINARY_API_SECRET` để tải ảnh sản phẩm lên dịch vụ.
- **VNPAY Sandbox:** điền `VNPAY_TMN_CODE`, `VNPAY_HASH_SECRET` và `VNPAY_URL` theo email cấp thông tin tích hợp của merchant. URL mặc định là `https://sandbox.vnpaytest.vn/paymentv2/vpcpay.html`. COD không cần cấu hình này.

Seeder tạo tài khoản demo `admin1@gmail.com` và `admin2@gmail.com` với mật khẩu `123456`. Đây chỉ là tài khoản dùng thử local; hãy đổi mật khẩu và không dùng thông tin này ở môi trường thật.

`StorefrontSeeder` tạo 20 sản phẩm mẫu cho storefront và có thể chạy lại mà không nhân bản sản phẩm. Seeder này không tạo tài khoản demo.

## Cấu trúc chính

| Thư mục | Nội dung |
| --- | --- |
| `app/Http/Controllers` | Luồng nghiệp vụ khách hàng, xác thực, đơn hàng và quản trị |
| `app/Models` | Model Eloquent và quan hệ giữa các bảng |
| `routes/web.php` | Các route web |
| `resources/views` | Giao diện Blade |
| `public/css` | CSS cho trang khách hàng và quản trị |
| `database/migrations` | Định nghĩa cấu trúc bảng |
| `database/seeders` | Dữ liệu demo để chạy local |

Chi tiết các bảng và quan hệ: [DB_design.md](DB_design.md).

## Một số lỗi thường gặp

- **`php` không được nhận diện:** thêm thư mục PHP vào `PATH` hoặc mở terminal của Laragon.
- **Composer báo thiếu ZIP:** bật `extension=zip` trong `php.ini` của đúng PHP CLI đang dùng; kiểm tra file bằng `php --ini`.
- **`no such table: categories`:** chạy `php artisan migrate --seed`.
- **Thiếu `public/build/manifest.json`:** chạy `npm install` rồi `npm run build`.
- **`ERR_CONNECTION_REFUSED`:** chạy `php artisan serve` và giữ terminal mở.
- **Thiếu `APP_KEY`:** chạy `php artisan key:generate` sau khi tạo `.env`.

## Bảo mật

Không commit `.env`, database local hoặc credential thật. Chỉ điền credential vào `.env` trên máy của bạn; `.env.example` chỉ chứa placeholder.
