@extends('platform.layouts.app')
@section('title', 'التصنيفات - ' . config('app.name', 'تقني'))

@section('content')

{{-- ================= CATEGORIES HEADER (PREMIUM UX) ================= --}}
<section class="categories-premium-hero position-relative py-6 overflow-hidden mb-5">
    {{-- Animated Gradient Overlay --}}
    <div class="hero-gradient-overlay position-absolute top-0 start-0 w-100 h-100 z-0"></div>
    
    {{-- Glow Elements --}}
    <div class="position-absolute z-0 glow-shape glow-1"></div>
    <div class="position-absolute z-0 glow-shape glow-2"></div>

    <div class="container position-relative z-1 py-5" data-aos="fade-down">
        <div class="text-center mx-auto" style="max-width: 800px;">
            <div class="d-inline-flex align-items-center bg-white bg-opacity-10 backdrop-blur rounded-pill px-3 py-1 mb-3 text-white border border-white border-opacity-20 shadow-sm" data-aos="fade-down" data-aos-delay="100">
                <i class="bi bi-grid-fill text-warning me-2 small"></i>
                <span class="small fw-bold ms-2">استكشف مجالات التعلم</span>
            </div>
            
            <h1 class="display-4 fw-bold text-white mb-4 lh-base text-shadow" data-aos="fade-up" data-aos-delay="200">
                اختر <span class="text-warning">تخصصك</span>
            </h1>
            <p class="lead text-white opacity-85 mb-5 mx-auto px-md-5" data-aos="fade-up" data-aos-delay="300">
                تصفح مئات الكورسات المتاحة في مختلف التخصصات لدفع مسارك المهني نحو الأمام والحصول على الفرصة التي تستحقها.
            </p>

            {{-- Advanced Search Bar --}}
            <form action="{{ route('categories.index') }}" method="GET" class="search-form-wrapper mx-auto" data-aos="zoom-in" data-aos-delay="400">
                <div class="input-group-premium p-2 bg-white rounded-5 shadow-2xl d-flex align-items-center position-relative">
                    <span class="search-icon ps-4 pe-2 text-primary fs-5">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control form-control-lg border-0 shadow-none bg-transparent ps-2 py-3 fw-medium" placeholder="ابحث عن تخصصك (برمجة، تصميم، ذكاء اصطناعي...)" value="{{ request('search') }}">
                    
                    @if(request('search'))
                        <a href="{{ route('categories.index') }}" class="btn text-muted p-2 mx-1 hover-danger transition-all tooltip-trigger" title="مسح البحث">
                            <i class="bi bi-x-circle-fill fs-5"></i>
                        </a>
                    @endif
                    
                    <button type="submit" class="btn btn-primary btn-gradient rounded-pills px-4 py-3 fw-bold ms-2 text-nowrap d-flex align-items-center gap-2">
                        <span>بحث</span>
                        <i class="bi bi-arrow-left-short d-none d-sm-inline fs-5"></i>
                    </button>
                    
                    @if(request('filter'))
                        <input type="hidden" name="filter" value="{{ request('filter') }}">
                    @endif
                </div>
            </form>
        </div>
    </div>
</section>

{{-- ================= FILTERS & CONTENT GRID ================= --}}
<section class="categories-content py-4 mb-5">
    <div class="container max-w-container">
        
        {{-- Filter Pills --}}
        <div class="row mb-5" data-aos="fade-up" data-aos-delay="100">
            <div class="col-12 text-center">
                <div class="category-pills-wrapper d-inline-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('categories.index', array_merge(request()->query(), ['filter' => 'all', 'page' => 1])) }}" 
                       class="btn pill-btn rounded-pill px-4 py-2 text-nowrap fw-bold {{ !request('filter') || request('filter') == 'all' ? 'pill-active' : '' }}">
                        الكل
                    </a>
                    <a href="{{ route('categories.index', array_merge(request()->query(), ['filter' => 'most_courses', 'page' => 1])) }}" 
                       class="btn pill-btn rounded-pill px-4 py-2 text-nowrap fw-bold {{ request('filter') == 'most_courses' ? 'pill-active' : '' }}">
                        <i class="bi bi-play-circle me-1"></i> الأكثر كورسات
                    </a>
                    <a href="{{ route('categories.index', array_merge(request()->query(), ['filter' => 'most_popular', 'page' => 1])) }}" 
                       class="btn pill-btn rounded-pill px-4 py-2 text-nowrap fw-bold {{ request('filter') == 'most_popular' ? 'pill-active' : '' }}">
                        <i class="bi bi-fire text-danger me-1"></i> الأكثر شعبية
                    </a>
                    <a href="{{ route('categories.index', array_merge(request()->query(), ['filter' => 'newest', 'page' => 1])) }}" 
                       class="btn pill-btn rounded-pill px-4 py-2 text-nowrap fw-bold {{ request('filter') == 'newest' ? 'pill-active' : '' }}">
                        <i class="bi bi-star me-1 text-warning"></i> الجديدة
                    </a>
                </div>
            </div>
        </div>

        {{-- AJAX Grid Container --}}
        <div id="categories-ajax-container" class="position-relative min-vh-50">
            @include('platform.partials._categories_grid')
        </div>

    </div>
</section>

@endsection

