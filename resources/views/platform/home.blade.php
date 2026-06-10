@extends('platform.layouts.app')

@section('title', 'الصفحة الرئيسية - ' . config('app.name', 'تقني'))

@section('content')

{{-- ================= HERO SECTION (Dynamic & Responsive) ================= --}}
<section id="hero" class="hero-premium section position-relative overflow-hidden d-flex align-items-center py-4 py-lg-5" style="min-height: 85vh;">
  <div class="hero-backdrop">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
  </div>

  <div class="container position-relative z-2 py-4 mt-5 mt-lg-0">
    <div class="row align-items-center justify-content-between g-4 g-lg-5">
      <div class="col-lg-6 text-center text-lg-end" data-aos="fade-left">
        <div class="hero-badge mb-3 mb-lg-4 d-inline-flex align-items-center gap-2">
            <span class="pulse-icon"></span>
            @auth
                <span class="text-uppercase tracking-wider fw-bold small text-white opacity-75">مرحباً، أكمل تعلمك 🚀</span>
            @else
                <span class="text-uppercase tracking-wider fw-bold small text-white opacity-75">منصة تعليمية رائدة 🚀</span>
            @endauth
        </div>
        <h1 class="display-4 display-md-3 fw-black text-white mb-3 mb-lg-4 lh-tight">
          ارتقِ بمستقبلك مع <span class="text-gradient-primary">تقني</span>
        </h1>
        <p class="lead text-white opacity-75 mb-4 mb-lg-5 fs-5 fs-md-4 fw-medium mx-auto mx-lg-0" style="max-width: 600px;">
          اكتشف عالماً من المعرفة مع نخبة المدربين. تعلم أحدث التقنيات وطور مسيرتك المهنية بخطوات واثقة.
        </p>

        {{-- Premium Search Bar (Responsive) --}}
        <div class="hero-search-wrap mb-4 mb-lg-5" data-aos="zoom-in">
          <form action="{{ route('courses.index') }}" method="GET" class="glass-search-box d-flex flex-column flex-md-row align-items-stretch p-1 p-md-2 gap-2">
            <div class="search-input-group flex-grow-1 d-flex align-items-center px-3 py-2 py-md-0">
              <i class="bi bi-search text-white opacity-50 fs-5"></i>
              <input type="text" name="search" class="form-control bg-transparent border-0 text-white shadow-none ms-2" placeholder="عن ماذا تبحث للتعلم؟">
            </div>
            <button type="submit" class="btn btn-premium px-5 py-3 rounded-pill fw-black shadow-lg">ابدأ البحث</button>
          </form>
        </div>
        
        <div class="d-flex flex-wrap justify-content-center justify-content-lg-start gap-3">
          <a href="{{ route('courses.index') }}" class="btn btn-premium btn-lg px-5 py-3 fw-black shadow-lg">
            <i class="bi bi-grid-fill me-2"></i>استكشف الكورسات
          </a>
          @guest
            <a href="{{ route('register') }}" class="btn btn-glass btn-lg px-5 py-3 fw-black">
              أنشئ حسابك الآن
            </a>
          @else
            <a href="{{ route('student.courses.index') }}" class="btn btn-glass btn-lg px-5 py-3 fw-black">
              اذهب إلى دوراتي
            </a>
          @endguest
        </div>
      </div>
      
      <div class="col-lg-5 d-none d-lg-block" data-aos="fade-right">
        <div class="hero-image-stack position-relative">
          <div class="image-glass-frame p-2 rounded-5 shadow-lg">
            <img src="{{ asset('assets/img/education/courses-13.webp') }}" class="img-fluid rounded-4" alt="Education" loading="lazy">
          </div>
          <div class="floating-card card-1 shadow-sm" style="animation: float 4s ease-in-out infinite;">
            <div class="d-flex align-items-center gap-3">
              <div class="bg-success rounded-circle p-2 text-white"><i class="bi bi-check2-circle fs-5"></i></div>
              <div class="text-dark"><div class="fw-bold fs-6">+50k</div><div class="small opacity-75">طالب نشط</div></div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ================= STATS SECTION ================= --}}
