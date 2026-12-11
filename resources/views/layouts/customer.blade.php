<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KINETIC ROOTS - Streetwear Lifestyle')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/customer.css') }}"> 

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('partials.customer.header')

    <main>
        @yield('content')
    </main>

    @include('partials.customer.footer')
    @include('chatbot.chatbot')
</body>
</html>