@push('styles')
<style>
/* Utilities */
:root {
    --primary-gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    --card-shadow: 0 10px 40px -10px rgba(0,0,0,0.08);
    --card-hover-shadow: 0 20px 40px -10px rgba(59, 130, 246, 0.25);
}

.max-w-container { max-width: 1320px; margin: 0 auto; }
.py-6 { padding-top: 6rem; padding-bottom: 6rem; }
.rounded-5 { border-radius: 1.5rem !important; }
.rounded-pills { border-radius: 50rem; }

/* Backdrop */
.backdrop-blur { backdrop-filter: blur(10px); }

/* Text Clamp */
.lines-clamp-2 {
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
    min-height: 2.8rem;
}

/* Hero */
.categories-premium-hero { background: #0f172a; }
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

/* Search */
.input-group-premium { transition: all 0.3s; border: 2px solid transparent; }
.input-group-premium:focus-within {
    box-shadow: 0 1rem 3rem rgba(99, 102, 241, 0.25) !important;
    border-color: rgba(99, 102, 241, 0.4);
    transform: translateY(-2px);
}
.btn-gradient { background: var(--primary-gradient) !important; border: none !important; color: white !important;}
.btn-gradient:hover { background: linear-gradient(135deg, #4338ca 0%, #6d28d9 100%) !important; }

/* Pills */
.pill-btn { border: 2px solid #e2e8f0; color: #475569; background: #fff; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
.pill-btn:hover { border-color: #cbd5e1; background: #f8fafc; color: #0f172a; transform: translateY(-3px); box-shadow: 0 6px 15px rgba(0,0,0,0.05); }
.pill-active { background: #6366f1 !important; border-color: #6366f1 !important; color: #fff !important; box-shadow: 0 4px 15px rgba(99, 102, 241, 0.35); }
.pill-active i.text-danger, .pill-active i.text-warning { color: #fff !important;}

/* Category Cards */
.premium-category-card {
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-shadow: var(--card-shadow);
    border: 1px solid #f1f5f9 !important;
    top: 0;
}
.premium-category-card:hover {
    top: -12px;
    box-shadow: var(--card-hover-shadow);
    background: linear-gradient(to bottom, #ffffff 0%, #f8fafc 100%) !important;
    border-color: #e0e7ff !important;
}

/* Category Icon */
.category-icon-wrapper .icon-circle {
    width: 90px; height: 90px;
    border-radius: 50%;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    transition: all 0.5s ease;
}
.premium-category-card:hover .category-icon-wrapper .icon-circle {
    background: var(--primary-gradient);
    transform: scale(1.1) rotate(5deg);
    box-shadow: 0 15px 30px -5px rgba(59, 130, 246, 0.4) !important;
}
.premium-category-card:hover .icon-circle i { color: #fff !important; }

/* Micro-interactions */
.category-title { transition: color 0.3s; }
.premium-category-card:hover .category-title { color: #4f46e5 !important; }
.action-btn { background: #f8fafc; color: #4f46e5; border: 1px solid #e0e7ff; transition: all 0.3s; padding: 0.5rem 1.5rem; }
.premium-category-card:hover .action-btn { background: var(--primary-gradient); color: #fff; border-color: transparent; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); }

.arrow-move { transition: transform 0.3s; }
.premium-category-card:hover .arrow-move { transform: translateX(-6px); }

/* Loader */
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
    
    const fetchFilteredCategories = async (url) => {
        const container = document.getElementById('categories-ajax-container');
        
        // Add Loader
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

    // Filters (Pills)
    document.body.addEventListener('click', function(e) {
        if(e.target.closest('.pill-btn')) {
            e.preventDefault();
            const btn = e.target.closest('.pill-btn');
            const url = btn.getAttribute('href');
            
            document.querySelectorAll('.pill-btn').forEach(b => b.classList.remove('pill-active'));
            btn.classList.add('pill-active');
            
            // Sync form
            const urlParams = new URL(url);
            const filterValue = urlParams.searchParams.get("filter");
            let filterInput = document.querySelector('form.search-form-wrapper input[name="filter"]');
            if(filterInput) { filterInput.value = filterValue || 'all'; } 
            else if (filterValue && filterValue !== 'all') {
                const input = document.createElement('input');
                input.type = 'hidden'; input.name = 'filter'; input.value = filterValue;
                document.querySelector('form.search-form-wrapper').appendChild(input);
            }

            fetchFilteredCategories(url);
        }
    });

    // Search Form
    const searchForm = document.querySelector('.search-form-wrapper');
    if(searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const url = new URL(this.action);
            const formData = new FormData(this);
            formData.forEach((value, key) => { if(value) url.searchParams.set(key, value); });
            fetchFilteredCategories(url.toString());
        });
    }

    // Pagination
    document.body.addEventListener('click', function(e) {
        if(e.target.closest('.custom-premium-pagination .page-link')) {
            const link = e.target.closest('.custom-premium-pagination .page-link');
            if(!link.hasAttribute('href')) return;
            e.preventDefault();
            fetchFilteredCategories(link.getAttribute('href'));
            document.querySelector('.categories-content').scrollIntoView({ behavior: 'smooth' });
        }
    });

    // History Back/Forward
    window.addEventListener('popstate', function(e) {
        if(e.state && e.state.path) { fetchFilteredCategories(e.state.path); } 
        else { window.location.reload(); }
    });

});
</script>
@endpush
