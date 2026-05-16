<!DOCTYPE html>
<html lang="vi" class="scroll-smooth">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Lycoria')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@300;400;500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- ✅ ĐIỀU KIỆN 1: @stack styles phải có ở đây --}}
    @stack('styles')

    {{-- ✅ ĐIỀU KIỆN 2: AlpineJS phải được load --}}
    {{-- Ẩn flash Alpine trước khi JS chạy --}}
    <style>[x-cloak]{display:none!important}</style>
</head>
<body>

    @include('partials.navbar')

    {{-- ✅ ĐIỀU KIỆN 3: @yield('content') phải có ở đây --}}
    @yield('content')

    @include('partials.footer')

    {{-- ✅ ĐIỀU KIỆN 4: @stack scripts phải có ở đây --}}
    @stack('scripts')

    {{-- Chatbox AI — chỉ hiện khi đã đăng nhập --}}
    @auth
        @include('partials.chatbox')
    @endauth

</body>
</html>