<section class="stats-premium py-3">
  <div class="container">
    <div class="premium-card bg-white shadow-sm p-4 p-lg-5" style="margin-top: -80px; position: relative; z-index: 20;">
      <div class="row g-4 text-center">
        <div class="col-6 col-lg-3 border-end-responsive">
          <div class="stat-item">
            <h2 class="display-6 fw-black text-dark mb-1 purecounter" data-purecounter-start="0" data-purecounter-end="{{ $stats['students'] }}" data-purecounter-duration="1.5">0</h2>
            <p class="text-muted fw-bold small text-uppercase opacity-75">متعلم</p>
          </div>
        </div>
        <div class="col-6 col-lg-3 border-end-responsive">
          <div class="stat-item">
            <h2 class="display-6 fw-black text-dark mb-1 purecounter" data-purecounter-start="0" data-purecounter-end="{{ $stats['courses'] }}" data-purecounter-duration="1.5">0</h2>
            <p class="text-muted fw-bold small text-uppercase opacity-75">كورس</p>
          </div>
        </div>
        <div class="col-6 col-lg-3 border-end-responsive">
          <div class="stat-item">
            <h2 class="display-6 fw-black text-dark mb-1 purecounter" data-purecounter-start="0" data-purecounter-end="{{ $stats['instructors'] }}" data-purecounter-duration="1.5">0</h2>
            <p class="text-muted fw-bold small text-uppercase opacity-75">خبير</p>
          </div>
        </div>
        <div class="col-6 col-lg-3">
          <div class="stat-item">
            <h2 class="display-6 fw-black text-dark mb-1 purecounter" data-purecounter-start="0" data-purecounter-end="{{ $stats['lessons'] }}" data-purecounter-duration="1.5">0</h2>
            <p class="text-muted fw-bold small text-uppercase opacity-75">درس</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ================= CATEGORIES SECTION ================= --}}
<section class="categories-premium py-5 mt-4">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-5 gap-3">
      <div class="section-title-premium text-lg-end">
        <h2 class="display-6 fw-black text-dark mb-0">استكشف <span class="text-primary">التصنيفات</span></h2>
      </div>
      <a href="{{ route('categories.index') }}" class="btn btn-outline-primary rounded-pill fw-bold px-4">عرض الكل</a>
    </div>

    <div class="row g-3 g-lg-4">
      @foreach($categories as $category)
        <div class="col-12 col-md-6 col-lg-3">
          <a href="{{ route('courses.index', ['category' => $category->id]) }}" class="text-decoration-none">
            <div class="category-card-premium p-4 text-center border-0 shadow-sm">
              <h5 class="fw-bold text-dark mb-1">{{ $category->name }}</h5>
              <span class="badge bg-light text-dark opacity-75">{{ $category->courses_count }} كورس</span>
            </div>
          </a>
        </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ================= POPULAR COURSES (Smart States) ================= --}}
