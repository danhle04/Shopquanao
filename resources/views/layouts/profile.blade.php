<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tài khoản - KINETIC ROOTS')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F7F6F2] text-[#1a1a1a] font-sans antialiased"
      data-session-error="{{ session('error') }}"
      data-session-success="{{ session('success') }}">

    <div class="flex flex-col md:flex-row min-h-screen">
        
        <aside class="w-full md:w-72 bg-[#F0EFE9] border-r border-[#DCDAD2] flex flex-col items-center py-10 px-4">
            
            @php
                $nameParts = explode(' ', Auth::user()->name);
                $initials = '';
                foreach (array_slice($nameParts, -2) as $part) { // Lấy tối đa 2 từ cuối
                    $initials .= mb_strtoupper(mb_substr($part, 0, 1, 'UTF-8'), 'UTF-8');
                }
            @endphp

            <div class="w-24 h-24 bg-[#e63946] text-white rounded-full flex items-center justify-center text-3xl font-bold mb-4 shadow-md">
                {{ $initials }}
            </div>
            
            <h2 class="text-lg font-extrabold uppercase text-center  mb-10">{{ Auth::user()->name }}</h2>
            <!-- <p class="text-xs text-[#e63946] font-bold mt-1 mb-10 uppercase tracking-widest">Rebel Since {{ Auth::user()->created_at->format('Y') }}</p> -->

            <nav class="w-full space-y-2 flex-grow">
                @if(Auth::user()->role === 'Admin')
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-6 py-3 rounded-lg font-bold text-sm text-gray-700 bg-white border border-gray-200 hover:bg-gray-100 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10.5 12 3l9 7.5M5 9v11h14V9M9 20v-6h6v6"></path></svg>
                        Về trang quản trị
                    </a>
                @endif

                <a href="{{ route('profile.index') }}" class="flex items-center gap-3 px-6 py-3 rounded-lg font-bold text-sm transition-colors {{ request()->routeIs('profile.index') ? 'bg-[#e63946] text-white' : 'text-gray-600 hover:bg-[#e63946]/10 hover:text-[#e63946]' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    Hồ sơ
                </a>
                
                <a href="{{ route('customer.orders.index') }}" class="flex items-center gap-3 px-6 py-3 rounded-lg font-bold text-sm text-gray-600 hover:bg-[#e63946]/10 hover:text-[#e63946] transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    Đơn hàng
                </a>

                <a href="{{ route('profile.password.form') }}" class="flex items-center gap-3 px-6 py-3 rounded-lg font-bold text-sm transition-colors {{ request()->routeIs('profile.password.form') ? 'bg-[#e63946] text-white' : 'text-gray-600 hover:bg-[#e63946]/10 hover:text-[#e63946]' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Mật khẩu
                </a>

                <a href="{{ route('products.index') }}" class="flex items-center gap-3 px-6 py-3 rounded-lg font-bold text-sm text-gray-600 hover:bg-[#e63946]/10 hover:text-[#e63946] transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Tiếp tục mua sắm
                </a>
            </nav>

            <a href="{{ route('logout') }}" class="w-full flex items-center gap-3 px-6 py-3 text-[#e63946] font-bold text-sm hover:bg-[#e63946]/10 rounded-lg transition-colors mt-auto">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Đăng xuất
            </a>
        </aside>

        <main class="flex-1 p-6 md:p-12">
            @yield('content')
        </main>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const body = document.body;
            const sessionError = body.getAttribute('data-session-error');
            const sessionSuccess = body.getAttribute('data-session-success');

            if (sessionError) {
                Swal.fire({ icon: 'error', title: 'Lỗi', text: sessionError, confirmButtonColor: '#1a1a1a' });
            }
            if (sessionSuccess) {
                Swal.fire({ icon: 'success', title: 'Thành công!', text: sessionSuccess, confirmButtonColor: '#1a1a1a' });
            }
        });

        function togglePassword(inputId, closedIconId, openIconId) {
            const input = document.getElementById(inputId);
            const closedIcon = document.getElementById(closedIconId);
            const openIcon = document.getElementById(openIconId);
            if (input.type === 'password') {
                input.type = 'text'; closedIcon.style.display = 'none'; openIcon.style.display = 'block';
            } else {
                input.type = 'password'; closedIcon.style.display = 'block'; openIcon.style.display = 'none';
            }
        }
    </script>

    @include('chatbot.chatbot')
</body>
</html>
