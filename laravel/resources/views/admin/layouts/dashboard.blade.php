<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'لوحة تحكم الأدمن')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Tailwind --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"/>

    {{-- Arabic Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Tajawal', sans-serif; }
    </style>

    @stack('styles')
</head>

<body class="bg-gray-100 min-h-screen">

<div class="relative min-h-screen">

    {{-- ================= Sidebar ================= --}}
    <aside id="sidebar"
           class="fixed top-0 right-0 h-full w-72 bg-gray-900 text-gray-200
                  transform translate-x-full lg:translate-x-0
                  transition-transform duration-300 z-50 flex flex-col">

        {{-- Logo --}}
        <div class="p-6 border-b border-gray-700 text-center">
            <h1 class="text-3xl font-extrabold text-white">تقني</h1>
            <p class="text-sm text-gray-400 mt-1">لوحة تحكم الأدمن</p>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 p-4 space-y-2 overflow-y-auto">

            <a href="{{ route('admin.home') }}"
               class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-600
               {{ request()->routeIs('admin.home') ? 'bg-blue-600 font-bold' : '' }}">
                <i class="fas fa-home ml-3"></i> الرئيسية
            </a>

            <a href="{{ route('admin.categories.index') }}"
               class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-600">
                <i class="fas fa-tags ml-3"></i> التصنيفات
            </a>

            <a href="{{ route('admin.users.index') }}"
               class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-600">
                <i class="fas fa-users ml-3"></i> المستخدمين
            </a>

            <a href="{{ route('admin.courses.index') }}"
               class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-600">
                <i class="fas fa-book ml-3"></i> الكورسات
            </a>

            <a href="{{ route('admin.instructors.index') }}"
               class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-600">
                <i class="fas fa-chalkboard-teacher ml-3"></i> المدربين
            </a>

            <a href="{{ route('admin.transactions.index') }}"
               class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-600">
                <i class="fas fa-money-bill-wave ml-3"></i> المعاملات المالية
            </a>

            <a href="{{ route('admin.reports.index') }}"
               class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-600">
                <i class="fas fa-chart-bar ml-3"></i> التقارير والإحصائيات
            </a>
        </nav>

        {{-- Logout --}}
        <div class="p-4 border-t border-gray-700">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full flex items-center px-4 py-3 rounded-lg text-red-400 hover:bg-gray-800">
                    <i class="fas fa-sign-out-alt ml-3"></i> تسجيل الخروج
                </button>
            </form>
        </div>
    </aside>

    {{-- Overlay (Mobile) --}}
    <div id="sidebarOverlay"
         class="fixed inset-0 bg-black bg-opacity-50 hidden z-40"
         onclick="toggleSidebar()"></div>

    {{-- ================= Main Content ================= --}}
    <div class="min-h-screen lg:mr-72">

        {{-- Top Bar --}}
        <header class="bg-white shadow p-4 flex justify-between items-center">
            <div class="flex items-center">
                <button onclick="toggleSidebar()" class="lg:hidden text-2xl ml-4">
                    <i class="fas fa-bars"></i>
                </button>
                <h2 class="text-xl font-bold text-gray-800">@yield('page-title')</h2>
            </div>

            <span class="text-gray-600 text-sm">
                مرحباً، {{ auth()->user()->full_name ?? 'Admin' }}
            </span>
        </header>

        {{-- Page Content --}}
        <main class="p-6">
            @yield('content')
        </main>
    </div>

</div>

{{-- Scripts --}}
<script>
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('translate-x-full');
        document.getElementById('sidebarOverlay').classList.toggle('hidden');
    }
</script>

@stack('scripts')
</body>
</html>
