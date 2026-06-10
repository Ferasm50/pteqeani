@extends('platform.layouts.app')
@section('title', 'جميع الكورسات - ' . config('app.name', 'تقني'))

@section('content')

{{-- ================= HERO SECTION (Premium UX) ================= --}}
<section class="courses-premium-hero position-relative py-6 overflow-hidden mb-5">
    {{-- Animated Gradient Overlay --}}
    <div class="hero-gradient-overlay position-absolute top-0 start-0 w-100 h-100 z-0"></div>
    
    {{-- Glow Elements --}}
    <div class="position-absolute z-0 glow-shape glow-1"></div>
    <div class="position-absolute z-0 glow-shape glow-2"></div>

    <div class="container position-relative z-1 py-5" data-aos="fade-down">
        <div class="row align-items-center">
            <div class="col-lg-7 text-center text-lg-end mb-4 mb-lg-0">
                <div class="d-inline-flex align-items-center bg-white bg-opacity-10 backdrop-blur rounded-pill px-3 py-1 mb-3 text-white border border-white border-opacity-20 shadow-sm" data-aos="fade-left" data-aos-delay="100">
                    <i class="bi bi-mortarboard-fill text-warning me-2 small"></i>
                    <span class="small fw-bold ms-2">أفضل منصة تعليمية عربية</span>
                </div>
                
                <h1 class="display-4 fw-bold text-white mb-4 lh-base text-shadow" data-aos="fade-left" data-aos-delay="200">
                    استكشف وتعلم <br> وحقق <span class="text-warning">أهدافك</span>
                </h1>
                <p class="lead text-white opacity-85 mb-5 pe-lg-5" data-aos="fade-left" data-aos-delay="300">
                    اختر من بين مئات الكورسات الاحترافية لتطوير مهاراتك والانطلاق في مسارك المهني بسرعة واحترافية.
                </p>

                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start" data-aos="fade-up" data-aos-delay="400">
                    <a href="#courses-filter-section" class="btn btn-warning rounded-pill px-5 py-3 fw-bold shadow-lg d-flex align-items-center gap-2">
                        ابدأ التعلم الآن <i class="bi bi-arrow-down-circle-fill"></i>
                    </a>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline-light rounded-pill px-5 py-3 fw-bold d-flex align-items-center gap-2 backdrop-blur hover-white">
                        استكشف التصنيفات <i class="bi bi-grid-fill"></i>
                    </a>
                </div>
            </div>
            
            <div class="col-lg-5" data-aos="zoom-in" data-aos-delay="300">
                <div class="d-flex flex-column gap-3">
                    {{-- Stats Cards overlay --}}
                    <div class="bg-white bg-opacity-10 backdrop-blur border border-white border-opacity-20 rounded-4 p-4 text-white hover-lift-subtle shadow-lg d-flex align-items-center gap-4">
                        <div class="stat-icon-wrapper bg-gradient-primary rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="bi bi-play-btn-fill fs-3"></i>
                        </div>
                        <div>
                            <div class="h3 fw-bold mb-1">+{{ $courses->total() ?? 0 }}</div>
                            <div class="opacity-75 small fw-bold">كورس احترافي</div>
                        </div>
                    </div>
                    
                    <div class="bg-white bg-opacity-10 backdrop-blur border border-white border-opacity-20 rounded-4 p-4 text-white hover-lift-subtle shadow-lg d-flex align-items-center gap-4 ms-lg-5">
                        <div class="stat-icon-wrapper bg-gradient-success rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="bi bi-people-fill fs-3"></i>
                        </div>
                        <div>
                            <div class="h3 fw-bold mb-1">+50K</div>
                            <div class="opacity-75 small fw-bold">طالب مسجل بالمنصة</div>
                        </div>
                    </div>
                    
                    <div class="bg-white bg-opacity-10 backdrop-blur border border-white border-opacity-20 rounded-4 p-4 text-white hover-lift-subtle shadow-lg d-flex align-items-center gap-4">
                        <div class="stat-icon-wrapper bg-gradient-warning rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="bi bi-star-fill text-dark fs-3"></i>
                        </div>
                        <div>
                            <div class="h3 fw-bold mb-1">4.8/5</div>
                            <div class="opacity-75 small fw-bold">متوسط تقييمات الطلاب</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= MAIN CONTENT ================= --}}
