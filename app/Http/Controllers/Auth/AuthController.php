<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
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

        // Tạo mã OTP 6 số
        $otp = random_int(100000, 999999);
        
        //thời gian hết hạn OTP là 2 phút
        $phutHetHan = 2; 
        $expiresAt = now()->addMinutes($phutHetHan); 
        
        // $expiresAt = now()->addSeconds(30);
        // $thoiGianThongBao = "30 giây"; // Đổi lại text trong email

        $thoiGianThongBao = "$phutHetHan phút";

        // Lưu toàn bộ thông tin vào Session
        session([
            'temp_user_data' => $userData,
            'verify_email' => $request->email,
            'verify_otp' => $otp,
            'otp_expires_at' => $expiresAt
        ]);

        // Gửi email
        // Mail::raw("Mã xác minh tài khoản của bạn là: $otp. Mã chỉ có hiệu lực trong 2 phút.", function($msg) use ($request) {
        //     $msg->to($request->email)->subject('Xác minh tài khoản - KINETIC ROOTS');
        // });

        $htmlTemplate = "
            <div style='font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; padding: 20px;'>
                <div style='text-align: center; margin-bottom: 30px;'>
                    <h1 style='color: black; font-size: 32px; font-weight: bold; margin: 0;'>KINETIC ROOTS</h1>
                </div>
                <div style='color: #1a1a1a; font-size: 16px; line-height: 1.5;'>
                    <p>Mã xác minh tài khoản của bạn là: <strong style='font-size: 18px;'>{$otp}</strong>. Mã chỉ có hiệu lực trong {$thoiGianThongBao}.</p>
                </div>
            </div>
        ";

        try {
            $resendKey = config('services.resend.key');
            $otpMailDriver = config('services.otp.driver', $resendKey ? 'resend' : 'smtp');

            if ($otpMailDriver === 'resend') {
                if (!$resendKey) {
                    throw new \RuntimeException('RESEND_API_KEY is required when OTP_MAIL_DRIVER=resend.');
                }

                $response = Http::withToken($resendKey)
                    ->acceptJson()
                    ->timeout(15)
                    ->post('https://api.resend.com/emails', [
                        'from' => config('mail.from.name') . ' <' . config('mail.from.address') . '>',
                        'to' => [$request->email],
                        'subject' => 'Xác minh tài khoản - KINETIC ROOTS',
                        'html' => $htmlTemplate,
                    ]);

                if (!$response->successful()) {
                    throw new \RuntimeException('Resend rejected the email request.');
                }
            } elseif ($otpMailDriver === 'smtp') {
                if (in_array(config('mail.default'), ['log', 'array'], true)) {
                    throw new \RuntimeException('Set MAIL_MAILER=smtp to enable SMTP delivery.');
                }

                Mail::html($htmlTemplate, function ($msg) use ($request) {
                    $msg->to($request->email)->subject('Xác minh tài khoản - KINETIC ROOTS');
                });
            } else {
                throw new \RuntimeException('OTP_MAIL_DRIVER must be resend or smtp.');
            }
        } catch (\Throwable $exception) {
            session()->forget(['verify_email', 'verify_otp', 'otp_expires_at', 'temp_user_data']);
            report($exception);

            return redirect()->back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->with('error', 'Không gửi được mã xác minh. Vui lòng kiểm tra cấu hình email rồi thử lại.');
        }

        return redirect()->route('otp.form');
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