<section class="popular-premium py-5 bg-light rounded-5 mt-5">
  <div class="container py-3">
    <div class="text-center mb-5">
      <h2 class="display-5 fw-black text-dark">الأكثر <span class="text-primary">طلباً</span></h2>
      <p class="text-muted">اختر مسارك التعليمي وابدأ فوراً</p>
    </div>

    <div class="row g-4">
      @foreach($popularCourses as $course)
        @php $version = $course->currentVersion; @endphp
        @if($version)
        <div class="col-12 col-md-6 col-lg-4">
          <div class="course-card-premium h-100 shadow-sm border-0">
            <div class="card-image-wrap">
              <img src="{{ $version->thumbnail ? asset('storage/'.$version->thumbnail) : 'https://placehold.co/600x400/f8f9fa/a3a3a3?text=Course' }}" class="card-img" alt="{{ $version->title }}" loading="lazy">
              <div class="card-labels">
                @auth
                  @php $txStatus = $studentTransactions[$course->id] ?? null; @endphp
                  @if ($txStatus === 'approved')
                    <span class="label-badge bg-success shadow-sm">✔ تم الشراء</span>
                  @elseif ($txStatus === 'pending_review')
                    <span class="label-badge bg-warning text-dark shadow-sm">⏳ قيد المراجعة</span>
                  @else
                    <span class="label-badge bg-white text-primary shadow-sm fw-bold">{{ $course->category->name ?? 'عام' }}</span>
                  @endif
                @else
                  <span class="label-badge bg-white text-primary shadow-sm fw-bold">{{ $course->category->name ?? 'عام' }}</span>
                @endauth
              </div>
            </div>

            <div class="card-content p-4">
              <h4 class="card-title mb-3 fs-5">
                <a href="{{ route('courses.show', $course->id) }}" class="text-dark text-decoration-none hover-text-primary">
                  {{ Str::limit($version->title, 55) }}
                </a>
              </h4>

              <div class="d-flex align-items-center gap-2 mb-4">
                  <img src="{{ $course->instructor->profile_picture ? asset('storage/'.$course->instructor->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($course->instructor->full_name).'&background=random' }}" class="instructor-avatar shadow-sm" alt="{{ $course->instructor->full_name }}" loading="lazy">
                  <span class="small fw-bold text-dark opacity-75">{{ $course->instructor->full_name }}</span>
              </div>

              <div class="d-flex align-items-center justify-content-between mt-auto pt-3 border-top border-light">
                <div class="price-wrap">
                  <span class="fs-5 fw-black text-dark">{{ $version->price > 0 ? number_format($version->price, 2).'$' : 'مجاني' }}</span>
                </div>
                @auth
                  @php $txStatus = $studentTransactions[$course->id] ?? null; @endphp
                  @if ($txStatus === 'approved')
                    <a href="{{ route('student.course.learn', $course->id) }}" class="btn btn-success rounded-pill px-4 fw-bold btn-sm">تعلم الآن</a>
                  @elseif ($txStatus === 'pending_review')
                    <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill fw-bold">انتظار...</span>
                  @else
                    <a href="{{ route('courses.show', $course->id) }}" class="btn btn-premium rounded-pill px-4 fw-bold btn-sm">شراء الآن</a>
                  @endif
                @else
                  <a href="{{ route('courses.show', $course->id) }}" class="btn btn-premium rounded-pill px-4 fw-bold btn-sm">شراء الآن</a>
                @endauth
              </div>
            </div>
          </div>
        </div>
        @endif
      @endforeach
    </div>
  </div>
</section>

