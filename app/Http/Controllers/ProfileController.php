<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class ProfileController extends Controller
{
    //  Hiển thị thông tin Profile
    public function index()
    {
        // Sử dụng Eloquent ORM lấy user đang đăng nhập
        $user = Auth::user();
        $shippingRewards = $user->promotions()
            ->where('discount_type', 'shipping')
            ->where('used_count', 0)
            ->where('is_active', true)
            ->where(function ($query) { $query->whereNull('ends_at')->orWhere('ends_at', '>=', now()); })
            ->orderByDesc('created_at')
            ->get();

        $profileData = [
            'name'         => $user->name ?? '',
            'email'        => $user->email ?? '',
            'phone_number' => $user->phone_number ?? '',
            'birth_date'   => $user->birth_date ?? '',
            'gender'       => $user->gender ?? '',
            'age'          => $user->age ?? '',
            'address'      => $user->address ?? '',
        ];

        return view('profile.index', compact('profileData', 'shippingRewards'));
    }

    
    // Cập nhật thông tin cá nhân 
    public function updateProfile(Request $request)
    {
        $user = User::find(Auth::id());

        $validatedData = $request->validate([
            'name'         => 'required|string|max:255',
            'phone_number' => ['nullable', 'regex:/^0[0-9]{9}$/'],
            'birth_date'   => 'nullable|date',
            'gender'       => 'nullable|in:nam,nữ,khác',
            'age'          => 'nullable|integer|max:200', 
            'address'      => 'nullable|string|max:500',
        ], [
            'name.required'      => 'Họ tên không được để trống.',
            'phone_number.regex' => 'Số điện thoại phải có đúng 10 chữ số và bắt đầu bằng số 0.',
            'birth_date.date'    => 'Ngày sinh không đúng định dạng.',
            'gender.in'          => 'Giới tính chỉ hợp lệ khi là: nam, nữ, hoặc khác.',
            'age.integer'        => 'Tuổi chỉ được phép nhập số.',
            'age.max'            => 'Tuổi không hợp lệ (phải nhỏ hơn 201).',
        ]);

        $user->update($validatedData);

        return redirect()->back()->with('success', 'Cập nhật thông tin cá nhân thành công!');
    }

    // Cập nhật mật khẩu
    public function updatePassword(Request $request)
    {
        $user = User::find(Auth::id());

        if (!$user) {
            return redirect()->back()->with('error', 'Tài khoản không tồn tại.');
        }


        $request->validate([
            'current_password' => 'required',
            'new_password'     => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'new_password.required'     => 'Vui lòng nhập mật khẩu mới.',
            'new_password.min'          => 'Mật khẩu mới phải có ít nhất 8 ký tự.',
            'new_password.confirmed'    => 'Xác nhận mật khẩu mới không khớp.',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return redirect()->back()->with('error', 'Mật khẩu hiện tại không hợp lệ.');
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->back()->with('success', 'Cập nhật mật khẩu thành công!');
    }
}
