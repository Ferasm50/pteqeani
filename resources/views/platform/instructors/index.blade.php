@extends('platform.layouts.app')

@section('title', 'المدربون - ' . config('app.name', 'تقني'))

@section('content')

{{-- ================= INSTRUCTORS HEADER (PREMIUM UX) ================= --}}
<section class="instructors-premium-hero position-relative py-6 overflow-hidden mb-5">
    {{-- Animated Gradient Overlay --}}
    <div class="hero-gradient-overlay position-absolute top-0 start-0 w-100 h-100 z-0"></div>
    
    {{-- Glow Elements --}}
    <div class="position-absolute z-0 glow-shape glow-1"></div>
    <div class="position-absolute z-0 glow-shape glow-2"></div>

    <div class="container position-relative z-1 py-5" data-aos="fade-down">
        <div class="text-center mx-auto" style="max-width: 800px;">
            <div class="d-inline-flex align-items-center bg-white bg-opacity-10 backdrop-blur rounded-pill px-3 py-1 mb-3 text-white border border-white border-opacity-20 shadow-sm" data-aos="fade-down" data-aos-delay="100">
                <i class="bi bi-star-fill text-warning me-2 small"></i>
                <span class="small fw-bold">نخبة الخبراء والمدربين</span>
            </div>
            
            <h1 class="display-4 fw-bold text-white mb-4 lh-base text-shadow" data-aos="fade-up" data-aos-delay="200">
                تعلم من <span class="text-warning">رواد الصناعة</span>
            </h1>
            <p class="lead text-white opacity-85 mb-5 mx-auto px-md-5" data-aos="fade-up" data-aos-delay="300">
                اكتشف مدربك المفضل، وابدأ رحلة تعليمية استثنائية نحو احتراف المهارات التي يطلبها سوق العمل اليوم.
            </p>

            {{-- Advanced Search Bar --}}
            <form action="{{ route('instructors.index') }}" method="GET" class="search-form-wrapper mx-auto" data-aos="zoom-in" data-aos-delay="400">
                <div class="input-group-premium p-2 bg-white rounded-5 shadow-2xl d-flex align-items-center position-relative">
                    <span class="search-icon ps-4 pe-2 text-primary fs-5">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control form-control-lg border-0 shadow-none bg-transparent ps-2 py-3 fw-medium" placeholder="ابحث عن مدرب، مهارة، أو تخصص..." value="{{ request('search') }}">
                    
                    @if(request('search') || request('category_id'))
                        <a href="{{ route('instructors.index') }}" class="btn text-muted p-2 mx-1 hover-danger transition-all tooltip-trigger" title="مسح البحث">
                            <i class="bi bi-x-circle-fill fs-5"></i>
                        </a>
                    @endif
                    
                    <button type="submit" class="btn btn-primary btn-gradient rounded-pills px-4 py-3 fw-bold ms-2 text-nowrap d-flex align-items-center gap-2">
                        <span>بحث</span>
                        <i class="bi bi-arrow-left-short d-none d-sm-inline"></i>
                    </button>
                    
                    {{-- Preserve existing filters --}}
                    @if(request('category_id'))
                        <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                    @endif
                    @if(request('sort'))
                        <input type="hidden" name="sort" value="{{ request('sort') }}">
                    @endif
                </div>
            </form>
        </div>
    </div>
</section>

