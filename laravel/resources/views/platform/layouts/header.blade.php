<header class="bg-white shadow-sm sticky-top">
    <nav class="navbar navbar-expand-lg navbar-light container">
        {{-- Logo --}}
        <a class="navbar-brand fw-bold text-primary fs-3" href="{{ url('/') }}">
            تقني
        </a>

        {{-- Mobile Toggle --}}
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#mainNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        {{-- Links --}}
        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 fw-medium">

                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/') }}">الرئيسية</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">الكورسات</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="#">المدربون</a>
                </li>

                @auth
                    <li class="nav-item">
                        <a class="nav-link" href="#">مشترياتي</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="#">المعاملات المالية</a>
                    </li>
                @endauth
            </ul>

            {{-- Right Side --}}
            <div class="d-flex align-items-center gap-3">

                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-primary">
                        تسجيل الدخول
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-primary">
                        إنشاء حساب
                    </a>
                @endguest

                @auth
                    {{-- Cart --}}
                    <a href="#" class="position-relative text-dark">
                        <i class="fas fa-shopping-cart fs-5"></i>
                        <span class="position-absolute top-0 start-100 translate-middle
                                     badge rounded-pill bg-danger">
                            0
                        </span>
                    </a>

                    {{-- Profile Dropdown --}}
                    <div class="dropdown">
                        <button class="btn d-flex align-items-center gap-2 dropdown-toggle"
                                data-bs-toggle="dropdown">
                            <img
                                src="{{ auth()->user()->profile_picture
                                    ? asset('storage/'.auth()->user()->profile_picture)
                                    : 'https://ui-avatars.com/api/?name='.auth()->user()->full_name }}"
                                class="rounded-circle"
                                width="36"
                                height="36">

                            <span class="fw-semibold d-none d-lg-inline">
                                {{ auth()->user()->full_name }}
                            </span>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end">
                            <li>
                                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                    إدارة الملف الشخصي
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger">
                                        تسجيل الخروج
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth
            </div>
        </div>
    </nav>
</header>
