@extends('platform.layouts.app')

@section('title', 'تم استلام الطلب بنجاح - ' . config('app.name', 'تقني'))

@section('content')

{{-- ================= PREMIUM HERO SECTION ================= --}}
<section class="confirmation-premium-hero position-relative py-5 overflow-hidden mb-5">
    <div class="hero-gradient-overlay position-absolute top-0 start-0 w-100 h-100 z-0"></div>
    <div class="position-absolute z-0 glow-shape glow-1"></div>
    <div class="position-absolute z-0 glow-shape glow-2 text-success" style="background: #10b981;"></div>

    <div class="container position-relative z-1 py-4" data-aos="fade-down">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-4 d-flex justify-content-center">
                    <ol class="breadcrumb bg-white bg-opacity-10 backdrop-blur rounded-pill d-inline-flex px-4 py-2 shadow-sm border border-white border-opacity-20">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none hover-white"><i class="bi bi-house-door-fill me-1"></i>الرئيسية</a></li>
                        <li class="breadcrumb-item"><span class="text-white fw-bold">تأكيد الطلب</span></li>
                    </ol>
                </nav>
                <h1 class="display-5 fw-black text-white mb-3 text-shadow">شكراً لك!</h1>
                <p class="lead text-white opacity-85 fw-light">لقد قمنا باستلام طلبك ونسخة الإيصال المرفقة بنجاح</p>
            </div>
        </div>
    </div>
</section>

