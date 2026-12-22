<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use App\Support\FreeShippingReward;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // Đăng nhập
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Vui lòng nhập email.',
            'email.email' => 'Định dạng email không hợp lệ.',
            'password.required' => 'Vui lòng nhập mật khẩu.',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $user = Auth::user();
            
            if ($user->role === 'Admin') {
                return redirect()->intended('/admin')->with('success', 'Đăng nhập trang quản trị thành công!');
            }
            
            return redirect()->intended('/')->with('success', 'Đăng nhập thành công!');
        }

        return redirect()->back()
            ->withInput($request->only('email'))
            ->withErrors(['login_error' => 'Email hoặc mật khẩu không chính xác.']);
    }

    // Đăng xuất tài khoản
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Bạn đã đăng xuất thành công.');
    }

    // Đăng ký
    public function register(Request $request)
    {
        if ($request->filled('referral_code')) {
            $request->merge(['referral_code' => strtoupper(trim($request->referral_code))]);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required', 'string', 'email', 'max:255',
                Rule::unique('users')->whereNotNull('email_verified_at')
            ],
            'phone_number' => 'required|regex:/(0)[0-9]{9}/',
            'password' => 'required|string|min:8|confirmed', 
            'referral_code' => 'nullable|string|max:50|exists:users,referral_code',
        ], [
            'email.unique' => 'Email này đã được sử dụng và xác thực.',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'password' => Hash::make($request->password),
            'role' => 'KhachHang',
            'referred_by_user_id' => $request->filled('referral_code')
                ? User::where('referral_code', strtoupper(trim($request->referral_code)))->value('id')
                : null,
        ];

        // Tạo tài khoản ngay, không yêu cầu gửi hoặc nhập OTP.
        $existingUser = User::where('email', $request->email)->first();
        $finalData = array_merge($userData, [
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        if ($existingUser) {
            $user = $existingUser;
            if (empty($user->referral_code)) {
                $finalData['referral_code'] = $this->newReferralCode();
            }
            $user->update($finalData);
        } else {
            $user = User::create(array_merge($finalData, [
                'referral_code' => $this->newReferralCode(),
            ]));
        }

        if ($user->referred_by_user_id) {
            FreeShippingReward::issue($user, 'WELCOME');
            FreeShippingReward::issue($user->referrer, 'FRIEND');
        }

        session()->forget(['verify_email', 'verify_otp', 'otp_expires_at', 'temp_user_data']);

        return redirect()->route('login')->with('success', 'Đăng ký tài khoản thành công! Vui lòng đăng nhập.');
    }

    public function showOtpForm()
    {
        if (!session('verify_email')) return redirect()->route('register.form');
        return view('auth.otp');
    }

    // xử lý OTP người dùng nhập
    public function verifyOtp(Request $request)
    {
        $inputOtp = implode('', $request->otp); 
        $sessionOtp = session('verify_otp');
        $expiresAt = session('otp_expires_at');
        $userData = session('temp_user_data');

        if (!$sessionOtp || !$userData) {
            return redirect()->route('register.form')->with('error', 'Phiên đăng ký không hợp lệ hoặc đã kết thúc. Vui lòng thử lại.');
        }

        if (now()->greaterThan($expiresAt)) {
            session()->forget(['verify_email', 'verify_otp', 'otp_expires_at', 'temp_user_data']);
            return redirect()->route('register.form')->with('error', 'Mã OTP đã hết hạn sau 2 phút. Vui lòng đăng ký lại.');
        }

        if ($inputOtp == $sessionOtp) {
            
           
            $user = User::where('email', $userData['email'])->first();

            if ($user) {
                // Nếu đã có tài khoản, BỎ trường email trước khi cập nhật 
                unset($userData['email']);

                $finalData = array_merge($userData, [
                    'is_active' => 1,
                    'email_verified_at' => now()
                ]);

                $user->update($finalData);
            } else {
                $finalData = array_merge($userData, [
                    'is_active' => 1,
                    'email_verified_at' => now()
                ]);
                
                $user = User::create(array_merge($finalData, [
                    'referral_code' => $this->newReferralCode(),
                ]));

                if ($user->referred_by_user_id) {
                    FreeShippingReward::issue($user, 'WELCOME');
                    FreeShippingReward::issue($user->referrer, 'FRIEND');
                }
            }
            
            session()->forget(['verify_email', 'verify_otp', 'otp_expires_at', 'temp_user_data']);

            return redirect()->route('login')->with('success', 'Đăng ký tài khoản thành công! Vui lòng đăng nhập.');
        }

        return redirect()->back()->with('error_otp', 'Mã OTP không chính xác. Vui lòng thử lại!');
    }

    private function newReferralCode(): string
    {
        do {
            $code = 'KR' . strtoupper(Str::random(8));
        } while (User::where('referral_code', $code)->exists());

        return $code;
    }
}
