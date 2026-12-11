<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Xác thực - KINETIC ROOTS')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F7F6F2] text-[#1a1a1a] font-sans antialiased min-h-screen flex items-center justify-center p-4"
      data-errors="{{ $errors->any() ? implode('<br>', $errors->all()) : '' }}"
      data-session-error="{{ session('error') }}"
      data-session-success="{{ session('success') }}">

    <div class="w-full max-w-md bg-[#F7F6F2] border border-[#DCDAD2] shadow-2xl rounded-2xl p-6 sm:p-10 relative">
        @yield('content')
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const body = document.body;
            const errorMsg = body.getAttribute('data-errors');
            const sessionError = body.getAttribute('data-session-error');
            const sessionSuccess = body.getAttribute('data-session-success');

            if (errorMsg) {
                Swal.fire({ 
                    icon: 'error', 
                    title: 'Đã có lỗi xảy ra', 
                    html: errorMsg, 
                    confirmButtonColor: '#1a1a1a' 
                });
            }

            if (sessionError) {
                Swal.fire({ 
                    icon: 'error', 
                    title: 'Lỗi', 
                    text: sessionError, 
                    confirmButtonColor: '#1a1a1a' 
                });
            }
            
            if (sessionSuccess) {
                Swal.fire({ 
                    icon: 'success', 
                    title: 'Thành công!', 
                    text: sessionSuccess, 
                    confirmButtonColor: '#1a1a1a' 
                });
            }
        });

        function togglePassword(inputId, closedIconId, openIconId) {
            const input = document.getElementById(inputId);
            const closedIcon = document.getElementById(closedIconId);
            const openIcon = document.getElementById(openIconId);

            if (input.type === 'password') {
                input.type = 'text';
                closedIcon.style.display = 'none';
                openIcon.style.display = 'block';
            } else {
                input.type = 'password';
                closedIcon.style.display = 'block';
                openIcon.style.display = 'none';
            }
        }
    </script>
</body>
</html>