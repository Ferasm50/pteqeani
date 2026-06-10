<header class="header-premium fixed-top" id="header">
    <nav class="navbar navbar-expand-lg py-3">
        <div class="container">
            {{-- Modern Logo & Branding --}}
            <a class="navbar-brand d-flex align-items-center gap-3" href="{{ url('/') }}">
                <div class="logo-wrapper shadow-sm">
                    <img src="{{ asset('assets/img/logo1.png') }}" alt="Logo" class="img-fluid">
                </div>
                <div class="brand-text d-none d-sm-block">
                    <span class="d-block fw-black text-primary lh-1">تقني</span>
                    <span class="small text-muted opacity-75 fw-bold">منصة التعلم الذكي</span>
                </div>
            </a>

            {{-- Mobile Toggle --}}
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            {{-- Main Navigation Links --}}
            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 fw-bold gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">
                            <i class="bi bi-house-door me-1"></i> الرئيسية
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('courses.index') ? 'active' : '' }}" href="{{ route('courses.index') }}">
                            <i class="bi bi-grid me-1"></i> الكورسات
                        </a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('student.courses.index') ? 'active' : '' }}" href="{{ route('student.courses.index') }}">
                                <i class="bi bi-play-circle me-1"></i> دوراتي
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('student.transactions.index') ? 'active' : '' }}" href="{{ route('student.transactions.index') }}">
                                <i class="bi bi-credit-card me-1"></i> ماليّاتي
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('student.ai-assistant') ? 'active' : '' }}" href="{{ route('student.ai-assistant') }}">
                                <i class="bi bi-robot me-1"></i> المساعد الذكي
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('editor') ? 'active' : '' }}" href="{{ route('editor') }}">
                                <i class="bi bi-code-slash me-1"></i> محرر الأكواد
                            </a>
                        </li>
                    @endauth
                </ul>

                {{-- Action Area (Guest / Auth) --}}
                <div class="d-flex align-items-center gap-3 mt-3 mt-lg-0">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-link text-dark text-decoration-none fw-bold small">دخول</a>
                        <a href="{{ route('register') }}" class="btn btn-premium rounded-pill px-4 shadow-sm fw-black">انضم الآن</a>
                    @else
                        {{-- Notifications or Cart if needed --}}
                        <div class="auth-user-dropdown dropdown">
                            <button class="btn btn-glass d-flex align-items-center gap-2 px-3 py-2 rounded-pill dropdown-toggle shadow-none" data-bs-toggle="dropdown">
                                <div class="user-avatar-wrap">
                                    <img src="{{ auth()->user()->profile_picture ? asset('storage/'.auth()->user()->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->full_name).'&background=random' }}" 
                                         class="rounded-circle shadow-sm" width="34" height="34">
                                    <span class="status-indicator online"></span>
                                </div>
                                <span class="fw-bold text-dark d-none d-lg-inline">{{ auth()->user()->full_name }}</span>
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg p-2 rounded-4 mt-2">
                                <li>
                                    <a class="dropdown-item rounded-3 py-2" href="{{ route('profile.show') }}">
                                        <i class="bi bi-person-circle me-2"></i> الملف الشخصي
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider opacity-50"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="dropdown-item text-danger rounded-3 py-2 fw-bold">
                                            <i class="bi bi-box-arrow-right me-2"></i> تسجيل الخروج
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>

<style>
/* Header Premium Styles */
.header-premium {
    background: rgba(255, 255, 255, 0.8);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    transition: all 0.3s ease;
    border-bottom: 1px solid rgba(0, 0, 0, 0.05);
}

.header-premium.scrolled {
    background: rgba(255, 255, 255, 0.95);
    padding: 0.5rem 0 !important;
    box-shadow: 0 10px 30px rgba(0,0,0,0.05);
}

.logo-wrapper {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: white;
    padding: 2px;
    overflow: hidden;
    border: 2px solid var(--accent);
}

.nav-link {
    color: #475569 !important;
    padding: 0.5rem 1rem !important;
    border-radius: 50px;
    transition: all 0.2s ease;
}

.nav-link:hover, .nav-link.active {
    color: var(--accent) !important;
    background: rgba(37, 99, 235, 0.05);
}

.btn-glass {
    background: rgba(0, 0, 0, 0.02);
    border: 1px solid rgba(0, 0, 0, 0.05);
}

.btn-glass:hover {
    background: rgba(0, 0, 0, 0.04);
}

.user-avatar-wrap {
    position: relative;
}

.status-indicator {
    position: absolute;
    bottom: 0;
    right: 0;
    width: 10px;
    height: 10px;
    border: 2px solid white;
    border-radius: 50%;
}

.status-indicator.online {
    background: #10b981;
}

.dropdown-item {
    transition: all 0.2s ease;
}

.dropdown-item:hover {
    background-color: rgba(37, 99, 235, 0.05);
    color: var(--accent);
    transform: translateX(-4px);
}

@media (max-width: 991px) {
    .header-premium {
        background: white;
    }
    .navbar-collapse {
        margin-top: 1rem;
        padding-bottom: 1rem;
    }
}
</style>

<script>
window.addEventListener('scroll', function() {
    const header = document.getElementById('header');
    if (window.scrollY > 50) {
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
    }
});
</script>