{{-- ================= MAIN CONTENT ================= --}}
<section class="confirmation-page pb-5" style="margin-top: -50px; position: relative; z-index: 10;">
  <div class="container max-w-container" data-aos="fade-up">
    <div class="row justify-content-center">
      <div class="col-lg-7 col-md-10">

        <div class="card border border-light shadow-lg rounded-4 overflow-hidden bg-white mb-4 hover-shadow transition-300">
          {{-- شريط علوي --}}
          <div class="bg-success" style="height: 8px;"></div>

          <div class="card-body p-4 p-md-5 text-center">

            {{-- أيقونة النجاح --}}
            <div class="mb-4 position-relative d-inline-block">
                <div class="position-absolute top-50 start-50 translate-middle bg-success bg-opacity-10 rounded-circle" style="width: 120px; height: 120px; animation: pulseSuccess 2s infinite;"></div>
                <i class="bi bi-check-circle-fill text-success position-relative z-1" style="font-size: 5rem; text-shadow: 0 10px 20px rgba(16, 185, 129, 0.3);"></i>
            </div>

            <h2 class="fw-black text-dark mb-2">تم استلام طلبك بنجاح!</h2>
            <p class="text-muted fw-medium mb-4">
              تم إرسال المعاملة المالية وهي الآن قيد المراجعة الفورية من قبل فريق الحسابات.
            </p>

            {{-- شارة الحالة --}}
            <div class="d-inline-flex align-items-center bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-4 py-2 rounded-pill fw-bold mb-5 shadow-sm">
              <span class="spinner-grow spinner-grow-sm me-2" role="status" aria-hidden="true"></span>
              الطلب قيد المراجعة الآن
            </div>

            <div class="position-relative py-3">
                <hr class="border-light opacity-100 m-0 border-dashed">
            </div>

            {{-- تفاصيل المعاملة --}}
            <div class="bg-light bg-opacity-50 rounded-4 p-4 text-start mb-5 mx-auto border border-light shadow-sm transition-300 hover-border-primary" style="max-width:500px;">
              <h6 class="fw-bold text-dark mb-4 border-bottom border-light pb-3"><i class="bi bi-receipt-cutoff me-2 text-primary fs-5"></i>تفاصيل العملية</h6>

              <div class="d-flex justify-content-between pb-3 mb-3 border-bottom border-light">
                <span class="text-muted fw-medium small">رقم المعاملة (المرجع)</span>
                <span class="fw-bold text-dark font-monospace small bg-white px-2 py-1 rounded shadow-sm">#{{ $transaction->id }}</span>
              </div>
              <div class="d-flex justify-content-between pb-3 mb-3 border-bottom border-light">
                <span class="text-muted fw-medium small">الدورة التدريبية</span>
                <span class="fw-bold text-primary small text-end" style="max-width:60%;">{{ $transaction->course->currentVersion->title }}</span>
              </div>
              <div class="d-flex justify-content-between pb-3 mb-3 border-bottom border-light">
                <span class="text-muted fw-medium small">رقم التحويل</span>
                <span class="fw-bold text-dark font-monospace small bg-white px-2 py-1 rounded shadow-sm">{{ $transaction->transfer_number }}</span>
              </div>
              <div class="d-flex justify-content-between pb-3 mb-3 border-bottom border-light">
                <span class="text-muted fw-medium small">طريقة الدفع</span>
                <span class="fw-bold text-dark small">
                  {{ $transaction->payment_method === 'bank_transfer' ? 'تحويل بنكي' : 'محفظة إلكترونية' }}
                </span>
              </div>
              <div class="d-flex justify-content-between pb-3 mb-3 border-bottom border-light">
                <span class="text-muted fw-medium small">تاريخ الدفع</span>
                <span class="fw-bold text-dark small"><i class="bi bi-calendar3 me-1 text-primary"></i>{{ $transaction->payment_date?->format('Y-m-d') }}</span>
              </div>
              <div class="d-flex justify-content-between pt-1">
                <span class="text-dark fw-black">إجمالي المبلغ المحول</span>
                <span class="fw-black text-success fs-5">${{ number_format($transaction->amount, 2) }}</span>
              </div>
            </div>

            {{-- خطوات ما بعد الشراء --}}
            <div class="text-start mb-5 mx-auto bg-primary bg-opacity-10 border border-primary border-opacity-10 p-4 rounded-4" style="max-width:500px;">
              <h6 class="fw-bold text-primary mb-3"><i class="bi bi-info-circle-fill me-2"></i>ما هي الخطوة التالية؟</h6>
              <ul class="list-unstyled text-dark fw-medium small lh-lg mb-0">
                <li class="d-flex align-items-start mb-3">
                  <i class="bi bi-1-circle-fill text-primary me-3 mt-1 fs-5"></i>
                  سيقوم فريقنا المالي بمراجعة وصل التحويل والتأكد من العملية.
                </li>
                <li class="d-flex align-items-start mb-3">
                  <i class="bi bi-2-circle-fill text-primary me-3 mt-1 fs-5"></i>
                  <span>تستغرق المراجعة عادةً أقل من <strong class="text-primary mx-1 bg-white px-2 py-1 rounded shadow-sm">24 ساعة</strong> عمل.</span>
                </li>
                <li class="d-flex align-items-start">
                  <i class="bi bi-3-circle-fill text-primary me-3 mt-1 fs-5"></i>
                  بعد تأكيد الدفعة سيتم تفعيل الكورس فوراً وإرسال إشعار لك.
                </li>
              </ul>
            </div>

            {{-- أزرار --}}
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
              <a href="{{ route('student.transactions.index') }}"
                 class="btn btn-primary btn-lg rounded-pill px-5 py-3 fw-bold shadow-lg hover-lift d-flex align-items-center justify-content-center">
                <span>الذهاب إلى لوحة تحكمي</span> <i class="bi bi-person-workspace ms-2 fs-5"></i>
              </a>
              <a href="{{ route('courses.index') }}"
                 class="btn btn-light border border-gray-200 btn-lg rounded-pill px-5 py-3 fw-bold text-dark hover-bg-white shadow-sm transition-300 d-flex align-items-center justify-content-center">
                <i class="bi bi-search me-2"></i> استكشاف دورات أخرى
              </a>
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
.border-dashed { border: 2px dashed #cbd5e1 !important; }

/* Backdrop Blur */
.backdrop-blur { backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }

/* Premium Hero */
.confirmation-premium-hero { background: #0f172a; border-bottom: 1px solid rgba(255,255,255,0.05); }
.hero-gradient-overlay {
    background: linear-gradient(to bottom right, rgba(15,23,42,0.95), rgba(15,23,42,0.7)), url('https://www.transparenttextures.com/patterns/micro-carbon.png');
    opacity: 0.9;
}
.glow-shape {
    position: absolute; border-radius: 50%; filter: blur(90px); opacity: 0.25;
    animation: pulseGlow 15s ease-in-out infinite alternate;
}
.glow-1 { width: 500px; height: 500px; background: #3b82f6; top: -100px; right: -100px; }
.glow-2 { width: 400px; height: 400px; background: #10b981; bottom: -100px; left: -100px; animation-delay: 5s; }

@keyframes pulseGlow {
    0% { transform: scale(1) translate(0, 0); }
    100% { transform: scale(1.2) translate(-30px, 30px); }
}
@keyframes pulseSuccess {
    0% { transform: translate(-50%, -50%) scale(0.9); opacity: 0.7; }
    50% { transform: translate(-50%, -50%) scale(1.1); opacity: 0.3; }
    100% { transform: translate(-50%, -50%) scale(0.9); opacity: 0.7; }
}

/* Utilities */
.transition-300 { transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1); }
.hover-border-primary:hover { border-color: #93c5fd !important; }
.hover-shadow:hover { box-shadow: 0 1.5rem 3rem rgba(16, 185, 129, 0.15) !important; transform: translateY(-5px); border-color: #d1fae5 !important; }
.hover-lift { transition: transform 0.2s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.2s cubic-bezier(0.165, 0.84, 0.44, 1); }
.hover-lift:hover { transform: translateY(-4px); box-shadow: 0 1rem 2rem rgba(37, 99, 235, 0.3) !important; }
.hover-bg-white:hover { background-color: #fff !important; }
.hover-white:hover { color: #fff !important; }
</style>
@endpush