{{-- ================= FILTERS & CONTENT GRID ================= --}}
<section class="instructors-content py-4 mb-5">
    <div class="container max-w-container">
        
        {{-- Filters & Sorting Header --}}
        <div class="row align-items-center mb-5 g-4" data-aos="fade-up" data-aos-delay="100">
            
            {{-- Category Filter Pills --}}
            <div class="col-xl-9 col-lg-8">
                <div class="category-pills-wrapper d-flex flex-nowrap overflow-auto pb-2 gap-2 hide-scrollbar">
                    <a href="{{ route('instructors.index', array_merge(request()->query(), ['category_id' => 'all', 'page' => 1])) }}" 
                       class="btn pill-btn rounded-pill px-4 py-2 text-nowrap fw-bold {{ !request('category_id') || request('category_id') == 'all' ? 'pill-active' : '' }}">
                        الكل
                    </a>
                    
                    @foreach($categories as $category)
                        <a href="{{ route('instructors.index', array_merge(request()->query(), ['category_id' => $category->id, 'page' => 1])) }}" 
                           class="btn pill-btn rounded-pill px-4 py-2 text-nowrap fw-bold {{ request('category_id') == $category->id ? 'pill-active' : '' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Sorting Dropdown --}}
            <div class="col-xl-3 col-lg-4 d-flex justify-content-lg-end">
                <div class="dropdown sort-dropdown w-100 w-lg-auto">
                    <button class="btn btn-white border shadow-sm rounded-pill w-100 py-2 px-4 d-flex justify-content-between align-items-center gap-3 fw-medium text-dark" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <span>
                            <i class="bi bi-sort-down text-primary me-2"></i>
                            ترتيب حسب: 
                            <b class="ms-1">
                                @if(request('sort') == 'highest_rated') الأعلى تقييماً
                                @elseif(request('sort') == 'most_students') الأكثر طلاباً
                                @else الأحدث @endif
                            </b>
                        </span>
                        <i class="bi bi-chevron-down small text-muted"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 p-2 w-100 text-end">
                        <li>
                            <a class="dropdown-item rounded-3 py-2 px-3 mb-1 {{ request('sort') == 'latest' || !request('sort') ? 'active bg-primary bg-opacity-10 text-primary fw-bold' : '' }}" 
                               href="{{ route('instructors.index', array_merge(request()->query(), ['sort' => 'latest', 'page' => 1])) }}">
                                الأحدث
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item rounded-3 py-2 px-3 mb-1 {{ request('sort') == 'highest_rated' ? 'active bg-primary bg-opacity-10 text-primary fw-bold' : '' }}" 
                               href="{{ route('instructors.index', array_merge(request()->query(), ['sort' => 'highest_rated', 'page' => 1])) }}">
                                الأعلى تقييماً
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item rounded-3 py-2 px-3 {{ request('sort') == 'most_students' ? 'active bg-primary bg-opacity-10 text-primary fw-bold' : '' }}" 
                               href="{{ route('instructors.index', array_merge(request()->query(), ['sort' => 'most_students', 'page' => 1])) }}">
                                الأكثر طلاباً
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div id="instructors-ajax-container" class="position-relative min-vh-50">
            @include('platform.instructors._grid')
        </div>

    </div>
</section>

{{-- ================= FEATURED INSTRUCTORS ================= --}}
@if($featuredInstructors->isNotEmpty())
<section class="featured-instructors py-6 bg-light border-top border-primary border-opacity-10">
    <div class="container max-w-container">
        <div class="text-center mb-5" data-aos="fade-up">
            <div class="d-inline-flex align-items-center bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-1 mb-3 fw-bold small">
                <i class="bi bi-award-fill me-2"></i> مدربون مميزون
            </div>
            <h2 class="fw-bold text-dark display-6 mb-3">الأعلى تقييماً وإنجازاً</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">
                اكتشف نخبة المدربين الذين حصدوا أعلى التقييمات وقدموا أكبر عدد من الكورسات لآلاف الطلاب.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach($featuredInstructors as $featured)
            <div class="col-xl-3 col-lg-4 col-md-6" data-aos="zoom-in" data-aos-delay="{{ $loop->iteration * 100 }}">
                <div class="card premium-instructor-card text-center border-0 bg-white rounded-5 h-100 overflow-hidden shadow-sm p-4">
                    <div class="avatar-glow-ring mx-auto mb-3">
                        <img src="{{ $featured->profile_picture ? asset('storage/'.$featured->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($featured->full_name).'&background=ffc107&color=fff' }}" 
                             class="rounded-circle object-fit-cover shadow-sm" width="90" height="90" alt="{{ $featured->full_name }}">
                    </div>
                    <h5 class="fw-bold text-dark mb-1">{{ $featured->full_name }}</h5>
                    <p class="text-primary small mb-3"><i class="bi bi-star-fill text-warning me-1"></i> {{ number_format($featured->reviews_avg_rating, 1) }}</p>
                    <div class="d-flex justify-content-center gap-3 text-muted small mt-auto border-top pt-3">
                        <div><i class="bi bi-people text-primary me-1"></i> {{ number_format($featured->enrollments_count) }} طالب</div>
                        <div><i class="bi bi-play-circle text-success me-1"></i> {{ $featured->courses_count }} كورس</div>
                    </div>
                    <a href="{{ route('instructors.show', $featured->id) }}" class="btn btn-outline-primary rounded-pill w-100 mt-4 fw-bold CTA-hover">زيارة الملف</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection

@push('styles')
<style>
/* ================= PREMIUM UTILITIES & VARIABLES ================= */
:root {
    --primary-gradient: linear-gradient(135deg, #3b82f6 0%, #6366f1 100%);
    --card-shadow: 0 10px 40px -10px rgba(0,0,0,0.08);
    --card-hover-shadow: 0 20px 40px -10px rgba(59, 130, 246, 0.2);
    --soft-border: #f1f5f9;
}

.max-w-container { max-width: 1320px; }
.py-6 { padding-top: 6rem; padding-bottom: 6rem; }

/* Text Clamp */
.lines-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;  
    overflow: hidden;
    min-height: 2.8rem;
}