<section class="courses-content pb-5" id="courses-filter-section">
    <div class="container max-w-container">
        
        {{-- Advanced Filter Bar (Sticky) --}}
        <div class="filter-bar-premium glass-panel rounded-pills p-3 mb-5 sticky-top z-3 shadow-lg" data-aos="fade-up">
            <form id="search-form" action="{{ route('courses.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-3">
                
                {{-- Search --}}
                <div class="flex-grow-1 min-w-250 position-relative">
                    <i class="bi bi-search position-absolute top-50 translate-middle-y end-0 me-3 text-primary"></i>
                    <input type="text" name="search" class="form-control form-control-lg bg-white border-0 shadow-sm rounded-pill pe-5 ps-4 py-2" 
                           placeholder="ابحث عن كورس أو مجال..." value="{{ request('search') }}">
                </div>

                {{-- Category Dropdown --}}
                <div class="filter-dropdown">
                    <select name="category" class="form-select form-select-lg border-0 shadow-sm rounded-pill fw-bold text-dark pe-5" style="min-width: 180px;">
                        <option value="">كل التصنيفات</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>



                {{-- Sort Dropdown --}}
                <div class="filter-dropdown ms-auto">
                    <select name="sort" class="form-select form-select-lg border-0 shadow-sm rounded-pill fw-bold text-dark pe-5 bg-primary bg-opacity-10" style="min-width: 160px;">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>الأحدث</option>
                        <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>الأقدم</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>أقل سعر</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>أعلى سعر</option>
                    </select>
                </div>
            </form>
        </div>

        {{-- AJAX Grid Container --}}
        <div id="courses-ajax-container" class="position-relative min-vh-50 pt-2">
            @include('platform.partials._courses_grid')
        </div>

    </div>
</section>

@endsection

@push('styles')
<style>
/* Utilities */
:root {
    --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    --success-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
    --card-shadow: 0 10px 40px -10px rgba(0,0,0,0.08);
    --card-hover-shadow: 0 20px 40px -10px rgba(59, 130, 246, 0.25);
}

.max-w-container { max-width: 1320px; margin: 0 auto; }
.py-6 { padding-top: 6rem; padding-bottom: 6rem; }
.rounded-4 { border-radius: 1rem !important; }
.rounded-5 { border-radius: 1.5rem !important; }
.rounded-pills { border-radius: 50rem; }

/* Backdrop */
.backdrop-blur { backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); }
.glass-panel { background: rgba(255, 255, 255, 0.85); border: 1px solid rgba(255,255,255,0.4); backdrop-filter: blur(20px); }

/* Text Clamp */
.multi-line-truncate-2 {
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}

