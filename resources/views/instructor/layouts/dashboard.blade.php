<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'لوحة تحكم المدرب')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap 5 RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    <!-- Arabic Font -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f8f9fa;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            min-height: 100vh;
            position: fixed;
            top: 0;
            right: 0;
            background-color: #212529;
            z-index: 1030;
        }

        .sidebar .nav-link {
            color: #ced4da;
            border-radius: 0.5rem;
            padding: 0.75rem 1rem;
            transition: background-color 0.2s;
        }

        .sidebar .nav-link:hover {
            background-color: #343a40;
            color: #fff;
        }

        .sidebar .nav-link.active {
            background-color: #0d6efd;
            color: #fff;
            font-weight: 600;
        }

        /* Main content */
        .main-content {
            margin-right: 280px;
            min-height: 100vh;
        }

        /* Mobile */
        @media (max-width: 992px) {
            .sidebar {
                right: -280px;
                transition: right 0.3s ease;
            }

            .sidebar.show {
                right: 0;
            }

            .main-content {
                margin-right: 0;
            }

            .overlay {
                display: none;
                position: fixed;
                inset: 0;
                background: rgba(0,0,0,0.5);
                z-index: 1020;
            }

            .overlay.show {
                display: block;
            }
        }
    </style>

    @stack('styles')
    @vite(['resources/js/app.js'])
</head>

<body>

<!-- Overlay (Mobile) -->
<div id="overlay" class="overlay" onclick="toggleSidebar()"></div>

<!-- Sidebar -->
<aside id="sidebar" class="sidebar p-3 text-white">
    <div class="text-center mb-4">
        <h3 class="fw-bold">تقني</h3>
        <small class="text-secondary">لوحة تحكم المدرب</small>
    </div>

    <ul class="nav nav-pills flex-column gap-1">

        <!-- الرئيسية -->
        <li class="nav-item">
            <a href="{{ route('instructor.home') }}"
               class="nav-link {{ request()->routeIs('instructor.home') ? 'active' : '' }}">
                <i class="fas fa-home ms-2"></i> الرئيسية
            </a>
        </li>

        <!-- كورساتي -->
        <li class="nav-item">
            <a href="{{ route('instructor.courses.index') }}"
               class="nav-link {{ request()->routeIs('instructor.courses.index') ? 'active' : '' }}">
                <i class="fas fa-book ms-2"></i> كورساتي
            </a>
        </li>

        <!-- إضافة كورس -->
        <li class="nav-item">
            <a href="{{ route('instructor.courses.create') }}"
               class="nav-link {{ request()->routeIs('instructor.courses.create') ? 'active' : '' }}">
                <i class="fas fa-plus-circle ms-2"></i> إضافة كورس
            </a>
        </li>

        <!-- إدارة محتوى الكورس (بديل إضافة درس) -->
        <li class="nav-item">
            <a href="{{ route('instructor.lessons.manage') }}"
               class="nav-link {{ request()->routeIs('instructor.lessons.manage') ? 'active' : '' }}">
                <i class="fas fa-video ms-2"></i> إدارة محتوى الكورس
            </a>
        </li>

        <!-- المحفظة -->
        <li class="nav-item">
            <a href="{{ route('instructor.wallet.index') }}"
               class="nav-link {{ request()->routeIs('instructor.wallet.*') ? 'active' : '' }}">
                <i class="fas fa-wallet ms-2"></i> المحفظة
            </a>
        </li>

        <!-- التقييمات -->
        <li class="nav-item">
            <a href="{{ route('instructor.reviews.index') }}"
               class="nav-link {{ request()->routeIs('instructor.reviews.index') ? 'active' : '' }}">
                <i class="fas fa-star ms-2"></i> التقييمات
            </a>
        </li>

        <!-- الملف الشخصي -->
        <li class="nav-item">
            <a href="{{ route('profile.show') }}"
               class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="fas fa-user ms-2"></i> الملف الشخصي
            </a>
        </li>
    </ul>

    <hr class="text-secondary">

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-outline-danger w-100">
            <i class="fas fa-sign-out-alt ms-2"></i> تسجيل الخروج
        </button>
    </form>
</aside>

<!-- Main Content -->
<div class="main-content">

    <!-- Top Bar -->
    <nav class="navbar navbar-light bg-white shadow-sm px-4">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-outline-secondary d-lg-none" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>

            <span class="fw-bold fs-5">
                @yield('page-title', 'لوحة التحكم')
            </span>
        </div>

        <span class="text-muted">
            مرحباً، {{ auth()->user()->full_name ?? auth()->user()->name }}
        </span>
    </nav>

    <!-- Page Content -->
    <main class="container-fluid py-4">
        @yield('content')
    </main>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
        document.getElementById('overlay').classList.toggle('show');
    }
</script>

@stack('scripts')
</body>
</html>
