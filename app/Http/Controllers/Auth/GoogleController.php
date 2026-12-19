<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Log;

class GoogleController extends Controller
{
    // Gửi yêu cầu sang Google
    public function redirectToGoogle(): RedirectResponse
    {
        if (!config('services.google.client_id') || !config('services.google.client_secret')) {
            return redirect()->route('login')->with('error', 'Đăng nhập Google chưa được cấu hình. Vui lòng thử lại sau.');
        }

        return Socialite::driver('google')->redirect();
    }

    //  Nhận dữ liệu từ Google trả về
    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $email = Str::lower(trim((string) $googleUser->getEmail()));
            $googleData = $googleUser->getRaw();

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return redirect()->route('login')->with('error', 'Google không trả về địa chỉ email hợp lệ.');
            }

            $emailVerified = (bool) ($googleData['email_verified'] ?? $googleData['verified_email'] ?? false);
            if (!$emailVerified) {
                return redirect()->route('login')->with('error', 'Email Google chưa được xác minh. Hãy xác minh email rồi thử lại.');
            }

            $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

            if ($user && !$user->is_active) {
                return redirect()->route('login')->with('error', 'Tài khoản của bạn đang bị khóa. Vui lòng liên hệ cửa hàng.');
            }

            if (!$user) {
                $user = User::create([
                    'name' => $googleUser->getName() ?: Str::before($email, '@'),
                    'email' => $email,
                    'password' => Str::random(64),
                    'role' => 'KhachHang',
                    'is_active' => 1,
                    'email_verified_at' => now(),
                    'gender' => null,
                    'age' => null,
                    'birth_date' => null,
                    'phone_number' => null,
                    'address' => null,
                ]);
            }

            Auth::login($user);
            $request->session()->regenerate();

            if ($user->role === 'Admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->intended(route('home'));
        } catch (\Exception $e) {
            Log::error('Lỗi đăng nhập Google: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Không thể đăng nhập với Google lúc này. Hãy thử lại sau ít phút.');
        }
    }
}
