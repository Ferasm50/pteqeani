@extends('platform.layouts.app')

@section('title', 'كورساتي - ' . config('app.name', 'تقني'))

@section('content')

{{-- ================= PREMIUM DASHBOARD HERO ================= --}}
<section class="dashboard-premium-hero position-relative py-5 overflow-hidden mb-5">
    <div class="hero-gradient-overlay position-absolute top-0 start-0 w-100 h-100 z-0"></div>
    <div class="position-absolute z-0 glow-shape glow-1"></div>
    <div class="position-absolute z-0 glow-shape glow-2"></div>

    <div class="container position-relative z-1 py-4" data-aos="fade-down">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-4">
            <div class="text-center text-md-start">
                <h1 class="display-5 fw-black text-white mb-2 text-shadow"><i class="bi bi-collection-play me-2 text-primary"></i>كورساتي الخاصة</h1>
                <p class="text-white opacity-85 fw-light mb-0 fs-5">تابع تعلمك واكتسب مهارات جديدة من مكتبتك الخاصة</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('student.transactions.index') }}" class="btn btn-light bg-opacity-10 text-white border border-white border-opacity-25 rounded-pill px-4 fw-bold shadow-sm hover-bg-white hover-text-primary transition-300 backdrop-blur">
                    <i class="bi bi-wallet2 me-1"></i>المعاملات المالية
                </a>
                <a href="{{ route('courses.index') }}" class="btn btn-primary rounded-pill px-4 fw-bold shadow-lg hover-lift">
                    <i class="bi bi-compass me-1"></i>تصفح دورات جديدة
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ================= MAIN CONTENT ================= --}}
<section class="student-courses-page pb-5" style="margin-top: -40px; position: relative; z-index: 10;">
  <div class="container max-w-container" data-aos="fade-up">

    @if ($enrollments->isEmpty())
      <div class="card border-0 shadow-sm rounded-4 bg-white text-center py-5 hover-shadow transition-300">
        <div class="card-body p-5">
            <div class="mb-4 position-relative d-inline-block">
                <div class="position-absolute top-50 start-50 translate-middle bg-primary bg-opacity-10 rounded-circle" style="width: 120px; height: 120px;"></div>
                <i class="bi bi-box-seam text-primary position-relative z-1" style="font-size: 4rem;"></i>
            </div>
            <h4 class="fw-bold text-dark mb-2">لم تشترك في أي دورة بعد!</h4>
            <p class="text-muted fw-medium mb-4">اكتشف أحدث الدورات المتاحة وابدأ رحلتك التعليمية الآن لتطوير مهاراتك.</p>
            <a href="{{ route('courses.index') }}" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-sm hover-lift">
            استكشف الكورسات المتاحة <i class="bi bi-arrow-left ms-2"></i>
            </a>
        </div>
      </div>
    @else
      <div class="row g-4">
        @foreach ($enrollments as $enrollment)
          @php
            $course  = $enrollment->course;
            $version = $course->currentVersion;
          @endphp
          <div class="col-md-6 col-lg-4">
            <div class="card h-100 border border-light shadow-sm rounded-4 overflow-hidden hover-lift hover-shadow transition-300">
              
              {{-- صورة الكورس --}}
              <div class="position-relative overflow-hidden group">
                <img src="{{ $version->thumbnail ? asset('storage/'.$version->thumbnail) : 'https://placehold.co/600x340/f8f9fa/a3a3a3?text=Course' }}"
                     class="w-100 object-fit-cover transition-scale" style="height:200px;"
                     alt="{{ $version->title }}">
                <div class="position-absolute top-0 start-0 w-100 h-100 card-glass-overlay d-flex align-items-center justify-content-center transition-300">
                    <button class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center shadow-lg preview-play-btn" style="width: 60px; height: 60px;">
                        <i class="bi bi-play-fill text-white ms-1 fs-3"></i>
                    </button>
                </div>
                <span class="position-absolute top-0 end-0 m-3 badge bg-success bg-opacity-90 rounded-pill px-3 py-2 shadow-sm border border-success border-opacity-50 backdrop-blur">
                  <i class="bi bi-unlock-fill me-1"></i>مُتاح لك
                </span>
              </div>

              <div class="card-body p-4 d-flex flex-column">
                <h5 class="fw-bold text-dark mb-3 lh-base flex-grow-1">{{ $version->title }}</h5>

                {{-- المدرب --}}
                <div class="d-flex align-items-center mb-4 pb-3 border-bottom border-light">
                  <img src="{{ $course->instructor->profile_picture
                        ? asset('storage/'.$course->instructor->profile_picture)
                        : 'https://ui-avatars.com/api/?name='.urlencode($course->instructor->full_name) }}"
                       class="rounded-circle me-3 shadow-sm border border-1 border-light object-fit-cover" width="35" height="35">
                  <div>
                      <span class="d-block small text-muted mb-0">بواسطة</span>
                      <span class="text-dark fw-bold small">{{ $course->instructor->full_name }}</span>
                  </div>
                </div>

                {{-- تاريخ التسجيل --}}
                <div class="d-flex align-items-center text-muted small fw-medium mb-3 bg-light rounded-3 p-2 border border-light">
                  <i class="bi bi-calendar2-check-fill text-primary me-2 ms-1"></i>
                  تاريخ الانضمام: <span class="text-dark ms-1">{{ $enrollment->enroll_date?->format('Y-m-d') ?? '-' }}</span>
                </div>

                <a href="{{ route('student.course.learn', $course->id) }}"
                   class="btn btn-primary w-100 rounded-pill py-2 fw-bold shadow-sm d-flex justify-content-center align-items-center mt-auto">
                   <i class="bi bi-play-circle-fill me-2 fs-5"></i> متابعة التعلم
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>

      {{-- Pagination --}}
      @if ($enrollments->hasPages())
        <div class="mt-5 d-flex justify-content-center">
          {{ $enrollments->links() }}
        </div>
      @endif
    @endif

  </div>
