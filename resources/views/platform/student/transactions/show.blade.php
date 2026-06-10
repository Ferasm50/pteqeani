@extends('platform.layouts.app')

@section('title', 'تفاصيل المعاملة #' . $transaction->id)

@section('content')

{{-- ================= PREMIUM DASHBOARD HERO ================= --}}
<section class="dashboard-premium-hero position-relative py-5 overflow-hidden mb-5">
    <div class="hero-gradient-overlay position-absolute top-0 start-0 w-100 h-100 z-0"></div>
    <div class="position-absolute z-0 glow-shape glow-1"></div>
    <div class="position-absolute z-0 glow-shape glow-2"></div>

    <div class="container position-relative z-1 py-4" data-aos="fade-down">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-4 d-flex justify-content-center">
                    <ol class="breadcrumb bg-white bg-opacity-10 backdrop-blur rounded-pill d-inline-flex px-4 py-2 shadow-sm border border-white border-opacity-20">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none hover-white"><i class="bi bi-house-door-fill me-1"></i>الرئيسية</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('student.transactions.index') }}" class="text-white-50 text-decoration-none hover-white">معاملاتي</a></li>
                        <li class="breadcrumb-item"><span class="text-white fw-bold">تفاصيل المعاملة</span></li>
                    </ol>
                </nav>
                <h1 class="display-5 fw-black text-white mb-3 text-shadow">تفاصيل المعاملة #{{ $transaction->id }}</h1>
                <p class="lead text-white opacity-85 fw-light">عرض شامل لبيانات الفاتورة ومعلومات الاشتراك</p>
            </div>
        </div>
    </div>
</section>

