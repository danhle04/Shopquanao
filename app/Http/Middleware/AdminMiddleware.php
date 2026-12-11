<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // Kiểm tra nếu đã đăng nhập VÀ có quyền Admin
        if (Auth::check() && Auth::user()->role === 'Admin') {
            return $next($request);
        }

        // Nếu không phải admin, đá về trang chủ kèm thông báo lỗi
        return redirect()->route('home')->with('error', 'Bạn không có quyền truy cập khu vực Admin.');
    }
}