</section>
@endsection

@push('styles')
<style>
/* Core Utilities */
:root {
    --primary-gradient: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
}
.max-w-container { max-width: 1320px; margin: 0 auto; }
.fw-black { font-weight: 900; }

/* Backdrop Blur */
.backdrop-blur { backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }

/* Premium Hero */
.dashboard-premium-hero { background: #0f172a; border-bottom: 1px solid rgba(255,255,255,0.05); }
.hero-gradient-overlay {
    background: linear-gradient(to bottom right, rgba(15,23,42,0.95), rgba(15,23,42,0.7)), url('https://www.transparenttextures.com/patterns/micro-carbon.png');
    opacity: 0.9;
}
.glow-shape {
    position: absolute; border-radius: 50%; filter: blur(90px); opacity: 0.25;
    animation: pulseGlow 15s ease-in-out infinite alternate;
}
.glow-1 { width: 400px; height: 400px; background: #3b82f6; top: -50px; right: -50px; }
.glow-2 { width: 300px; height: 300px; background: #8b5cf6; bottom: -50px; left: -50px; animation-delay: 5s; }

@keyframes pulseGlow {
    0% { transform: scale(1) translate(0, 0); }
    100% { transform: scale(1.2) translate(-30px, 30px); }
}

/* Card Overlays */
.card-glass-overlay {
    background: rgba(15, 23, 42, 0.4);
    backdrop-filter: blur(2px);
    opacity: 0;
    visibility: hidden;
}
.group:hover .card-glass-overlay { opacity: 1; visibility: visible; }
.preview-play-btn { transform: scale(0.8); opacity: 0; transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
.group:hover .preview-play-btn { transform: scale(1); opacity: 1; }
.transition-scale { transition: transform 0.5s ease; }
.group:hover .transition-scale { transform: scale(1.05); }

/* Utilities */
.transition-300 { transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1); }
.hover-shadow:hover { box-shadow: 0 1.5rem 3rem rgba(59, 130, 246, 0.15) !important; border-color: #dbeafe !important; }
.hover-lift { transition: transform 0.2s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.2s cubic-bezier(0.165, 0.84, 0.44, 1); }
.hover-lift:hover { transform: translateY(-4px); }
.hover-bg-white:hover { background-color: #fff !important; }
.hover-text-primary:hover { color: #2563eb !important; }
</style>
@endpush