{{-- ================= MAIN CONTENT ================= --}}
<section class="transaction-details-page pb-5" style="margin-top: -40px; position: relative; z-index: 10;">
  <div class="container max-w-container" data-aos="fade-up">
    <div class="row justify-content-center">
      <div class="col-lg-8">

        <div class="mb-4 d-flex justify-content-between align-items-center">
          <a href="{{ route('student.transactions.index') }}" class="btn btn-light bg-white border border-light rounded-pill px-4 py-2 shadow-sm fw-bold hover-bg-primary hover-text-white transition-300">
            <i class="bi bi-arrow-right me-2"></i>العودة لسجل المعاملات
          </a>
          @if ($transaction->canEdit())
            <a href="{{ route('student.transactions.edit', $transaction->id) }}" class="btn btn-warning rounded-pill px-4 py-2 shadow-sm fw-bold hover-lift text-dark">
              <i class="bi bi-pencil me-2"></i>تعديل المعاملة
            </a>
          @endif
        </div>

        <div class="card border border-light shadow-lg rounded-4 overflow-hidden bg-white mb-4 hover-shadow transition-300">
          
          {{-- Header with Status --}}
          <div class="card-header bg-white py-4 px-4 px-md-5 border-bottom border-light d-flex flex-column flex-sm-row justify-content-between align-items-center gap-3">
            <h5 class="fw-bold mb-0 text-dark d-flex align-items-center">
              <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-3">
                  <i class="bi bi-receipt-cutoff text-primary fs-5"></i>
              </div>
              الفاتورة وتفاصيل الطلب
            </h5>
            <div class="text-center text-sm-end">
                <span class="d-block small text-muted mb-1 fw-medium">حالة الطلب الحالية</span>
                <span class="badge rounded-pill {{ $transaction->statusBadgeClass() }} px-4 py-2 shadow-sm fs-6 fw-bold">
                  {{ $transaction->statusLabel() }}
                </span>
            </div>
          </div>
          
          <div class="card-body p-4 p-md-5">

            {{-- Course Info Block --}}
            <div class="d-flex align-items-center bg-light bg-opacity-50 rounded-4 p-4 mb-5 border border-light shadow-sm">
              @php $version = $transaction->course->currentVersion; @endphp
              <img src="{{ $version->thumbnail ? asset('storage/'.$version->thumbnail) : 'https://placehold.co/120x80/f8f9fa/a3a3a3?text=Course' }}"
                   class="rounded-3 me-4 shadow-sm border border-light object-fit-cover" style="width:100px;height:70px;">
              <div>
                <span class="d-block small text-primary fw-bold mb-1">دورة تدريبية</span>
                <h5 class="fw-black text-dark mb-1">{{ $version->title }}</h5>
                <p class="text-muted small mb-0 fw-medium"><i class="bi bi-person me-1"></i>المدرب: {{ $transaction->course->instructor->full_name }}</p>
              </div>
            </div>

            {{-- Payment Details Grid --}}
            <h6 class="fw-bold text-dark mb-4 border-bottom border-light pb-3"><i class="bi bi-info-circle-fill text-primary me-2"></i>معلومات التحويل المالي</h6>
            <div class="row g-4 mb-5">
              <div class="col-md-6">
                <div class="bg-light rounded-4 p-3 h-100 border border-light">
                    <span class="text-muted small d-block mb-1 fw-bold">رقم المرجع (رقم الحوالة)</span>
                    <span class="fw-black text-dark font-monospace fs-5">{{ $transaction->transfer_number ?: '-' }}</span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="bg-light rounded-4 p-3 h-100 border border-light">
                    <span class="text-muted small d-block mb-1 fw-bold">طريقة الدفع المختارة</span>
                    <span class="fw-black text-dark fs-5">
                      {{ $transaction->payment_method === 'bank_transfer' ? 'تحويل بنكي مباشر' : 'محفظة إلكترونية' }}
                    </span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="bg-light rounded-4 p-3 h-100 border border-light">
                    <span class="text-muted small d-block mb-1 fw-bold">تاريخ الدفع المُسجل</span>
                    <span class="fw-black text-dark font-monospace fs-5">{{ $transaction->payment_date?->format('Y-m-d') ?? '-' }}</span>
                </div>
              </div>
              <div class="col-md-6">
                <div class="bg-primary bg-opacity-10 rounded-4 p-3 h-100 border border-primary border-opacity-25">
                    <span class="text-primary small d-block mb-1 fw-bold">المبلغ المدفوع</span>
                    <span class="fw-black text-primary fs-4">${{ number_format($transaction->amount, 2) }}</span>
                </div>
              </div>
            </div>

            {{-- Notes Section --}}
            @if ($transaction->notes)
            <div class="mb-5">
                <h6 class="fw-bold text-dark mb-3 border-bottom border-light pb-3"><i class="bi bi-chat-left-text-fill text-primary me-2"></i>ملاحظات الحوالة</h6>
                <div class="text-dark bg-warning bg-opacity-10 border border-warning border-opacity-25 rounded-4 p-4 shadow-sm" style="white-space: pre-wrap; font-weight: 500;">{{ $transaction->notes }}</div>
            </div>
            @endif

            {{-- Receipt Image Section --}}
            @if ($transaction->transfer_image)
            <div>
                <h6 class="fw-bold text-dark mb-4 border-bottom border-light pb-3"><i class="bi bi-image text-primary me-2"></i>صورة الإيصال المرفقة</h6>
                <div class="text-center bg-light bg-opacity-50 p-4 rounded-4 border border-light">
                    @php
                      $ext = pathinfo($transaction->transfer_image, PATHINFO_EXTENSION);
                    @endphp
                    @if (in_array(strtolower($ext), ['jpg','jpeg','png']))
                      <div class="d-inline-block position-relative shadow-lg rounded-3 overflow-hidden border border-light transition-300 hover-scale cursor-pointer" onclick="window.open('{{ asset('storage/'.$transaction->transfer_image) }}', '_blank')">
                          <img src="{{ asset('storage/'.$transaction->transfer_image) }}" class="img-fluid" style="max-height: 400px; object-fit: contain;">
                          <div class="position-absolute bottom-0 start-0 w-100 bg-dark bg-opacity-75 text-white p-2 small fw-medium backdrop-blur">
                              <i class="bi bi-zoom-in me-1"></i>اضغط للتكبير
                          </div>
                      </div>
                    @else
                      <div class="py-4">
                          <i class="bi bi-file-earmark-pdf-fill display-4 text-danger mb-3 d-block"></i>
                          <p class="fw-bold text-dark mb-3">مرفق بصيغة PDF</p>
                          <a href="{{ asset('storage/'.$transaction->transfer_image) }}" target="_blank"
                             class="btn btn-danger rounded-pill px-5 shadow-sm hover-lift fw-bold">
                            عرض ملف الإيصال <i class="bi bi-box-arrow-up-right ms-2"></i>
                          </a>
                      </div>
                    @endif
                </div>
            </div>
            @endif
          </div>
          
          <div class="card-footer bg-light bg-opacity-50 border-top border-light p-4 text-center text-muted small fw-medium">
              <i class="bi bi-clock-history me-1 text-primary"></i> تم إنشاء هذا الطلب في: <span class="font-monospace text-dark">{{ $transaction->created_at->format('Y-m-d H:i') }}</span>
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

/* Utilities */
.cursor-pointer { cursor: pointer; }
.transition-300 { transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1); }
.hover-scale:hover { transform: scale(1.02); }
.hover-shadow:hover { box-shadow: 0 1.5rem 3rem rgba(59, 130, 246, 0.15) !important; border-color: #dbeafe !important; }
.hover-lift { transition: transform 0.2s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.2s cubic-bezier(0.165, 0.84, 0.44, 1); }
.hover-lift:hover { transform: translateY(-3px); box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.1) !important; }
.hover-bg-primary:hover { background-color: #3b82f6 !important; color: white !important; border-color: #3b82f6 !important;}
.hover-text-white:hover { color: white !important; }
.hover-white:hover { color: white !important; }
</style>
@endpush
