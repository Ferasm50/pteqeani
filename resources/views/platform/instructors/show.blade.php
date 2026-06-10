@extends('platform.layouts.app')

@section('title', $instructor->full_name . ' - ' . config('app.name', 'تقني'))

@section('content')

{{-- ================= PREMIUM HERO SECTION ================= --}}
<section class="premium-hero position-relative overflow-hidden pt-5 pb-10">
    <div class="hero-bg-shapes">
        <div class="shape-1"></div>
        <div class="shape-2"></div>
        <div class="shape-3"></div>
    </div>
    
    <div class="container position-relative z-2 py-5" data-aos="fade-up">
        <div class="row align-items-center">
            <div class="col-lg-7 text-center text-lg-start mb-5 mb-lg-0">
                <div class="d-inline-flex align-items-center bg-white bg-opacity-10 rounded-pill px-3 py-1 mb-3 text-white-50 small border border-white border-opacity-10">
                    <span class="badge bg-primary rounded-pill ms-2">خبير معتمد</span>
                    <span>انضم منذ {{ $instructor->created_at->format('M Y') }}</span>
                </div>
                
                <h1 class="display-3 fw-bold text-white mb-3">{{ $instructor->full_name }}</h1>
                <p class="fs-4 text-white-50 mb-4 opacity-75">
                    {{ $instructor->instructor?->title ?? 'خبير ومدرب تقني رائد في مجاله' }}
                </p>

                <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3 mt-4">
                    <a href="#courses-section" class="btn btn-primary btn-lg rounded-pill px-5 py-3 fw-bold shadow-lg">
                        <i class="fas fa-play-circle ms-2"></i> استكشف الكورسات
                    </a>
                    <a href="#about-section" class="btn btn-outline-light btn-lg rounded-pill px-5 py-3 fw-bold border-2">
                        <i class="fas fa-user ms-2"></i> نبذة عني
                    </a>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="hero-visual-wrapper position-relative mx-auto ms-lg-auto me-lg-0" style="max-width: 400px;">
                    <div class="avatar-frame shadow-2xl">
                        <img src="{{ $instructor->profile_picture ? asset('storage/'.$instructor->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($instructor->full_name).'&size=400&background=random' }}" 
                             class="img-fluid rounded-4 object-fit-cover" 
                             style="width: 100%; height: 450px;" alt="{{ $instructor->full_name }}">
                    </div>

                    <div class="floating-stat stat-1 shadow-lg bg-white rounded-4 p-3 animate-float">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2 me-3">
                                <i class="fas fa-user-graduate fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0 text-dark">{{ number_format($totalStudents) }}</h5>
                                <span class="small text-muted">طالب عالمي</span>
                            </div>
                        </div>
                    </div>

                    <div class="floating-stat stat-2 shadow-lg bg-white rounded-4 p-3 animate-float delay-1">
                        <div class="d-flex align-items-center">
                            <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-2 me-3">
                                <i class="fas fa-star fs-4"></i>
                            </div>
                            <div>
                                <h5 class="fw-bold mb-0 text-dark">{{ number_format($averageRating, 1) }}</h5>
                                <span class="small text-muted">متوسط التقييم</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 1. ABOUT SECTION (MODERN VERSION) ================= --}}
