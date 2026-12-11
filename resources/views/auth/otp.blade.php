@extends('layouts.auth')

@section('title', 'Xác minh OTP - KINETIC ROOTS')

@section('content')
    <h2 class="text-sm font-bold text-[#e63946] uppercase tracking-wider mb-2">Xác minh</h2>
    <h1 class="text-2xl font-extrabold uppercase mb-2">Nhập mã gồm 6 chữ số</h1>
    <p class="text-sm text-gray-500 mb-6">Mã xác minh đã được gửi đến email <b>{{ session('verify_email') }}</b> của bạn.</p>
    
    @if(session('error_otp'))
        <p class="text-red-500 text-xs font-semibold mb-4">{{ session('error_otp') }}</p>
    @endif

    <form action="{{ route('otp.submit') }}" method="POST">
        @csrf
        <div class="flex justify-between gap-2 mb-6" id="otp-container">
            <input type="text" name="otp[]" maxlength="1" class="w-12 h-14 text-center text-xl font-bold bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg focus:border-gray-500 outline-none otp-input">
            <input type="text" name="otp[]" maxlength="1" class="w-12 h-14 text-center text-xl font-bold bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg focus:border-gray-500 outline-none otp-input">
            <input type="text" name="otp[]" maxlength="1" class="w-12 h-14 text-center text-xl font-bold bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg focus:border-gray-500 outline-none otp-input">
            <input type="text" name="otp[]" maxlength="1" class="w-12 h-14 text-center text-xl font-bold bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg focus:border-gray-500 outline-none otp-input">
            <input type="text" name="otp[]" maxlength="1" class="w-12 h-14 text-center text-xl font-bold bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg focus:border-gray-500 outline-none otp-input">
            <input type="text" name="otp[]" maxlength="1" class="w-12 h-14 text-center text-xl font-bold bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg focus:border-gray-500 outline-none otp-input">
        </div>

        <button type="submit" class="w-full bg-[#181818] text-white font-bold uppercase rounded-lg py-4 hover:bg-black transition-colors cursor-pointer">Xác Nhận</button>
    </form>
    
    <div class="mt-8 text-center text-sm">
        <a href="{{ route('login') }}" class="font-bold hover:underline cursor-pointer">QUAY LẠI ĐĂNG NHẬP</a>
    </div>

    <script>
        const inputs = document.querySelectorAll('.otp-input');
        inputs.forEach((input, index) => {
            input.addEventListener('keyup', function(e) {
                if (e.key >= 0 && e.key <= 9 && index < 5) inputs[index + 1].focus();
                else if (e.key === 'Backspace' && index > 0) inputs[index - 1].focus();
            });
        });
    </script>
@endsection