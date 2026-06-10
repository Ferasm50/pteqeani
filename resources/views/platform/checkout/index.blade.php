@extends('platform.layouts.app')

@section('title', 'مراجعة المشتريات - ' . $course->currentVersion->title)

@section('content')

{{-- ================= PREMIUM HERO SECTION ================= --}}
<section class="checkout-premium-hero position-relative py-5 overflow-hidden mb-5">
    {{-- Animated Gradient Overlay --}}
    <div class="hero-gradient-overlay position-absolute top-0 start-0 w-100 h-100 z-0"></div>
    
    {{-- Glow Elements --}}
    <div class="position-absolute z-0 glow-shape glow-1"></div>
    <div class="position-absolute z-0 glow-shape glow-2"></div>

    <div class="container position-relative z-1 py-4" data-aos="fade-down">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-4 d-flex justify-content-center">
                    <ol class="breadcrumb bg-white bg-opacity-10 backdrop-blur rounded-pill d-inline-flex px-4 py-2 shadow-sm border border-white border-opacity-20">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none hover-white"><i class="bi bi-house-door-fill me-1"></i>الرئيسية</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('courses.index') }}" class="text-white-50 text-decoration-none hover-white">الكورسات</a></li>
                        <li class="breadcrumb-item"><span class="text-white fw-bold">مراجعة بيانات الشراء</span></li>
                    </ol>
                </nav>
                <h1 class="display-5 fw-black text-white mb-3 text-shadow">مراجعة المشتريات</h1>
                <p class="lead text-white opacity-85 fw-light">خطوة واحدة تفصلك عن الانضمام للكورس والبدء في رحلة التعلم</p>
            </div>
        </div>
    </div>
</section>

{{-- ================= MAIN CONTENT ================= --}}
<section class="checkout-page pb-5" style="margin-top: -40px; position: relative; z-index: 10;">
  <div class="container max-w-container" data-aos="fade-up">

    <div class="row g-5 justify-content-center">
      
      {{-- Course Information Card --}}
      <div class="col-lg-7">
        <div class="card border border-light shadow-lg rounded-4 bg-white overflow-hidden mb-4 hover-shadow transition-300">
          <div class="card-header bg-white border-bottom border-light py-4 px-4 d-flex align-items-center">
            <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-3">
              <i class="bi bi-box-seam text-primary fs-5"></i>
            </div>
            <h5 class="fw-bold mb-0 text-dark">تفاصيل الكورس المطلوب</h5>
          </div>
          <div class="card-body p-4 p-md-5">
            <div class="row g-4 align-items-center">
              <div class="col-md-4 text-center text-md-start">
                  @php $version = $course->currentVersion; @endphp
                  <div class="position-relative overflow-hidden rounded-4 shadow-sm border border-light">
                      <img src="{{ $version->thumbnail ? asset('storage/'.$version->thumbnail) : 'https://placehold.co/600x400/f8f9fa/a3a3a3?text=Course' }}" class="w-100 object-fit-cover hover-scale transition-300" style="height: 160px;" alt="{{ $version->title }}">
                  </div>
              </div>
              <div class="col-md-8 ps-md-4">
                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 mb-3 fw-bold border border-primary border-opacity-25">{{ $course->category->name ?? 'عام' }}</span>
                <h4 class="fw-bold text-dark mb-3 lh-base">{{ $version->title }}</h4>
                <div class="d-flex align-items-center mb-4">
                  <img src="{{ $course->instructor->profile_picture ? asset('storage/'.$course->instructor->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($course->instructor->full_name) }}" class="rounded-circle me-3 border border-2 border-white shadow-sm object-fit-cover" width="40" height="40" alt="{{ $course->instructor->full_name }}">
                  <div>
                      <span class="d-block text-muted small fw-medium mb-1">تقديم المدرب</span>
                      <span class="text-dark fw-bold">{{ $course->instructor->full_name }}</span>
                  </div>
                </div>
                
                @php
                  $lessonsCount = $version->sections->sum(fn($s) => $s->lessons->count());
                  $duration = $version->sections->sum(fn($s) => $s->lessons->sum('duration'));
                  $hours = floor($duration / 60);
                  $mins = $duration % 60;
                @endphp
                
                <div class="d-flex flex-wrap gap-3 bg-light bg-opacity-50 border border-light rounded-4 p-3 shadow-sm">
                    <div class="d-flex align-items-center"><i class="bi bi-journal-text text-primary bg-white shadow-sm p-2 rounded-circle me-2 fs-6"></i> <span class="text-dark fw-medium small">{{ $lessonsCount }} درس مسجل</span></div>
                    <div class="d-flex align-items-center"><i class="bi bi-clock text-primary bg-white shadow-sm p-2 rounded-circle me-2 fs-6"></i> <span class="text-dark fw-medium small">{{ $hours ? $hours.'س ' : '' }}{{ $mins }}د محتوى</span></div>
                    <div class="d-flex align-items-center"><i class="bi bi-infinity text-primary bg-white shadow-sm p-2 rounded-circle me-2 fs-6"></i> <span class="text-dark fw-medium small">وصول مدى الحياة</span></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        {{-- Payment Method Selection Indicator --}}
        <div class="alert alert-info bg-info bg-opacity-10 border border-info border-opacity-25 rounded-4 d-flex align-items-start p-4 shadow-sm mb-4 mb-lg-0">
           <i class="bi bi-shield-check display-6 text-info me-3 mt-1"></i>
           <div>
               <h6 class="fw-bold mb-2 text-dark fs-5">نظام الدفع الموثوق</h6>
               <p class="small mb-0 text-muted lh-lg">نظام الدفع في المنصة يعتمد على التحويل المالي أو المحافظ الإلكترونية المعتمدة. في الخطوة التالية، ستحصل على أرقام الحسابات لرفع وصل الدفع وسيتم تفعيل الكورس مباشرة من قبل الإدارة بعد المراجعة السريعة.</p>
           </div>
        </div>
      </div>

      {{-- Order Summary Card --}}
      <div class="col-lg-4">
        <div class="card border border-light shadow-lg rounded-4 bg-white sticky-top hover-shadow transition-300" style="top: 100px;">
          <div class="card-header bg-white border-bottom border-light py-4 px-4 d-flex align-items-center">
            <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-3">
              <i class="bi bi-receipt-cutoff text-primary fs-5"></i>
            </div>
            <h5 class="fw-bold mb-0 text-dark">ملخص الطلب</h5>
          </div>
          <div class="card-body p-4 p-md-5">
            
            <div class="d-flex justify-content-between align-items-center mb-4">
              <span class="text-muted fw-bold">سعر الكورس الأصلي</span>
              <span class="text-dark fw-bold fs-5">${{ number_format($version->price, 2) }}</span>
            </div>
            
            <div class="d-flex justify-content-between align-items-center mb-4 text-success bg-success bg-opacity-10 p-3 rounded-3 border border-success border-opacity-25">
              <span class="fw-bold"><i class="bi bi-tags me-2"></i>الخصومات الحالية</span>
              <span class="fw-bold fs-5">$0.00</span>
            </div>
            
            <div class="position-relative py-3">
                <hr class="border-light opacity-100 m-0 border-dashed">
            </div>

            <div class="d-flex justify-content-between align-items-center mb-5 bg-light p-4 rounded-4 border border-light">
              <span class="text-dark fw-black fs-5">الإجمالي المطلوب</span>
              <span class="text-primary fw-black display-6">${{ number_format($version->price, 2) }}</span>
            </div>

            <form action="{{ route('checkout.store', $course->id) }}" method="POST">
                @csrf
                <input type="hidden" name="payment_method" value="bank_transfer">
                
                <button type="submit" class="btn btn-primary d-flex align-items-center justify-content-center gap-2 btn-lg rounded-pill w-100 fw-bold mb-3 shadow-lg hover-lift py-3">
                    تأكيد والانتقال للدفع <i class="bi bi-arrow-left-circle-fill fs-5"></i>
                </button>
            </form>

            <a href="{{ route('courses.index') }}" class="btn btn-light border border-gray-200 btn-lg rounded-pill w-100 fw-bold text-dark hover-bg-white shadow-sm transition-300 py-3 mt-2">
                <i class="bi bi-arrow-right me-2"></i>العودة للكورسات
            </a>

            <div class="text-center mt-4 pt-3 border-top border-light">
                <p class="small text-muted fw-medium mb-2"><i class="bi bi-lock-fill text-success me-1"></i> معاملتك آمنة ومشفرة بالكامل</p>
            </div>
          </div>
        </div>
      </div>

    </div>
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
.border-dashed { border-style: dashed !important; border-width: 2px !important; }

