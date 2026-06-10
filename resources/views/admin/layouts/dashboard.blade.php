<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'لوحة تحكم الأدمن')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 RTL --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    {{-- Arabic Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f3f4f6;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: #111827;
            transition: transform .3s ease;
            z-index: 1045;
        }

        .sidebar a {
            color: #d1d5db;
            text-decoration: none;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: #fff;
        }

        .sidebar .avatar {
            width: 56px;
            height: 56px;
            object-fit: cover;
            border: 2px solid #374151;
        }

        /* Mobile */
        @media (max-width: 991px) {
            .sidebar {
                transform: translateX(100%);
                position: fixed;
                top: 0;
                right: 0;
                height: 100vh;
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-right: 0 !important;
            }
        }


        /* Desktop */
        @media (min-width: 992px) {
            .main-wrapper {
                margin-right: 280px;
            }
        }
    </style>

    @stack('styles')
    @vite(['resources/js/app.js'])
</head>

<body>

{{-- ===== Mobile Overlay ===== --}}
<div id="sidebarOverlay"
     class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-none"
     onclick="toggleSidebar()"></div>

<div class="d-flex">

    {{-- ================= Sidebar ================= --}}
    <aside id="adminSidebar" class="sidebar vh-100 position-fixed top-0 start-0 d-flex flex-column">

        {{-- Brand --}}
        <div class="p-4 border-bottom border-secondary text-center">
            <h1 class="fw-bold text-white mb-0">تقني</h1>
            <small class="text-secondary">لوحة تحكم الأدمن</small>
        </div>

        {{-- Profile Quick Info --}}
        <div class="p-3 border-bottom border-secondary text-center">
            <img
                src="{{ auth()->user()->profile_picture
                    ? asset('storage/'.auth()->user()->profile_picture)
                    : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->full_name).'&background=2563eb&color=fff' }}"
                class="rounded-circle avatar mb-2"
            >
            <div class="fw-bold text-white small">
                {{ auth()->user()->full_name ?? 'Admin' }}
            </div>
            <small class="text-secondary">مدير النظام</small>
        </div>

        {{-- Navigation --}}
        <nav class="flex-grow-1 p-3 d-flex flex-column gap-2" style="overflow-y: auto; overflow-x: hidden;">

            <a href="{{ route('admin.home') }}"
               class="px-3 py-2 rounded {{ request()->routeIs('admin.home') ? 'active fw-bold' : '' }}">
                <i class="fas fa-home ms-2"></i> الرئيسية
            </a>

            <a href="{{ route('admin.categories.index') }}" class="px-3 py-2 rounded">
                <i class="fas fa-tags ms-2"></i> التصنيفات
            </a>

            <a href="{{ route('admin.users.index') }}" class="px-3 py-2 rounded">
                <i class="fas fa-users ms-2"></i> المستخدمين
            </a>

            <a href="{{ route('admin.courses.index') }}" class="px-3 py-2 rounded {{ request()->routeIs('admin.courses.*') ? 'active fw-bold' : '' }}">
                <i class="fas fa-book ms-2"></i> الكورسات
            </a>

            <a href="{{ route('admin.transactions.index') }}" class="px-3 py-2 rounded {{ request()->routeIs('admin.transactions.*') ? 'active fw-bold' : '' }}">
                <i class="fas fa-money-bill-wave ms-2"></i> المعاملات المالية
            </a>

            <a href="{{ route('admin.reviews.index') }}" class="px-3 py-2 rounded {{ request()->routeIs('admin.reviews.*') ? 'active fw-bold' : '' }}">
                <i class="fas fa-star ms-2"></i> التقييمات
            </a>

            {{-- إدارة الأرباح --}}
            <a href="{{ route('admin.earnings.platform') }}"
               class="px-3 py-2 rounded {{ request()->routeIs('admin.earnings.*') || request()->routeIs('admin.wallet.*') ? 'active fw-bold' : '' }}">
                <i class="fas fa-wallet ms-2"></i> إدارة الأرباح والمحفظة
            </a>

            <a href="{{ route('admin.instructors.index') }}" class="px-3 py-2 rounded">
                <i class="fas fa-chalkboard-teacher ms-2"></i> المدربين
            </a>

            <a href="{{ route('admin.reports.index') }}" class="px-3 py-2 rounded">
                <i class="fas fa-chart-bar ms-2"></i> التقارير
            </a>


            {{-- Profile Management --}}
            <div class="mt-auto border-top border-secondary pt-3 pb-3">
                <small class="text-secondary d-block mb-3 px-3">الحساب</small>

                <a href="{{ route('profile.show') }}" class="px-3 py-2 rounded d-block mb-2">
                    <i class="fas fa-user-cog ms-2"></i> إدارة الملف الشخصي
                </a>

                <form method="POST" action="{{ route('logout') }}" class="px-0 m-0">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100 text-start rounded py-2 d-flex align-items-center mb-0" style="border: 1px solid rgba(220, 53, 69, 0.4); background: rgba(220, 53, 69, 0.05); color: #fca5a5;">
                        <i class="fas fa-sign-out-alt ms-3 me-2"></i> تسجيل الخروج
                    </button>
                </form>
            </div>

        </nav>
    </aside>

    {{-- ================= Main ================= --}}
    <div class="flex-grow-1 main-wrapper">

        {{-- Top Bar --}}
        <header class="bg-white shadow-sm px-4 py-3 d-flex justify-content-between align-items-center">

            <div class="d-flex align-items-center gap-2">
                {{-- Mobile Toggle --}}
                <button class="btn btn-outline-secondary d-lg-none"
                        onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>

                <h5 class="mb-0 fw-bold">@yield('page-title')</h5>
            </div>

            {{-- User Dropdown --}}
            <div class="dropdown">
                <button class="btn btn-light dropdown-toggle d-flex align-items-center"
                        data-bs-toggle="dropdown">

                    <img
                        src="{{ auth()->user()->profile_picture
                            ? asset('storage/'.auth()->user()->profile_picture)
                            : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->full_name) }}"
                        class="rounded-circle ms-2"
                        style="width:36px;height:36px;object-fit:cover;">

                    <span>{{ auth()->user()->full_name ?? 'Admin' }}</span>
                </button>

                <ul class="dropdown-menu text-end">

                    <li>
                        <a class="dropdown-item" href="{{ route('profile.show') }}">
                            <i class="fas fa-user ms-2"></i> الملف الشخصي
                        </a>
                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger">
                                <i class="fas fa-sign-out-alt ms-2"></i> تسجيل الخروج
                            </button>
                        </form>
                    </li>

                </ul>
            </div>

        </header>

        {{-- Content --}}
        <main class="p-4">
            @yield('content')
        </main>

    </div>
</div>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('adminSidebar');
        const overlay = document.getElementById('sidebarOverlay');

        sidebar.classList.toggle('show');
        overlay.classList.toggle('d-none');
    }
</script>

@stack('scripts')
</body>
</html>

