<?php


use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;

use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatbotController;

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\Admin\PromotionController;

// Server-to-server payment confirmation from VNPAY (must be public).
Route::get('/vnpay/ipn', [OrderController::class, 'vnpayIpn'])->name('vnpay.ipn');

// route đã đăng nhập
Route::middleware('auth')->group(function () {

    // Profile thông tin khách hàng
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile/update', [ProfileController::class, 'updateProfile'])->name('profile.update');

    // giỏ hàng
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
    Route::put('/cart/update/{id}', [CartController::class, 'updateQuantity'])->name('cart.update');
    Route::delete('/cart/remove/{id}', [CartController::class, 'removeItem'])->name('cart.remove');

    // checkout
    Route::get('/checkout', [OrderController::class, 'checkoutPage'])->name('checkout.index');
    Route::post('/checkout', [OrderController::class, 'checkout'])->name('checkout.process');
    Route::post('/checkout/promotion', [OrderController::class, 'applyPromotion'])->name('checkout.promotion.apply');
    Route::delete('/checkout/promotion', [OrderController::class, 'removePromotion'])->name('checkout.promotion.remove');
    Route::get('/checkout/success', [OrderController::class, 'checkoutSuccess'])->name('checkout.success');

    // order khách hàng
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('customer.orders.index');
    Route::get('/my-orders/{id}', [OrderController::class, 'orderDetail'])->name('customer.orders.show');
    Route::post('/my-orders/{id}/cancel', [OrderController::class, 'cancelOrder'])->name('customer.orders.cancel');
    Route::post('/my-orders/{id}/reorder', [OrderController::class, 'reorder'])->name('customer.orders.reorder');
    Route::post('/products/{product}/reviews', [ProductReviewController::class, 'store'])->name('products.reviews.store');

    // profile cập nhật mật khẩu
    Route::get('/profile/password', function () {
        return view('profile.password');
    })->name('profile.password.form');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // profile đăng xuất
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
});


Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/tai-khoan', [AdminController::class, 'accounts'])->name('accounts.index');
    Route::get('/tai-khoan/{user}', [AdminController::class, 'showAccount'])->name('accounts.show');
    Route::get('/tai-khoan/{user}/sua', [AdminController::class, 'editAccount'])->name('accounts.edit');
    Route::put('/tai-khoan/{user}', [AdminController::class, 'updateAccount'])->name('accounts.update');
    Route::patch('/tai-khoan/{user}/trang-thai', [AdminController::class, 'toggleAccountStatus'])->name('accounts.toggle-status');
    Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::put('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.updateStatus');

    // Quản lý danh mục
    Route::resource('categories', CategoryController::class)
        ->except(['show']);

    // Quản lý sản phẩm
    Route::resource('products', ProductController::class)
        ->except(['show']);
    Route::resource('promotions', PromotionController::class)->except(['show']);
    });

// route chưa đăng nhập
Route::middleware('guest')->group(function () {
    //-----------------Đăng nhập và đăng ký--------------------
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register.form');

    // login, logister bình thường.
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

    // OTP
    Route::get('/verify-otp', [AuthController::class, 'showOtpForm'])->name('otp.form');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('otp.submit');

    // đăng nhập bằng google
    Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
    Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

});



// ROUTE DÀNH CHO CHATBOT
// Giới hạn 10 tin nhắn / 1 phút để chống spam.
Route::middleware('throttle:10,1')->group(function () {
    Route::post('/chatbot/send', [ChatbotController::class, 'sendMessage'])->name('chatbot.send');
});

Route::get('/', [CustomerController::class, 'home'])->name('home');
Route::get('/san-pham', [CustomerController::class, 'products'])->name('products.index');
Route::get('/products/{id}', [CustomerController::class, 'show'])->name('products.show');
// Route::get('/', [CustomerController::class, 'home'])->name('home');
// Route::get('/san-pham', [CustomerController::class, 'products'])->name('products.index');


// /*
// |--------------------------------------------------------------------------
// | Admin Routes
// |--------------------------------------------------------------------------
// | Prefix: /admin
// | Middleware: auth + check role Admin (thêm middleware role sau khi có auth)
// |
// */
// Route::prefix('admin')->name('admin.')->group(function () {

    
// });