/* Backdrop Blur */
.backdrop-blur { backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }

/* Premium Hero */
.checkout-premium-hero { background: #0f172a; border-bottom: 1px solid rgba(255,255,255,0.05); }
.hero-gradient-overlay {
    background: linear-gradient(to bottom right, rgba(15,23,42,0.95), rgba(15,23,42,0.7)), url('https://www.transparenttextures.com/patterns/micro-carbon.png');
    opacity: 0.9;
}
.glow-shape {
    position: absolute; border-radius: 50%; filter: blur(90px); opacity: 0.25;
    animation: pulseGlow 15s ease-in-out infinite alternate;
}
.glow-1 { width: 500px; height: 500px; background: #3b82f6; top: -100px; right: -100px; }
.glow-2 { width: 400px; height: 400px; background: #8b5cf6; bottom: -100px; left: -100px; animation-delay: 5s; }

@keyframes pulseGlow {
    0% { transform: scale(1) translate(0, 0); }
    100% { transform: scale(1.2) translate(-30px, 30px); }
}

/* Utilities */
.transition-300 { transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1); }
.hover-scale:hover { transform: scale(1.05); }
.hover-shadow:hover { box-shadow: 0 1.5rem 3rem rgba(59, 130, 246, 0.15) !important; transform: translateY(-5px); border-color: #e0e7ff !important; }
.hover-lift { transition: transform 0.2s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.2s cubic-bezier(0.165, 0.84, 0.44, 1); }
.hover-lift:hover { transform: translateY(-4px); box-shadow: 0 1rem 2rem rgba(37, 99, 235, 0.3) !important; }
.hover-bg-white:hover { background-color: #fff !important; }
.hover-white:hover { color: #fff !important; }
</style>
@endpush