<section id="about-section" class="py-5 premium-dynamic-bg border-bottom">
    <div class="bg-shape-glow glow-1"></div>
    <div class="bg-shape-glow glow-2"></div>
    <div class="container py-4 section-content">
        <div class="row g-5 align-items-start">
            <div class="col-lg-8" data-aos="fade-left">
                <div class="section-title mb-4">
                    <h3 class="fw-bold text-dark mb-3"><i class="fas fa-user text-primary ms-2"></i> عن المدرب</h3>
                    <div class="bg-primary rounded-pill mb-4" style="width: 50px; height: 5px;"></div>
                </div>
                <div class="text-dark opacity-75 fs-5 lh-lg mb-5">
                    {!! nl2br(e($instructor->instructor?->bio ?? 'أهلاً بكم في ملفي الشخصي. أقدم مجموعة من أفضل الكورسات التعليمية بهدف نقل المعرفة التقنية وتبسيطها للطلبة لمساعدتهم في الانطلاق بسوق العمل.')) !!}
                </div>

                @if($instructor->instructor?->certificates)
                <div class="bg-light rounded-4 p-4 border-start border-primary border-5">
                    <h5 class="fw-bold text-dark mb-3"><i class="fas fa-award text-warning ms-2"></i> الخبرات والشهادات</h5>
                    <p class="mb-0 text-muted">{{ $instructor->instructor->certificates }}</p>
                </div>
                @endif
            </div>
            
            <div class="col-lg-4" data-aos="fade-right">
                <div class="quick-stats-card p-5 text-center shadow-lg rounded-5 border-0 position-relative overflow-hidden bg-white">
                    <div class="stat-card-overlay"></div>
                    <div class="position-relative z-2">
                        <div class="bg-primary bg-opacity-10 rounded-circle w-60px h-60px d-flex align-items-center justify-content-center mx-auto mb-4">
                            <i class="fas fa-chart-line text-primary fs-3"></i>
                        </div>
                        <h4 class="fw-bold text-dark mb-2">إحصائيات سريعة</h4>
                        <p class="text-muted small mb-4">نظرة سريعة على الإنجازات</p>
                        
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="stat-mini-box p-3 rounded-4 bg-white shadow-sm border border-light">
                                    <h3 class="fw-bold text-primary mb-1">{{ $instructor->courses_count }}</h3>
                                    <span class="small text-muted">كورس</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="stat-mini-box p-3 rounded-4 bg-white shadow-sm border border-light">
                                    <h3 class="fw-bold text-success mb-1">{{ number_format($totalStudents) }}</h3>
                                    <span class="small text-muted">طالب</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 2. COURSES SECTION (WHITE BACKGROUND) ================= --}}
