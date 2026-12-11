@extends('layouts.profile')

@section('title', 'Thay đổi mật khẩu - KINETIC ROOTS')

@section('content')
    <h1 class="text-3xl font-extrabold uppercase mb-8">Thay Đổi Mật Khẩu</h1>

    <form id="passwordForm" action="{{ route('profile.password') }}" method="POST" class="max-w-xl space-y-6" onsubmit="return handlePasswordSubmit(event)" novalidate>
        @csrf
        @method('PUT')
        
        <div class="relative">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Mật khẩu hiện tại</label>
            <input type="password" id="curr-password" name="current_password" required class="w-full bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg p-3 outline-none focus:border-gray-500">
            <button type="button" onclick="togglePassword('curr-password', 'curr-eye-closed', 'curr-eye-open')" class="absolute right-3 top-9 text-gray-500 hover:text-black cursor-pointer">
                <svg id="curr-eye-closed" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                <svg id="curr-eye-open" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
            </button>
            <p id="err-curr-password" class="text-red-500 text-xs mt-1 font-semibold">@error('current_password') {{ $message }} @enderror</p>
        </div>

        <div class="relative">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Mật khẩu mới</label>
            <input type="password" id="new-password" name="new_password" required class="w-full bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg p-3 outline-none focus:border-gray-500">
            <button type="button" onclick="togglePassword('new-password', 'new-eye-closed', 'new-eye-open')" class="absolute right-3 top-9 text-gray-500 hover:text-black cursor-pointer">
                <svg id="new-eye-closed" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                <svg id="new-eye-open" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
            </button>
            <p id="err-new-password" class="text-red-500 text-xs mt-1 font-semibold">@error('new_password') {{ $message }} @enderror</p>
        </div>

        <div class="relative">
            <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-1">Xác nhận</label>
            <input type="password" id="conf-password" name="new_password_confirmation" required class="w-full bg-[#F0EFE9] border border-[#DCDAD2] rounded-lg p-3 outline-none focus:border-gray-500">
            <button type="button" onclick="togglePassword('conf-password', 'conf-eye-closed', 'conf-eye-open')" class="absolute right-3 top-9 text-gray-500 hover:text-black cursor-pointer">
                <svg id="conf-eye-closed" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" /></svg>
                <svg id="conf-eye-open" style="display: none;" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
            </button>
            <p id="err-conf-password" class="text-red-500 text-xs mt-1 font-semibold"></p>
        </div>

        <div class="mt-8">
            <button type="submit" id="btn-submit-pw" class="bg-[#181818] text-white font-bold uppercase rounded-lg px-8 py-3 hover:bg-black transition-colors flex items-center justify-center cursor-pointer">
                <span id="btn-text-pw">Cập nhật</span>
                <svg id="btn-spinner-pw" class="hidden animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
            </button>
        </div>
    </form>

    <script>
        function handlePasswordSubmit(e) {
            // Reset tất cả các lỗi cũ
            document.querySelectorAll('p[id^="err-"]').forEach(el => el.innerText = '');
            
            let isValid = true;
            const currPw = document.getElementById('curr-password').value.trim();
            const newPw = document.getElementById('new-password').value.trim();
            const confPw = document.getElementById('conf-password').value.trim();

            // Validate mật khẩu hiện tại
            if (!currPw) {
                document.getElementById('err-curr-password').innerText = 'Vui lòng nhập mật khẩu hiện tại.';
                isValid = false;
            }

            // Validate mật khẩu mới
            if (!newPw) {
                document.getElementById('err-new-password').innerText = 'Vui lòng nhập mật khẩu mới.';
                isValid = false;
            } else if (newPw.length < 8) {
                document.getElementById('err-new-password').innerText = 'Mật khẩu mới phải từ 8 ký tự trở lên.';
                isValid = false;
            }

            // Validate xác nhận mật khẩu
            if (!confPw) {
                document.getElementById('err-conf-password').innerText = 'Vui lòng xác nhận mật khẩu mới.';
                isValid = false;
            } else if (newPw !== confPw) {
                document.getElementById('err-conf-password').innerText = 'Mật khẩu xác nhận không khớp.';
                isValid = false;
            }

            if (!isValid) {
                e.preventDefault();
                return false;
            }

            document.getElementById('btn-text-pw').classList.add('hidden');
            document.getElementById('btn-spinner-pw').classList.remove('hidden');
            document.getElementById('btn-submit-pw').classList.add('opacity-70', 'cursor-not-allowed');
            return true;
        }
    </script>
@endsection