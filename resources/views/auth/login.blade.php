@extends('layouts.auth')

@section('title', 'Đăng nhập - KINETIC ROOTS')

@section('content')
    <h2 class="text-sm font-bold text-[#e63946] uppercase tracking-wider mb-2">Đăng Nhập</h2>
    <h2 class="text-3xl font-extrabold uppercase mb-6">Chào Mừng Trở Lại</h2>
    
    <form action="{{ route('login.submit') }}" method="POST" class="space-y-4">
        @csrf
        <div>
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@gmail.com" class="w-full bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg p-3 outline-none focus:border-gray-500 transition-colors">
        </div>

        <div class="relative">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Mật khẩu</label>
            <input type="password" id="login-password" name="password"  class="w-full bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg p-3 outline-none focus:border-gray-500 transition-colors" >
            
            <button type="button" onclick="togglePassword('login-password', 'login-eye-closed', 'login-eye-open')" class="absolute right-3 top-9 text-gray-500 hover:text-black cursor-pointer">
                <svg id="login-eye-closed" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                <svg id="login-eye-open" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
            </button>
        </div>

        <div class="text-right">
            <a href="#" class="text-xs font-bold text-[#e63946] hover:underline cursor-pointer">QUÊN MẬT KHẨU?</a>
        </div>

        <button type="submit" class="w-full bg-[#181818] text-white font-bold uppercase rounded-lg py-4 hover:bg-black transition-colors cursor-pointer">Đăng nhập</button>
    </form>

    <div class="flex items-center my-6">
        <div class="flex-grow border-t border-[#DCDAD2]"></div>
        <span class="mx-4 text-xs font-bold text-gray-400 uppercase">HOẶC</span>
        <div class="flex-grow border-t border-[#DCDAD2]"></div>
    </div>

    <a href="{{ route('google.login') }}" class="w-full flex items-center justify-center gap-2 bg-[#EBE9E0] text-black font-bold uppercase rounded-lg py-4 hover:bg-[#dedcd3] transition-colors cursor-pointer">
        <svg class="w-5 h-5" viewBox="0 0 24 24"><path fill="#EA4335" d="M5.266 9.765A7.077 7.077 0 0112 4.909c1.69 0 3.218.6 4.418 1.582L19.91 3C17.782 1.145 15.055 0 12 0 7.27 0 3.198 2.698 1.24 6.65l4.026 3.115Z"/><path fill="#34A853" d="M16.04 18.013c-1.09.703-2.474 1.078-4.04 1.078a7.077 7.077 0 01-6.723-4.823l-4.04 3.067A11.965 11.965 0 0012 24c2.933 0 5.735-1.043 7.834-3l-3.793-2.987Z"/><path fill="#4A90E2" d="M19.834 21c2.195-2.048 3.62-5.096 3.62-9 0-.71-.109-1.473-.272-2.182H12v4.637h6.436c-.317 1.559-1.16 2.766-2.395 3.558L19.834 21Z"/><path fill="#FBBC05" d="M5.277 14.268A7.12 7.12 0 014.909 12c0-.782.125-1.533.357-2.235L1.24 6.65A11.934 11.934 0 000 12c0 1.92.445 3.73 1.237 5.335l4.04-3.067Z"/></svg>
        Đăng Nhập Với Google
    </a>

    <div class="mt-8 text-center text-sm">
        <span class="text-gray-400">Nếu bạn mới biết đến cửa hàng?</span>
        <a href="{{ route('register.form') }}" class="font-bold hover:underline ml-1 cursor-pointer">ĐĂNG KÝ</a>
    </div>
@endsection