<section id="courses-section" class="py-5 bg-white overflow-hidden">
    <div class="container py-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-end mb-5" data-aos="fade-up">
            <div class="section-title text-center text-md-start mb-4 mb-md-0">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-2 fw-bold">المنشورات الحالية</span>
                <h2 class="fw-bold text-dark display-5 mb-2">المسار التعليمي</h2>
                <p class="text-muted mb-0 fs-5">استكشف الكورسات المصممة خصيصاً لمساعدتك على الاحتراف</p>
            </div>
            <div class="text-muted fw-bold">
                 إجمالي النتائج: <span class="text-primary">{{ $courses->total() }}</span>
            </div>
        </div>

        <div class="row g-5">
            @forelse($courses as $course)
                @php $version = $course->currentVersion; @endphp
                <div class="col-lg-4 col-md-6 h-100" data-aos="zoom-in" data-aos-delay="{{ $loop->iteration * 50 }}">
                    <div class="premium-card-wrapper h-100">
                        <div class="course-modern-card bg-white rounded-5 shadow-soft border overflow-hidden d-flex flex-column h-100 transition-all shadow-sm">
                            
                            {{-- Thumbnail with Overlay & Hover CTA --}}
                            <div class="card-thumb-container position-relative overflow-hidden" style="height: 240px;">
                                <img src="{{ $version->thumbnail ? asset('storage/'.$version->thumbnail) : 'https://placehold.co/600x400/f8f9fa/a3a3a3?text=Course' }}" 
                                     class="card-img-top w-100 h-100 object-fit-cover transition-scale" alt="{{ $version->title }}">
                                
                                <div class="card-glass-overlay position-absolute inset-0 d-flex flex-column p-4 justify-content-between">
                                    <div class="overlay-top d-flex justify-content-between align-items-start">
                                        <span class="badge bg-white bg-opacity-90 text-dark rounded-pill px-3 py-2 small fw-bold shadow-sm">
                                            {{ $course->category->name ?? 'تقني' }}
                                        </span>
                                        @isset($studentTransactions[$course->id])
                                            @if($studentTransactions[$course->id] == 'approved')
                                                <div class="badge bg-success rounded-circle p-2 shadow-lg scale-in">
                                                    <i class="fas fa-check text-white"></i>
                                                </div>
                                            @endif
                                        @endisset
                                    </div>
                                    
                                    <div class="overlay-center text-center opacity-0 transition-300 transform-y-20">
                                        <a href="{{ route('courses.show', $course->id) }}" class="btn btn-primary rounded-pill px-4 py-2 fw-bold text-white shadow-lg">
                                            عرض وتجربة <i class="fas fa-play-circle ms-1"></i>
                                        </a>
                                    </div>
                                    
                                    <div class="overlay-bottom">
                                        <div class="d-inline-flex align-items-center bg-white bg-opacity-90 backdrop-blur rounded-pill px-2 py-1 text-dark border border-light x-small shadow-sm">
                                            <i class="fas fa-star text-warning me-1"></i>
                                            <span class="fw-bold">{{ number_format($course->avg_rating, 1) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Card Body --}}
                            <div class="card-body p-4 d-flex flex-column">
                                <h5 class="fw-bold text-dark mb-3 lh-base multi-line-truncate-2" style="min-height: 3.2rem;">
                                    {{ $version->title }}
                                </h5>

                                <div class="row g-0 py-3 border-top border-bottom border-light mb-4">
                                    <div class="col-4 text-center border-end">
                                        <small class="text-muted d-block mb-1">الطلاب</small>
                                        <div class="fw-bold text-dark small"><i class="fas fa-users text-primary me-1"></i>{{ $course->students_count }}</div>
                                    </div>
                                    <div class="col-4 text-center border-end">
                                        <small class="text-muted d-block mb-1">الدروس</small>
                                        <div class="fw-bold text-dark small"><i class="fas fa-book-open text-primary me-1"></i>{{ $course->lessons_count }}</div>
                                    </div>
                                    <div class="col-4 text-center">
                                        <small class="text-muted d-block mb-1">الوقت</small>
                                        <div class="fw-bold text-dark small"><i class="fas fa-clock text-primary me-1"></i>{{ $course->duration ?? '--' }}h</div>
                                    </div>
                                </div>

                                <div class="mt-auto d-flex align-items-center justify-content-between">
                                    <div class="course-price">
                                        @if($version->price > 0)
                                            <div class="text-primary h4 fw-bold mb-0">${{ number_format($version->price, 2) }}</div>
                                        @else
                                            <div class="text-success h4 fw-bold mb-0">مجاناً</div>
                                        @endif
                                    </div>

                                    @isset($studentTransactions[$course->id])
                                        @if($studentTransactions[$course->id] == 'approved')
                                            <a href="{{ route('courses.show', $course->id) }}" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-bold">
                                                دخول <i class="fas fa-arrow-left ms-2 small"></i>
                                            </a>
                                        @elseif($studentTransactions[$course->id] == 'pending_review')
                                            <button class="btn btn-secondary rounded-pill px-4 py-2 opacity-50" disabled>
                                                قيد المراجعة
                                            </button>
                                        @endif
                                    @else
                                        <a href="{{ route('courses.show', $course->id) }}" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm fw-bold">
                                            اشترك الآن <i class="fas fa-bolt ms-2 small"></i>
                                        </a>
                                    @endisset
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 py-10 text-center" data-aos="fade-up">
                    <div class="bg-light rounded-5 p-5 border-dashed text-center">
                         <div class="empty-state-icon bg-white rounded-circle w-100px h-100px d-flex align-items-center justify-content-center mx-auto mb-4 shadow-sm">
                            <i class="fas fa-graduation-cap display-4 text-muted opacity-50"></i>
                         </div>
                         <h3 class="fw-bold text-dark mb-2">في انتظار الكورسات القادمة</h3>
                         <p class="text-muted mx-auto" style="max-width: 400px;">المدرب يعمل حالياً على إعداد محتوى تعليمي احترافي سيُضاف قريباً جداً.</p>
                    </div>
                </div>
            @endforelse
        </div>

        @if($courses->hasPages())
            <div class="mt-5 d-flex justify-content-center" data-aos="fade-up">
                {{ $courses->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</section>

{{-- ================= 3. RATING & REVIEWS SECTION (WHITE BACKGROUND) ================= --}}
<section id="reviews-section" class="py-5 bg-white position-relative">
    <div class="container py-5">
        <div class="row g-5">
            {{-- Left: Rating Distribution Analysis --}}
            <div class="col-lg-4" data-aos="fade-left">
                <div class="rating-analysis-card sticky-top bg-white border border-light shadow-2xl rounded-5 p-5" style="top: 100px; z-index: 5;">
                    <div class="text-center mb-5">
                        <h6 class="text-primary fw-bold text-uppercase tracking-wider mb-2">تقييم الطلاب</h6>
                        <div class="display-1 fw-bold text-dark mb-1 lh-1">{{ number_format($averageRating, 1) }}</div>
                        <div class="rating-stars text-warning fs-3 mb-3">
                            @for($i=1; $i<=5; $i++)
                                <i class="fas fa-star {{ $i <= round($averageRating) ? '' : 'text-light opacity-50' }}"></i>
                            @endfor
                        </div>
                        <p class="text-muted fw-bold small">بناءً على {{ $instructor->reviews_count ?? 0 }} مراجعة صادقة</p>
                    </div>

                    <div class="distribution-bars">
                        @foreach([5, 4, 3, 2, 1] as $star)
                        <div class="d-flex align-items-center mb-3">
                            <div class="star-label me-3 d-flex align-items-center" style="min-width: 70px;">
                                <span class="fw-bold text-dark me-1">{{ $star }}</span>
                                <i class="fas fa-star text-warning small"></i>
                            </div>
                            <div class="progress flex-grow-1 bg-light rounded-pill" style="height: 10px;">
                                <div class="progress-bar bg-warning rounded-pill transition-all duration-1000" 
                                     style="width: {{ $ratingDistribution[$star]['percentage'] }}%"></div>
                            </div>
                            <div class="percentage-label ms-3 small text-muted" style="min-width: 40px;">
                                {{ $ratingDistribution[$star]['percentage'] }}%
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-5 pt-4 border-top text-center">
                        <div class="d-inline-flex align-items-center py-2 px-4 rounded-pill bg-success bg-opacity-10 text-success fw-bold small">
                            <i class="fas fa-check-circle me-2"></i> %98 رضا إيجابي
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: Student Review Cards --}}
            <div class="col-lg-8" data-aos="fade-right">
                <div class="section-title mb-5">
                    <h2 class="fw-bold text-dark mb-3">تجارب الطلاب الحقيقية</h2>
                    <p class="text-muted border-start border-primary border-4 ps-3">نحن فخورون بالنتائج التي حققها طلابنا عبر كورسات {{ $instructor->full_name }}</p>
                </div>

                <div class="reviews-wrapper d-grid gap-4">
                    @forelse($reviews as $review)
                        <div class="modern-review-card bg-white p-4 rounded-5 border border-light shadow-sm transition-all hover-transform">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start mb-4">
                                <div class="d-flex align-items-center">
                                    <div class="student-avatar position-relative me-3">
                                        <img src="{{ $review->student->profile_picture ? asset('storage/'.$review->student->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($review->student->full_name).'&background=random' }}" 
                                             class="rounded-circle shadow-sm border border-white border-2" width="65" height="65">
                                        <div class="verified-badge position-absolute bottom-0 end-0 bg-success rounded-circle border border-white" style="width: 18px; height: 18px; display: flex; align-items: center; justify-content: center;">
                                            <i class="fas fa-check text-white" style="font-size: 8px;"></i>
                                        </div>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1">{{ $review->student->full_name }}</h6>
                                        <div class="text-warning x-small">
                                            @for($i=1; $i<=5; $i++)
                                                <i class="fas fa-star {{ $i <= $review->rating ? '' : 'text-light opacity-50' }}"></i>
                                            @endfor
                                            <span class="text-muted ms-2">{{ $review->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="badge bg-light text-dark px-3 mt-3 mt-md-0 py-2 rounded-pill x-small border border-light">
                                    <span class="text-muted">كورس:</span> 
                                    <a href="{{ route('courses.show', $review->course_id) }}" class="text-primary text-decoration-none fw-bold ms-1">
                                        {{ $review->course->currentVersion->title }}
                                    </a>
                                </div>
                            </div>
                            <div class="review-content bg-light bg-opacity-50 p-4 rounded-4 position-relative">
                                <i class="fas fa-quote-left text-primary opacity-25 position-absolute top-0 start-0 m-3 fs-1"></i>
                                <p class="mb-0 text-dark opacity-75 lh-lg fs-6 position-relative z-2">
                                    {{ $review->comment ?: 'لم يترك الطالب تعليقاً نصياً، لكن التقييم يشير إلى رضا تام عن محتوى الكورس المتميز.' }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <div class="empty-reviews text-center py-5 bg-light rounded-5 border-dashed">
                             <img src="https://cdni.iconscout.com/illustration/premium/thumb/review-not-found-illustration-download-in-svg-png-gif-file-formats--message-box-error-data-miscellaneous-pack-people-illustrations-5240217.png" 
                                  style="max-width: 200px;" class="mb-4 opacity-50 grayscale">
                             <h4 class="text-muted">نحن في انتظار أول مراجعة منك!</h4>
                             <p class="text-muted small">هذا المدرب بدأ حديثاً في نشر المراجعات، كن أول من يكتب تجربته.</p>
                        </div>
                    @endforelse

                    @if($reviews->hasPages())
                        <div class="pagination-wrapper mt-4 d-flex justify-content-center">
                            {{ $reviews->links('pagination::bootstrap-5') }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= 4. OTHER INSTRUCTORS SECTION ================= --}}
@if($otherInstructors->count() > 0)
<section id="others-section" class="py-5 premium-dynamic-bg border-top">
    <div class="bg-shape-glow glow-3 opacity-10"></div>
    <div class="container py-4 section-content">
        <div class="section-title text-center mb-5" data-aos="fade-up">
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill mb-3 fw-bold">استكشف المزيد</span>
            <h2 class="fw-bold text-dark display-5">مجتمع مدربين تقني</h2>
            <p class="text-muted mx-auto" style="max-width: 600px;">تعرف على أفضل الخبراء الآخرين الذين يشاركون خبراتهم لنمو مسارك المهني</p>
        </div>

        <div class="row g-4 justify-content-center">
            @foreach($otherInstructors as $other)
            <div class="col-lg-3 col-md-6 h-100" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 100 }}">
                <a href="{{ route('instructors.show', $other->id) }}" class="text-decoration-none d-block h-100">
                    <div class="instructor-premium-card bg-white rounded-5 p-5 text-center shadow-soft border-0 transition-all h-100 hover-lift shadow-sm">
                        <div class="avatar-box mb-4 position-relative d-inline-block">
                            <div class="avatar-ring position-absolute inset-0 border border-primary border-2 rounded-circle scale-out opacity-20"></div>
                            <img src="{{ $other->profile_picture ? asset('storage/'.$other->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($other->full_name).'&size=100&background=random' }}" 
                                 class="rounded-circle shadow-lg border border-white border-4 relative z-2" width="100" height="100" alt="{{ $other->full_name }}">
                        </div>
                        <h5 class="fw-bold text-dark mb-1 text-truncate">{{ $other->full_name }}</h5>
                        <p class="small text-primary fw-bold text-uppercase tracking-tighter mb-4">{{ $other->instructor?->title ?? 'خبير تقني' }}</p>
                        
                        <div class="d-flex justify-content-center gap-2 mb-4">
                            <div class="badge bg-light text-dark px-3 py-2 rounded-pill small border border-light">
                                <i class="fas fa-layer-group text-primary me-1"></i> {{ $other->courses_count }} كورس
                            </div>
                        </div>
                        
                        <div class="btn btn-outline-primary btn-sm rounded-pill w-100 fw-bold py-2 border-2">عرض الملف</div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-6">
            <a href="{{ route('instructors.index') }}" class="btn btn-premium-primary rounded-pill px-5 py-3 fw-bold shadow-lg text-decoration-none">
                تصفح جميع المدربين <i class="fas fa-external-link-alt ms-2 small"></i>
            </a>
        </div>
    </div>