{{-- ================= INSTRUCTORS SECTION ================= --}}
<section class="instructors-premium py-5">
  <div class="container py-4">
    <div class="text-center mb-5">
      <h2 class="display-6 fw-black text-dark mb-2">نخبة <span class="text-primary">المدربين</span></h2>
    </div>

    <div class="row g-4">
      @foreach($instructors as $instructor)
        <div class="col-12 col-md-6 col-lg-3">
          <div class="instructor-card-premium text-center p-4 border-0 shadow-sm">
            <div class="instructor-img-wrap mb-3 mx-auto">
              <img src="{{ $instructor->profile_picture ? asset('storage/'.$instructor->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($instructor->full_name).'&background=random' }}" class="instructor-img" alt="{{ $instructor->full_name }}" loading="lazy">
              <div class="verified-badge"><i class="bi bi-patch-check-fill"></i></div>
            </div>
            <h5 class="fw-black text-dark mb-0">{{ $instructor->full_name }}</h5>
            <p class="text-primary small fw-bold">{{ $instructor->instructor?->title ?? 'مدرب خبير' }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>

{{-- ================= CTA SECTION (Dynamic Logic) ================= --}}
<section class="cta-premium py-5 mb-5 overflow-hidden">
  <div class="container" data-aos="zoom-in">
    <div class="cta-glass-banner p-4 p-lg-5 text-center text-lg-start">
      <div class="row align-items-center">
        <div class="col-lg-8 mb-4 mb-lg-0">
          @auth
            <h2 class="display-6 fw-black text-white mb-2">مستعد للمزيد من التميز؟</h2>
            <p class="lead text-white opacity-90 mb-0">واصل رحلتك التعليمية اليوم واستكمل دروسك المتبقية للوصول للاحتراف.</p>
          @else
            <h2 class="display-6 fw-black text-white mb-2">ابدأ رحلة التميز المهني الآن</h2>
            <p class="lead text-white opacity-90 mb-0">سجل مجاناً وانضم لآلاف المتدربين لتطوير مهاراتك خطوة بخطوة.</p>
          @endauth
        </div>
        <div class="col-lg-4 text-lg-end text-center">
          @auth
            <a href="{{ route('student.courses.index') }}" class="btn btn-premium-white btn-lg px-5 py-3 fw-black shadow-lg">ابدأ التعلم الآن</a>
          @else
            <a href="{{ route('register') }}" class="btn btn-premium-white btn-lg px-5 py-3 fw-black shadow-lg">أنشئ حسابك فوراً</a>
          @endauth
        </div>
      </div>
    </div>
  </div>
</section>

@endsection

@push('styles')
<style>
/* Core Variables & Global Setup */
:root {
    --accent: #2563eb;
    --accent-dark: #1e40af;
    --premium-dark: #0f172a;
    --success-premium: #10b981;
}

body { overflow-x: hidden; line-height: 1.6; }
.fw-black { font-weight: 900 !important; }

/* Hero Refinements */
.hero-premium { background: var(--premium-dark); position: relative; }
.blob { position: absolute; border-radius: 50%; filter: blur(80px); opacity: 0.15; }
.blob-1 { width: 400px; height: 400px; background: var(--accent); top: -100px; left: -100px; }
.blob-2 { width: 300px; height: 300px; background: #6366f1; bottom: -50px; right: -50px; }

.text-gradient-primary { background: linear-gradient(135deg, #60a5fa 0%, #2563eb 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }

.glass-search-box {
    background: rgba(255, 255, 255, 0.08);
    backdrop-filter: blur(15px);
    border: 1px solid rgba(255, 255, 255, 0.15);
    border-radius: 50px;
    transition: all 0.2s ease;
}
.glass-search-box:focus-within { background: rgba(255, 255, 255, 0.12); border-color: var(--accent); }

.btn-premium { background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%); color: white !important; border: none; transition: all 0.2s ease; }
.btn-premium:hover { transform: translateY(-4px); box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3) !important; }

.btn-glass { background: rgba(255, 255, 255, 0.05); backdrop-filter: blur(5px); border: 1px solid rgba(255, 255, 255, 0.1); color: white !important; transition: all 0.2s ease; }

/* Stat Items */
.premium-card { border-radius: 24px; box-shadow: 0 10px 40px rgba(0,0,0,0.03) !important; }
.border-end-responsive { border-inline-end: 1px solid #f1f5f9; }
@media (max-width: 991px) { .border-end-responsive { border-inline-end: none; } }

/* Category Cards */
.category-card-premium { background: white; border-radius: 20px; transition: all 0.2s ease; }
.category-card-premium:hover { transform: translateY(-6px); box-shadow: 0 15px 30px rgba(0,0,0,0.05) !important; background: #f8fafc; }

/* Course Cards Clean UI */
.course-card-premium { background: white; border-radius: 24px; overflow: hidden; transition: all 0.2s ease; }
.course-card-premium:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(0,0,0,0.08) !important; }
.card-image-wrap { position: relative; height: 210px; overflow: hidden; }
.card-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease; }
.course-card-premium:hover .card-img { transform: scale(1.05); }
.card-labels { position: absolute; top: 12px; right: 12px; z-index: 5; }
.label-badge { padding: 6px 14px; border-radius: 50px; font-size: 0.7rem; font-weight: 800; }

.instructor-avatar { width: 32px; height: 32px; border-radius: 50%; border: 2px solid white; }

/* Instructor Cards */
.instructor-card-premium { background: white; border-radius: 24px; transition: all 0.2s ease; }
.instructor-img-wrap { position: relative; width: 100px; height: 100px; }
.instructor-img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; border: 3px solid white; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
.verified-badge { position: absolute; bottom: 5px; left: 5px; background: var(--success-premium); color: white; border-radius: 50%; width: 22px; height: 22px; font-size: 12px; display: flex; align-items: center; justify-content: center; }

/* CTA Glass Banner */
.cta-glass-banner { background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); border-radius: 32px; position: relative; overflow: hidden; }
.btn-premium-white { background: white; color: var(--accent) !important; border-radius: 50px; transition: all 0.2s ease; }
.btn-premium-white:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }

/* Animations */
@keyframes float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }

/* Mobile Optimizations */
@media (max-width: 767px) {
    .display-4 { font-size: 2.2rem; }
    .lead { font-size: 1rem !important; }
    .stats-premium .premium-card { margin-top: -40px; padding: 1.5rem !important; }
    .cta-glass-banner { padding: 2rem 1rem !important; }
    .btn-lg { width: 100%; }
}
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/@purecounterjs/purecounterjs/dist/purecounter_vanilla.js"></script>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    if(typeof PureCounter !== 'undefined') { new PureCounter(); }
  });
</script>
@endpush

