@extends('platform.layouts.app')

@section('title', 'الصفحة الرئيسية - منصة الدورات التعليمية')

@section('content')

{{-- ================= HERO ================= --}}
<section id="courses-hero" class="courses-hero section light-background">
  <div class="hero-content">
    <div class="container">
      <div class="row align-items-center">

        <div class="col-lg-6" data-aos="fade-up">
          <h1>طور مهاراتك وارتقِ بمستقبلك المهني مع منصتنا التعليمية</h1>

          <p>
            اكتشف مجموعة متنوعة من الكورسات عالية الجودة المصممة من قبل خبراء الصناعة.
            تعلم بالسرعة المناسبة لك وطور مسيرتك المهنية من أي مكان.
          </p>

          {{-- Stats --}}
          <div class="hero-stats">
            <div class="stat-item">
              <span class="number purecounter" data-purecounter-end="50000"></span>
              <span class="label">طالب مسجل</span>
            </div>
            <div class="stat-item">
              <span class="number purecounter" data-purecounter-end="1200"></span>
              <span class="label">كورس متاح</span>
            </div>
            <div class="stat-item">
              <span class="number purecounter" data-purecounter-end="98"></span>
              <span class="label">نسبة النجاح %</span>
            </div>
          </div>

          {{-- Buttons --}}
          <div class="hero-buttons">
            <a href="{{ route('courses.index') ?? '#' }}" class="btn btn-primary">
              تصفح الكورسات
            </a>

            @guest
              <a href="{{ route('login') }}" class="btn btn-outline">
                ابدأ التعلم
              </a>
            @else
              <a href="{{ route('home') }}" class="btn btn-outline">
                الذهاب إلى حسابي
              </a>
            @endguest
          </div>

        </div>

        <div class="col-lg-6" data-aos="fade-up">
          <img src="{{ asset('assets/img/education/courses-13.webp') }}"
               class="img-fluid"
               alt="منصة تعليمية">
        </div>

      </div>
    </div>
  </div>
</section>

{{-- ================= FEATURED COURSES ================= --}}
<section class="featured-courses section">
  <div class="container section-title">
    <h2>الكورسات المميزة</h2>
    <p>أفضل الكورسات التي يوصي بها خبراؤنا</p>
  </div>

  <div class="container">
    <div class="row gy-4">

      {{-- مثال كرت كورس (لاحقًا Loop من DB) --}}
      <div class="col-lg-4 col-md-6">
        <div class="course-card">
          <img src="{{ asset('assets/img/education/students-9.webp') }}" class="img-fluid">
          <h3>أساسيات التسويق الرقمي</h3>
          <p>ابدأ رحلتك في التسويق الرقمي من الصفر.</p>
          <a href="#" class="btn-course">اشترك الآن</a>
        </div>
      </div>

    </div>

    <div class="text-center mt-5">
      <a href="{{ route('courses.index') ?? '#' }}" class="btn-more">
        عرض جميع الكورسات
      </a>
    </div>
  </div>
</section>

{{-- ================= INSTRUCTORS ================= --}}
<section class="featured-instructors section">
  <div class="container section-title">
    <h2>المدربون المميزون</h2>
    <p>تعلم على يد خبراء المجال</p>
  </div>

  <div class="container">
    <div class="row gy-4">

      <div class="col-lg-3 col-md-6">
        <div class="instructor-card">
          <img src="{{ asset('assets/img/education/teacher-2.webp') }}" class="img-fluid">
          <h5>سارة جونسون</h5>
          <p>خبيرة تسويق رقمي</p>
        </div>
      </div>

    </div>
  </div>
</section>

{{-- ================= CTA ================= --}}
<section class="cta section light-background">
  <div class="container text-center">
    <h2>ابدأ رحلة التعلم الآن</h2>
    <p>سجل الآن وكن جزءًا من مجتمع المتعلمين</p>

    <div class="cta-actions">
      <a href="{{ route('register') }}" class="btn btn-primary">إنشاء حساب</a>
      <a href="{{ route('courses.index') ?? '#' }}" class="btn btn-outline">تصفح الكورسات</a>
    </div>
  </div>
</section>

@endsection