</section>
@endif

@endsection

@push('styles')
<style>
/* CSS VARIABLES FOR PREMIUM LOOK */
:root {
    --premium-primary-gradient: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    --premium-success-gradient: linear-gradient(135deg, #10b981 0%, #059669 100%);
    --soft-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.05);
    --hover-shadow: 0 30px 60px -12px rgba(59, 130, 246, 0.15);
}

/* PREMIUM HERO SECTION */
.premium-hero {
    background: linear-gradient(135deg, #4c1d95 0%, #1e1b4b 100%);
    min-height: 550px;
    position: relative;
    z-index: 1;
}

.hero-bg-shapes div {
    position: absolute;
    filter: blur(80px);
    opacity: 0.35;
    border-radius: 50%;
}

.shape-1 { width: 400px; height: 400px; background: #8b5cf6; top: -100px; left: -100px; }
.shape-2 { width: 300px; height: 300px; background: #6366f1; bottom: -50px; right: 10%; }
.shape-3 { width: 250px; height: 250px; background: #d946ef; top: 20%; right: -50px; }

.hero-visual-wrapper { perspective: 1000px; }
.avatar-frame {
    border: 10px solid rgba(255,255,255,0.1);
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(10px);
    transform: rotate3d(1, 1, 1, 5deg);
    border-radius: 2rem;
    box-shadow: 0 40px 100px -20px rgba(0,0,0,0.5);
}

.multi-line-truncate-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }

/* PREMIUM DYNAMIC BACKGROUND */
.premium-dynamic-bg {
    position: relative;
    background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
    overflow: hidden;
}

.bg-shape-glow {
    position: absolute;
    filter: blur(100px);
    opacity: 0.15;
    z-index: 0;
    pointer-events: none;
    border-radius: 50%;
}

.glow-1 { width: 400px; height: 400px; background: #3b82f6; top: -100px; left: -100px; }
.glow-2 { width: 300px; height: 300px; background: #8b5cf6; bottom: -50px; right: 5%; }
.glow-3 { width: 250px; height: 250px; background: #ec4899; top: 20%; right: -50px; }

.section-content { position: relative; z-index: 2; }

/* ABOUT SECTION CARDS */
.quick-stats-card { background: #fff; z-index: 1; transition: all 0.5s ease; border-radius: 2rem !important; }
.stat-card-overlay { 
    position: absolute; bottom: 0; right: 0; width: 150px; height: 150px; 
    background: radial-gradient(circle, rgba(59, 130, 246, 0.05) 0%, transparent 70%); 
    z-index: 0; transform: translate(30%, 30%); 
}
.stat-mini-box { transition: transform 0.3s ease; border-radius: 1rem !important; }
.stat-mini-box:hover { transform: translateY(-5px); }

/* MODERN COURSE CARDS */
.course-modern-card { transition: all 0.5s cubic-bezier(0.19, 1, 0.22, 1); border-color: #e9ecef !important; }
.course-modern-card:hover { transform: translateY(-12px); box-shadow: var(--hover-shadow) !important; border-color: transparent !important; }

.card-thumb-container img { transition: transform 0.8s ease; }
.course-modern-card:hover .card-img-top { transform: scale(1.1) rotate(1deg); }

.card-glass-overlay { background: linear-gradient(to bottom, rgba(0,0,0,0), rgba(0,0,0,0.3)); transition: opacity 0.4s; }
.course-modern-card:hover .card-glass-overlay { background: linear-gradient(to bottom, rgba(0,0,0,0.1), rgba(0,0,0,0.5)); }
.course-modern-card:hover .overlay-center { opacity: 1; transform: translateY(0); }
.transform-y-20 { transform: translateY(20px); }

/* RATING sidebar */
.rating-analysis-card { transition: all 0.3s ease; border-color: #e9ecef !important; }
.shadow-2xl { box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15) !important; }

/* REVIEW CARDS */
.modern-review-card { transition: all 0.3s ease; border-color: #e9ecef !important; }
.hover-transform:hover { transform: scale(1.01); box-shadow: 0 15px 35px -10px rgba(0,0,0,0.1) !important; }

/* INSTRUCTOR CARDS */
.instructor-premium-card { border: 1.5px solid transparent !important; }
.hover-lift:hover { transform: translateY(-10px); background: #fff !important; border-color: rgba(59, 130, 246, 0.1) !important; box-shadow: var(--hover-shadow) !important; }
.avatar-ring { transition: transform 0.5s ease, opacity 0.5s ease; }
.instructor-premium-card:hover .avatar-ring { transform: scale(1.3); opacity: 0.1; }

/* BUTTONS */
.btn-premium-primary { background: var(--premium-primary-gradient); color: white; border: none; transition: transform 0.3s ease, box-shadow 0.3s ease; }
.btn-premium-primary:hover { transform: translateY(-3px); box-shadow: 0 10px 20px -5px rgba(37, 99, 235, 0.4); color: white; }

.btn-premium-success { background: var(--premium-success-gradient); color: white; border: none; transition: transform 0.3s ease, box-shadow 0.3s ease; }
.btn-premium-success:hover { transform: translateY(-3px); box-shadow: 0 10px 20px -5px rgba(16, 185, 129, 0.4); color: white; }

.btn-outline-primary { border-color: #3b82f6; color: #3b82f6; transition: all 0.3s; }
.btn-outline-primary:hover { background: #3b82f6; color: white !important; }

/* HERO SECTION FLOATING STATS */
.floating-stat {
    position: absolute;
    animation-duration: 3s;
    animation-iteration-count: infinite;
    animation-timing-function: ease-in-out;
}

.stat-1 {
    top: 20px;
    left: -20px;
    animation-name: float;
}

.stat-2 {
    bottom: 40px;
    right: -20px;
    animation-name: float;
    animation-delay: 1.5s;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-15px); }
}

.delay-1 {
    animation-delay: 1.5s;
}

/* SHARED UTILS */
.transition-300 { transition: 0.3s ease-in-out; }
.duration-1000 { transition-duration: 1000ms !important; }
.tracking-wider { letter-spacing: 0.1em; }
.tracking-tighter { letter-spacing: -0.05em; }
.opacity-10 { opacity: 0.1; }
.scale-in { animation: scaleIn 0.3s cubic-bezier(0.34, 1.56, 0.64, 1); }
@keyframes scaleIn { from { transform: scale(0); } to { transform: scale(1); } }

/* PAGINATION OVERRIDE */
.pagination .page-item .page-link { border-radius: 12px; margin: 0 3px; border: 1px solid #e9ecef; background: #fff; color: #6c757d; font-weight: 600; }
.pagination .page-item.active .page-link { background: #3b82f6; color: white; border-color: #3b82f6; }
.pagination .page-item .page-link:hover { background: #f8f9fa; color: #3b82f6; }

/* RTL Fix for Arrows */
[dir="rtl"] .fa-arrow-left { transform: rotate(180deg); }
[dir="rtl"] .fa-arrow-right { transform: rotate(180deg); }

/* Progress Bar Background */
.progress {
    background-color: #e9ecef !important;
}

.avatar-frame {
    border-radius: 2rem;
    overflow: hidden;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    border: 1px solid rgba(255, 255, 255, 0.1);
}

/* Backdrop blur helper */
.backdrop-blur {
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
}
</style>
@endpush