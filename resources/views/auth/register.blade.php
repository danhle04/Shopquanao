@extends('layouts.auth')

@section('title', 'Đăng ký - KINETIC ROOTS')

@section('content')
    @if (session('error'))
        <div class="mb-4 rounded-lg border border-red-300 bg-red-50 p-3 text-sm font-semibold text-red-700" role="alert">{{ session('error') }}</div>
    @endif
    <h2 class="text-sm font-bold text-[#e63946] uppercase tracking-wider mb-2">Đăng Ký</h2>
    <h1 class="text-4xl font-extrabold uppercase mb-6">Tạo Tài Khoản</h1>
    
    <form id="registerForm" action="{{ route('register.submit') }}" method="POST" class="space-y-4" onsubmit="return handleRegisterSubmit(event)">
        @csrf
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Họ và Tên</label>
            <input type="text" id="reg-name" name="name" value="{{ old('name') }}" required class="w-full bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg p-3 outline-none focus:border-gray-500">
            <p id="err-name" class="text-red-500 text-xs mt-1 font-semibold">@error('name') {{ $message }} @enderror</p>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Email</label>
            <input type="email" id="reg-email" name="email" value="{{ old('email') }}" required placeholder="email@gmail.com" class="w-full bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg p-3 outline-none focus:border-gray-500">
            <p id="err-email" class="text-red-500 text-xs mt-1 font-semibold">@error('email') {{ $message }} @enderror</p>
        </div>
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Số điện thoại</label>
            <input type="text" id="reg-phone" name="phone_number" value="{{ old('phone_number') }}" required placeholder="0244 567 891" class="w-full bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg p-3 outline-none focus:border-gray-500">
            <p id="err-phone" class="text-red-500 text-xs mt-1 font-semibold">@error('phone_number') {{ $message }} @enderror</p>
        </div>

        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Mã giới thiệu của bạn bè (nếu có)</label>
            <input type="text" name="referral_code" value="{{ old('referral_code') }}" maxlength="20" placeholder="Ví dụ: KRAB12CD34" class="w-full bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg p-3 outline-none focus:border-gray-500 uppercase">
            @error('referral_code') <p class="text-red-500 text-xs mt-1 font-semibold">{{ $message }}</p> @enderror
            <p class="text-xs text-gray-500 mt-1">Nhập mã người quen để cả hai nhận mã miễn phí vận chuyển.</p>
        </div>
        
        <div class="relative">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Mật khẩu</label>
            <input type="password" id="reg-password" name="password" required class="w-full bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg p-3 outline-none focus:border-gray-500" placeholder="Mật khẩu phải từ 8 ký tự trở lên" >
            <button type="button" onclick="togglePassword('reg-password', 'reg-eye-closed', 'reg-eye-open')" class="absolute right-3 top-9 text-gray-500 hover:text-black cursor-pointer">
                <svg id="reg-eye-closed" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                <svg id="reg-eye-open" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
            </button>
            <p id="err-password" class="text-red-500 text-xs mt-1 font-semibold">@error('password') {{ $message }} @enderror</p>
        </div>

        <div class="relative">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Xác nhận Mật khẩu</label>
            <input type="password" id="reg-confirm-password" name="password_confirmation" required class="w-full bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg p-3 outline-none focus:border-gray-500">
            <button type="button" onclick="togglePassword('reg-confirm-password', 'reg-confirm-eye-closed', 'reg-confirm-eye-open')" class="absolute right-3 top-9 text-gray-500 hover:text-black cursor-pointer">
                <svg id="reg-confirm-eye-closed" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                <svg id="reg-confirm-eye-open" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
            </button>
            <p id="err-confirm-password" class="text-red-500 text-xs mt-1 font-semibold"></p>
        </div>

        <button type="submit" id="btn-submit" class="w-full h-14 bg-[#181818] text-white font-bold uppercase rounded-lg hover:bg-black transition-colors cursor-pointer flex items-center justify-center disabled:opacity-70">
            <span id="btn-text">Tạo Tài Khoản</span>
            <svg id="btn-spinner" class="hidden animate-spin h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        </button>
    </form>

    <div class="mt-8 text-center text-sm">
        <a href="{{ route('login') }}" class="font-bold hover:underline cursor-pointer">QUAY LẠI TRANG ĐĂNG NHẬP</a>
    </div>

    <script>
        function handleRegisterSubmit(e) {
            // Xóa các lỗi cũ
            document.querySelectorAll('p[id^="err-"]').forEach(el => el.innerText = '');
            
            let isValid = true;
            const phone = document.getElementById('reg-phone').value;
            const password = document.getElementById('reg-password').value;
            const confirm = document.getElementById('reg-confirm-password').value;

            // Kiểm tra số điện thoại (10 số, bắt đầu bằng 0)
            const phoneRegex = /^(0)[0-9]{9}$/;
            if (!phoneRegex.test(phone)) {
                document.getElementById('err-phone').innerText = 'Số điện thoại không hợp lệ (gồm 10 số, bắt đầu là 0).';
                isValid = false;
            }

            // Kiểm tra mật khẩu (ít nhất 8 ký tự)
            if (password.length < 8) {
                document.getElementById('err-password').innerText = 'Mật khẩu phải từ 8 ký tự trở lên.';
                isValid = false;
            }

            // Kiểm tra khớp mật khẩu
            if (password !== confirm) {
                document.getElementById('err-confirm-password').innerText = 'Mật khẩu xác nhận không khớp.';
                isValid = false;
            }

            // Nếu có lỗi Frontend -> Chặn gửi form
            if (!isValid) {
                e.preventDefault();
                return false;
            }

            // Đổi giao diện nút thành Spinner
            document.getElementById('btn-text').classList.add('hidden');
            document.getElementById('btn-spinner').classList.remove('hidden');
            document.getElementById('btn-submit').disabled = true;
            
            return true;
        }
    </script>
@endsection