/* Hero Section */
.courses-premium-hero { background: #0f172a; }
.hero-gradient-overlay {
    background: linear-gradient(to bottom right, rgba(15,23,42,0.9), rgba(15,23,42,0.6)), url('https://www.transparenttextures.com/patterns/micro-carbon.png');
    opacity: 0.9;
}
.glow-shape {
    position: absolute; border-radius: 50%; filter: blur(90px); opacity: 0.35;
    animation: pulseGlow 12s ease-in-out infinite alternate;
}
.glow-1 { width: 600px; height: 600px; background: #6366f1; top: -100px; right: -100px; }
.glow-2 { width: 500px; height: 500px; background: #a855f7; bottom: -150px; left: -100px; animation-delay: 4s; }

@keyframes pulseGlow {
    0% { transform: scale(1) translate(0, 0); }
    100% { transform: scale(1.15) translate(-30px, 30px); }
}

.hover-lift-subtle { transition: transform 0.3s; }
.hover-lift-subtle:hover { transform: translateY(-5px); border-color: rgba(255,255,255,0.4) !important; }
.bg-gradient-primary { background: linear-gradient(135deg, #3b82f6, #4f46e5); }
.bg-gradient-success { background: linear-gradient(135deg, #10b981, #059669); }
.bg-gradient-warning { background: linear-gradient(135deg, #f59e0b, #d97706); }
.hover-white:hover { background: white !important; color: #0f172a !important; }

/* Filter Bar */
.filter-bar-premium { top: 80px; z-index: 1020; transition: box-shadow 0.3s; }
.min-w-250 { min-width: 250px; }
.form-select, .form-control { transition: all 0.3s; }
.form-select:focus, .form-control:focus { box-shadow: 0 0 0 0.25rem rgba(99, 102, 241, 0.25) !important; }

.btn-check:checked + .btn-outline-primary { box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3); background-color: var(--primary-gradient); color: white !important; }

/* Course Card (Reusing premium philosophy) */
.course-modern-card { transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); border: 1px solid #f1f5f9 !important; top: 0; }
.course-modern-card:hover { top: -12px; box-shadow: var(--card-hover-shadow) !important; border-color: #e0e7ff !important; }

.transition-scale { transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94); }
.course-modern-card:hover .transition-scale { transform: scale(1.08) rotate(1deg); }

.card-glass-overlay { background: linear-gradient(to top, rgba(0,0,0,0.8) 0%, rgba(0,0,0,0) 50%, rgba(0,0,0,0.3) 100%); opacity: 0; transition: opacity 0.4s ease; }
.course-modern-card:hover .card-glass-overlay { opacity: 1; }

.transition-300 { transition: all 0.3s ease; }
.transform-y-20 { transform: translateY(20px); }
.course-modern-card:hover .overlay-center { opacity: 1; transform: translateY(0); }

/* Loader overlay */
.ajax-loader-overlay {
    position: absolute; top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(255,255,255,0.7); backdrop-filter: blur(4px);
    z-index: 10; display: flex; justify-content: center; align-items: start; padding-top: 5rem;
    opacity: 0; pointer-events: none; transition: opacity 0.3s;
}
.ajax-loader-overlay.active { opacity: 1; pointer-events: auto; }

/* Custom Pagination styles overwriting Bootstrap Default */
.custom-premium-pagination .page-link {
    border: 1px solid #e2e8f0; color: #64748b; background: #fff;
    border-radius: 12px; margin: 0 5px; width: 45px; height: 45px;
    display: flex; align-items: center; justify-content: center;
    font-weight: 600; padding: 0; transition: all 0.2s;
}
.custom-premium-pagination .page-item.active .page-link {
    background: #6366f1; border-color: #6366f1; color: #fff;
    box-shadow: 0 4px 10px rgba(99, 102, 241, 0.3);
}
.custom-premium-pagination .page-link:hover:not(.active) {
    background: #f8fafc; color: #6366f1; transform: translateY(-2px);
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    let debounceTimer;

    const fetchFilteredCourses = async (url) => {
        const container = document.getElementById('courses-ajax-container');
        
        let loader = container.querySelector('.ajax-loader-overlay');
        if(!loader) {
            loader = document.createElement('div');
            loader.className = 'ajax-loader-overlay';
            loader.innerHTML = '<div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status"></div>';
            container.appendChild(loader);
        }
        loader.classList.add('active');

        try {
            const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!response.ok) throw new Error('Network error');
            
            const data = await response.json();
            container.innerHTML = data.html;
            
            if (typeof AOS !== 'undefined') setTimeout(() => AOS.refresh(), 100);
            window.history.pushState({path: url}, '', url);
        } catch (error) {
            console.error('AJAX Fetch error:', error);
            window.location.href = url; // Fallback
        } finally {
            if(loader) loader.classList.remove('active');
        }
    };

    const submitFilter = () => {
        const form = document.getElementById('search-form');
        const url = new URL(form.action);
        const formData = new FormData(form);
        formData.forEach((value, key) => { if(value) url.searchParams.set(key, value); });
        
        // Push scroll just below hero area so they see results
        const offsetTop = document.getElementById('courses-filter-section').offsetTop - 20;
        window.scrollTo({ top: offsetTop, behavior: 'smooth' });

        fetchFilteredCourses(url.toString());
    };

    // Listen to changes on selects & radio buttons
    const formInputs = document.querySelectorAll('#search-form select, #search-form input[type="radio"]');
    formInputs.forEach(input => {
        input.addEventListener('change', submitFilter);
    });

    // Listen to search input (debounce)
    const searchInput = document.querySelector('#search-form input[name="search"]');
    if(searchInput) {
        searchInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(submitFilter, 500); // 500ms delay
        });
    }

    // Handle form submit on enter
    const searchForm = document.getElementById('search-form');
    if(searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            submitFilter();
        });
    }

    // Pagination
    document.body.addEventListener('click', function(e) {
        if(e.target.closest('.custom-premium-pagination .page-link')) {
            const link = e.target.closest('.custom-premium-pagination .page-link');
            if(!link.hasAttribute('href')) return;
            e.preventDefault();
            fetchFilteredCourses(link.getAttribute('href'));
            const offsetTop = document.getElementById('courses-filter-section').offsetTop - 20;
            window.scrollTo({ top: offsetTop, behavior: 'smooth' });
        }
    });

    // History Back/Forward
    window.addEventListener('popstate', function(e) {
        if(e.state && e.state.path) { fetchFilteredCourses(e.state.path); } 
        else { window.location.reload(); }
    });

});
</script>
@endpush