/* Base Radius */
.rounded-5 { border-radius: 1.5rem !important; }
.btn-gradient { background: var(--primary-gradient); border: none; }
.btn-gradient:hover { background: linear-gradient(135deg, #2563eb 0%, #4f46e5 100%); }

/* ================= PREMIUM HERO & SEARCH ================= */
.instructors-premium-hero {
    background: #0f172a;
}
.hero-gradient-overlay {
    background: linear-gradient(to right, rgba(15,23,42,0.9), rgba(15,23,42,0.5)), url('https://www.transparenttextures.com/patterns/cubes.png');
    opacity: 0.8;
}
.glow-shape {
    border-radius: 50%;
    filter: blur(80px);
    opacity: 0.4;
    animation: pulseGlow 10s ease-in-out infinite alternate;
}
.glow-1 {
    width: 600px; height: 600px;
    background: #3b82f6;
    top: -200px; right: -200px;
}
.glow-2 {
    width: 500px; height: 500px;
    background: #8b5cf6;
    bottom: -150px; left: -100px;
    animation-delay: 5s;
}

@keyframes pulseGlow {
    0% { transform: scale(1) translate(0, 0); }
    100% { transform: scale(1.1) translate(-20px, 20px); }
}

.text-shadow { text-shadow: 0 2px 10px rgba(0,0,0,0.3); }

/* Search Input */
.search-form-wrapper { max-width: 700px; }
.input-group-premium { transition: all 0.3s ease; border: 2px solid transparent; }
.input-group-premium:focus-within {
    box-shadow: 0 1rem 3rem rgba(59, 130, 246, 0.25) !important;
    border-color: rgba(59, 130, 246, 0.3);
    transform: translateY(-2px);
}
.hover-danger:hover { color: #dc3545 !important; }
.rounded-pills { border-radius: 50rem; }

/* ================= FILTERS & PILLS ================= */
.hide-scrollbar::-webkit-scrollbar { display: none; }
.hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

.pill-btn {
    border: 1px solid #e2e8f0;
    color: #475569;
    background: #fff;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}
.pill-btn:hover {
    border-color: #cbd5e1;
    background: #f8fafc;
    color: #0f172a;
    transform: translateY(-2px);
}
.pill-active {
    background: #3b82f6 !important;
    border-color: #3b82f6 !important;
    color: #fff !important;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
}

/* ================= PREMIUM INSTRUCTOR CARDS ================= */
.premium-instructor-card {
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-shadow: var(--card-shadow);
    border: 1px solid var(--soft-border) !important;
    top: 0;
}

.premium-instructor-card:hover {
    top: -12px;
    box-shadow: var(--card-hover-shadow);
    border-color: transparent !important;
}

/* Card Header Background */
.card-pattern-header {
    height: 100px;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    position: relative;
    overflow: hidden;
}
.premium-instructor-card:hover .card-pattern-header {
    background: linear-gradient(135deg, #e0e7ff 0%, #dbeafe 100%);
}
.pattern-overlay {
    position: absolute; top: 0; left: 0; w-100; h-100;
    background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
    background-size: 10px 10px;
    opacity: 0.5;
}

/* Avatar Glow */
.avatar-wrapper { margin-top: -55px; position: relative; z-index: 2; margin-bottom: 1rem; }
.avatar-glow-ring {
    display: inline-block;
    padding: 6px;
    border-radius: 50%;
    background: white;
    box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
    transition: all 0.4s ease;
}
.avatar-glow-ring img {
    width: 110px; height: 110px;
    border-radius: 50%;
    border: 3px solid #f1f5f9;
    transition: all 0.4s ease;
}

.premium-instructor-card:hover .avatar-glow-ring {
    background: var(--primary-gradient);
    box-shadow: 0 15px 30px -5px rgba(59, 130, 246, 0.4);
    transform: scale(1.05);
}
.premium-instructor-card:hover .avatar-glow-ring img { border-color: transparent; }

/* Stats */
.stat-divider { width: 1px; background: #e2e8f0; height: 35px; }

/* CTA Hover */
.CTA-hover { transition: all 0.3s; }
.arrow-move { transition: transform 0.3s; }
.premium-instructor-card:hover .CTA-hover {
    box-shadow: 0 8px 20px -6px rgba(59, 130, 246, 0.5);
}
.premium-instructor-card:hover .arrow-move {
    transform: translateX(-5px); /* RTL Left */
}

/* ================= PAGINATION ================= */
.custom-premium-pagination .page-link {
    border: 1px solid #e2e8f0; color: #64748b; background: #fff;
    border-radius: 12px; margin: 0 5px; width: 45px; height: 45px;
    display: flex; align-items: center; justify-content: center;
    font-weight: 600; padding: 0; transition: all 0.2s;
}
.custom-premium-pagination .page-item.active .page-link {
    background: #3b82f6; border-color: #3b82f6; color: #fff;
    box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);
}
.custom-premium-pagination .page-link:hover:not(.active) {
    background: #f8fafc; color: #3b82f6; transform: translateY(-2px);
}

/* Loader */
.ajax-loader-overlay {
    position: absolute; top: 0; left: 0; width: 100%; height: 100%;
    background: rgba(255,255,255,0.7); backdrop-filter: blur(4px);
    z-index: 10; display: flex; justify-content: center; align-items: start; padding-top: 5rem;
    opacity: 0; pointer-events: none; transition: opacity 0.3s;
}
.ajax-loader-overlay.active { opacity: 1; pointer-events: auto; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    
    const fetchFilteredInstructors = async (url) => {
        const container = document.getElementById('instructors-ajax-container');
        
        // Add Loader if missing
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
            if (!response.ok) throw new Error('Network response fail');
            
            const data = await response.json();
            container.innerHTML = data.html;
            
            // Re-init AOS if needed
            if (typeof AOS !== 'undefined') {
                setTimeout(() => AOS.refresh(), 100);
            }
            
            // Push URL to history
            window.history.pushState({path: url}, '', url);
        } catch (error) {
            console.error('Fetch error:', error);
            window.location.href = url; // fallback
        } finally {
            if(loader) loader.classList.remove('active');
        }
    };

    // Category Filter Pills
    document.body.addEventListener('click', function(e) {
        if(e.target.closest('.pill-btn')) {
            e.preventDefault();
            const btn = e.target.closest('.pill-btn');
            const url = btn.getAttribute('href');
            
            document.querySelectorAll('.pill-btn').forEach(b => b.classList.remove('pill-active'));
            btn.classList.add('pill-active');
            
            // Update hidden input in search form 
            const urlParams = new URL(url);
            const categoryId = urlParams.searchParams.get("category_id");
            let catInput = document.querySelector('form.search-form-wrapper input[name="category_id"]');
            if(catInput) {
                catInput.value = categoryId || 'all';
            } else if (categoryId && categoryId !== 'all') {
                const input = document.createElement('input');
                input.type = 'hidden'; input.name = 'category_id'; input.value = categoryId;
                document.querySelector('form.search-form-wrapper').appendChild(input);
            }

            fetchFilteredInstructors(url);
        }
    });

    // Sorting Dropdown
    document.querySelectorAll('.sort-dropdown .dropdown-item').forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const url = this.getAttribute('href');
            
            document.querySelectorAll('.sort-dropdown .dropdown-item').forEach(i => i.classList.remove('active', 'bg-primary', 'bg-opacity-10', 'text-primary', 'fw-bold'));
            this.classList.add('active', 'bg-primary', 'bg-opacity-10', 'text-primary', 'fw-bold');
            
            // Update button text
            const btnText = this.closest('.dropdown').querySelector('b');
            btnText.textContent = this.textContent;

            // Update hidden input
            const urlParams = new URL(url);
            const sort = urlParams.searchParams.get("sort");
            let sortInput = document.querySelector('form.search-form-wrapper input[name="sort"]');
            if(sortInput) {
                sortInput.value = sort || 'latest';
            } else if (sort) {
                const input = document.createElement('input');
                input.type = 'hidden'; input.name = 'sort'; input.value = sort;
                document.querySelector('form.search-form-wrapper').appendChild(input);
            }

            fetchFilteredInstructors(url);
        });
    });

    // Search Form Submission
    const searchForm = document.querySelector('.search-form-wrapper');
    if(searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const url = new URL(this.action);
            const formData = new FormData(this);
            formData.forEach((value, key) => {
                if(value) url.searchParams.set(key, value);
            });
            fetchFilteredInstructors(url.toString());
        });
    }

    // Handle Pagination Links
    document.body.addEventListener('click', function(e) {
        if(e.target.closest('.custom-premium-pagination .page-link')) {
            const link = e.target.closest('.custom-premium-pagination .page-link');
            if(!link.hasAttribute('href')) return;
            
            e.preventDefault();
            const url = link.getAttribute('href');
            fetchFilteredInstructors(url);
            
            // Scroll to top of grid smoothly
            document.querySelector('.instructors-content').scrollIntoView({ behavior: 'smooth' });
        }
    });

    // Handle Browser Back/Forward
    window.addEventListener('popstate', function(e) {
        if(e.state && e.state.path) {
            fetchFilteredInstructors(e.state.path);
        } else {
            window.location.reload();
        }
    });

});
</script>
@endpush

