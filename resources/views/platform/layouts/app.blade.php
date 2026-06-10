<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'تقني | منصة التعلم')</title>
    <meta name="description" content="منصة تعليمية عربية لتعلم المهارات التقنية">

    {{-- ============ Favicons ============ --}}
    <link href="{{ asset('assets/img/favicon.png') }}" rel="icon">
    <link href="{{ asset('assets/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

    {{-- ============ Google Font ============ --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    {{-- ============ Vendor CSS ============ --}}
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/aos/aos.css') }}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

    {{-- ============ Main Template CSS ============ --}}
    <link href="{{ asset('assets/css/main.css') }}" rel="stylesheet">

    {{-- ============ Core JS (Alpine, Axios) ============ --}}
    @vite(['resources/js/app.js'])

    {{-- خط عربي --}}
    <style>
        body {
            font-family: 'Tajawal', sans-serif;
        }
    </style>

    @stack('styles')
</head>

<body class="index-page">

    {{-- ============ Header ============ --}}
    @include('platform.layouts.header')

    {{-- ============ Page Content ============ --}}
    <main class="main">
        @yield('content')
    </main>

    {{-- ============ Footer ============ --}}
    @include('platform.layouts.footer')

    {{-- ============ Scroll Top ============ --}}
    <a href="#" id="scroll-top"
       class="scroll-top d-flex align-items-center justify-content-center">
        <i class="bi bi-arrow-up-short"></i>
    </a>

    {{-- ============ Preloader ============ --}}
    <div id="preloader"></div>

    {{-- ============ Vendor JS ============ --}}
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/vendor/purecounter/purecounter_vanilla.js') }}"></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js') }}"></script>

    {{-- ============ Main JS ============ --}}
    <script src="{{ asset('assets/js/main.js') }}"></script>

    <script>
        AOS.init();
    </script>

    @stack('scripts')
</body>
</html>
