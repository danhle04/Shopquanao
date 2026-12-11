<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

class GoogleController extends Controller
{
    // Gửi yêu cầu sang Google
    public function redirectToGoogle(): RedirectResponse
    {
        return Socialite::driver('google')->redirect();
    }

    //  Nhận dữ liệu từ Google trả về
    public function handleGoogleCallback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            // xem data google trả về
            // dd($googleUser);

            $email = $googleUser->getEmail();
            if (!$email) {
                return redirect('/login')->with('error', 'Không thể lấy được địa chỉ email từ tài khoản Google của bạn.');
            }

            $name = $googleUser->getName() ?? 'Thành viên mới';

            $user = User::where('email', $email)->first();

            if ($user) {   
                Auth::login($user);
            } else {
                $newUser = User::create([
                    'name' => $name,
                    'email' => $email,
                    'password' => Hash::make(Str::random(24)),
                    'role' => 'KhachHang',
                    'is_active' => 1,
                    'gender' => null,
                    'age' => null,
                    'birth_date' => null,
                    'phone_number' => null,
                    'address' => null,
                ]);
                
                Auth::login($newUser);
            }

            $loggedInUser = Auth::user();

            if ($loggedInUser->role === 'Admin') {
                return redirect('/admin'); 
            }
            
            return redirect('/');
            
        } catch (\Exception $e) {
            Log::error('Lỗi đăng nhập Google: ' . $e->getMessage());
            return redirect('/login')->with('error', 'Hệ thống đang gặp sự cố khi kết nối với Google. Vui lòng thử đăng nhập lại sau ít phút.');
        }
    }
}