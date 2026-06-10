@extends('platform.layouts.app')

@section('title', 'تعديل المعاملة #' . $transaction->id)

@section('content')

{{-- ================= PREMIUM DASHBOARD HERO ================= --}}
<section class="dashboard-premium-hero position-relative py-5 overflow-hidden mb-5">
    <div class="hero-gradient-overlay position-absolute top-0 start-0 w-100 h-100 z-0"></div>
    <div class="position-absolute z-0 glow-shape glow-1"></div>
    <div class="position-absolute z-0 glow-shape glow-2 text-warning" style="background: #f59e0b;"></div>

    <div class="container position-relative z-1 py-4" data-aos="fade-down">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-4 d-flex justify-content-center">
                    <ol class="breadcrumb bg-white bg-opacity-10 backdrop-blur rounded-pill d-inline-flex px-4 py-2 shadow-sm border border-white border-opacity-20">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none hover-white"><i class="bi bi-house-door-fill me-1"></i>الرئيسية</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('student.transactions.index') }}" class="text-white-50 text-decoration-none hover-white">معاملاتي</a></li>
                        <li class="breadcrumb-item"><span class="text-white fw-bold">تعديل المعاملة</span></li>
                    </ol>
                </nav>
                <h1 class="display-5 fw-black text-white mb-3 text-shadow"><i class="bi bi-pencil-square me-2 text-warning"></i>تحديث بيانات الإيصال</h1>
                <p class="lead text-white opacity-85 fw-light">يمكنك تعديل بيانات التحويل والمرفقات طالما أن الطلب قيد المراجعة</p>
            </div>
        </div>
    </div>
</section>

{{-- ================= MAIN CONTENT ================= --}}
<section class="transaction-edit-page pb-5" style="margin-top: -40px; position: relative; z-index: 10;">
  <div class="container max-w-container" data-aos="fade-up">
    <div class="row justify-content-center">
      <div class="col-lg-8">

        <div class="mb-4">
          <a href="{{ route('student.transactions.index') }}" class="btn btn-light bg-white border border-light rounded-pill px-4 py-2 shadow-sm fw-bold hover-bg-primary hover-text-white transition-300">
            <i class="bi bi-arrow-right me-2"></i>العودة لسجل المعاملات
          </a>
        </div>

        <div class="card border border-light shadow-lg rounded-4 overflow-hidden bg-white mb-4 hover-shadow transition-300">
          <div class="card-header bg-white py-4 px-4 px-md-5 border-bottom border-light d-flex align-items-center">
            <div class="bg-warning bg-opacity-10 p-2 rounded-circle me-3">
              <i class="bi bi-pencil-square text-warning fs-5"></i>
            </div>
            <h5 class="fw-bold mb-0 text-dark">تعديل المعاملة #{{ $transaction->id }}</h5>
          </div>
          <div class="card-body p-4 p-md-5">

            @if ($errors->any())
              <div class="alert alert-danger bg-danger bg-opacity-10 border border-danger border-opacity-25 rounded-4 p-4 mb-5 shadow-sm">
                <h6 class="fw-bold text-danger mb-2"><i class="bi bi-exclamation-triangle-fill me-2"></i>يرجى تصحيح الأخطاء التالية:</h6>
                <ul class="mb-0 small fw-medium">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            {{-- Course Info Badge --}}
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center bg-light bg-opacity-50 border border-light rounded-4 p-4 mb-5 shadow-sm">
              <div class="d-flex align-items-center mb-3 mb-sm-0">
                @php $version = $transaction->course->currentVersion; @endphp
                <img src="{{ $version->thumbnail ? asset('storage/'.$version->thumbnail) : 'https://placehold.co/80x60/f8f9fa/a3a3a3?text=Course' }}"
                     class="rounded-3 me-3 shadow-sm object-fit-cover border border-light" style="width:80px;height:60px;">
                <div>
                  <span class="d-block small text-muted mb-1 fw-bold">الدورة التدريبية المطلوبة</span>
                  <p class="fw-bold text-dark mb-0 fs-6">{{ $version->title }}</p>
                </div>
              </div>
              <div class="text-start text-sm-end bg-white px-3 py-2 rounded-3 shadow-sm border border-light">
                <span class="d-block small text-muted mb-1 fw-bold">قيمة الطلب الأصلية</span>
                <p class="fw-black text-primary mb-0 fs-5">${{ number_format($transaction->amount, 2) }}</p>
              </div>
            </div>

            <form action="{{ route('student.transactions.update', $transaction->id) }}" method="POST" enctype="multipart/form-data" id="editPaymentForm">
              @csrf
              @method('PUT')

              <div class="row g-4">

                {{-- Payment Method Interactive Cards --}}
                <div class="col-12 mb-2">
                  <label class="form-label fw-bold fs-5 text-dark mb-4 border-bottom border-light pb-2 d-block">اختر طريقة التحويل الجديدة <span class="text-danger">*</span></label>
                  
                  <div class="row g-3">
                      <div class="col-md-6">
                          <label class="w-100 h-100">
                              <input type="radio" name="payment_method" value="bank_transfer" class="d-none payment-radio" {{ old('payment_method', $transaction->payment_method) === 'bank_transfer' ? 'checked' : '' }} required>
                              <div class="payment-card border border-light rounded-4 p-4 text-center cursor-pointer transition-300 bg-light bg-opacity-50 h-100 d-flex flex-column align-items-center justify-content-center">
                                  <div class="icon-box bg-white shadow-sm rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:60px; height:60px;">
                                      <i class="bi bi-bank text-primary fs-3"></i>
                                  </div>
                                  <h6 class="fw-bold text-dark mb-1">تحويل بنكي</h6>
                                  <span class="small text-muted fw-medium">تحديث للإيداع البنكي المباشر</span>
                              </div>
                          </label>
                      </div>

                      <div class="col-md-6">
                          <label class="w-100 h-100">
                              <input type="radio" name="payment_method" value="wallet" class="d-none payment-radio" {{ old('payment_method', $transaction->payment_method) === 'wallet' ? 'checked' : '' }} required>
                              <div class="payment-card border border-light rounded-4 p-4 text-center cursor-pointer transition-300 bg-light bg-opacity-50 h-100 d-flex flex-column align-items-center justify-content-center">
                                  <div class="icon-box bg-white shadow-sm rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:60px; height:60px;">
                                      <i class="bi bi-wallet2 text-success fs-3"></i>
                                  </div>
                                  <h6 class="fw-bold text-dark mb-1">محفظة إلكترونية</h6>
                                  <span class="small text-muted fw-medium">تحديث للدفع عبر المحافظ (PayPal, STC Pay)</span>
                              </div>
                          </label>
                      </div>
                  </div>
                </div>

                <div class="col-12">
                   <hr class="border-light opacity-100 border-dashed my-2">
                </div>

                {{-- Transfer Number --}}
                <div class="col-md-6">
                  <label for="transfer_number" class="form-label fw-bold text-dark">رقم التحويل / المرجع المحدث <span class="text-danger">*</span></label>
                  <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden border border-light">
                      <span class="input-group-text bg-light border-0"><i class="bi bi-hash text-primary"></i></span>
                      <input type="text" name="transfer_number" id="transfer_number"
                             value="{{ old('transfer_number', $transaction->transfer_number) }}"
                             class="form-control border-0 @error('transfer_number') is-invalid @enderror"
                             required>
                  </div>
                  @error('transfer_number')
                    <div class="text-danger small mt-1 fw-bold">{{ $message }}</div>
                  @enderror
                </div>

                {{-- Payment Date --}}
                <div class="col-md-6">
                  <label for="payment_date" class="form-label fw-bold text-dark">تاريخ التحويل الصحيح <span class="text-danger">*</span></label>
                  <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden border border-light">
                      <span class="input-group-text bg-light border-0"><i class="bi bi-calendar3 text-primary"></i></span>
                      <input type="date" name="payment_date" id="payment_date"
                             value="{{ old('payment_date', $transaction->payment_date?->format('Y-m-d')) }}"
                             class="form-control border-0 @error('payment_date') is-invalid @enderror" required>
                  </div>
                  @error('payment_date')
                    <div class="text-danger small mt-1 fw-bold">{{ $message }}</div>
                  @enderror
                </div>

                {{-- New Receipt Image --}}
                <div class="col-12 mt-4">
                  <label class="form-label fw-bold text-dark mb-2 border-bottom border-light pb-2 d-block">إرفاق إيصال مختلف (اختياري)</label>
                  <div class="upload-area border-dashed rounded-4 p-4 text-center bg-light bg-opacity-50 position-relative transition-300"
                       onclick="document.getElementById('transfer_image').click()" style="cursor:pointer;">
                    <i class="bi bi-cloud-arrow-up-fill display-5 text-primary opacity-50 d-block mb-3"></i>
                    <h6 class="fw-bold text-dark mb-2">اضغط هنا لاستبدال صورة الإيصال القديمة</h6>
                    <p class="small text-muted mb-0 fw-medium">اترك هذا الحقل فارغاً إذا كنت لا ترغب بتغيير الإيصال الحالي</p>
                    <input type="file" name="transfer_image" id="transfer_image"
                           class="d-none @error('transfer_image') is-invalid @enderror"
                           accept="image/jpeg,image/png,image/jpg,application/pdf"
                           onchange="previewFile(this)">
                  </div>
                  
                  <div id="file-preview" class="mt-3 text-center {{ old('transfer_image') ? '' : 'd-none' }}">
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-4 py-2 fs-6 shadow-sm">
                      <i class="bi bi-check-circle-fill me-2"></i>
                      <span id="file-name" class="fw-bold">تم اختيار ملف جديد</span>
                    </span>
                  </div>

                  @if ($transaction->transfer_image)
                    <div class="mt-3 d-flex align-items-center justify-content-center bg-info bg-opacity-10 border border-info border-opacity-25 p-3 rounded-4 shadow-sm" id="current-attachment-notice">
                        <i class="bi bi-paperclip fs-5 text-info me-3"></i>
                        <div>
                            <span class="d-block fw-bold text-dark">يوجد إيصال مرفق حالياً في الطلب.</span>
                            <span class="small text-muted">لن يتم حذفه إلا إذا قمت برفع ملف جديد.</span>
                        </div>
                    </div>
                  @endif

                  @error('transfer_image')
                    <div class="text-danger small mt-2 fw-bold text-center">{{ $message }}</div>
                  @enderror
                </div>

                {{-- Notes --}}
                <div class="col-12 mt-4">
                  <label for="notes" class="form-label fw-bold text-dark">ملاحظات توضيحية للإدارة حول التعديل (اختياري)</label>
                  <textarea name="notes" id="notes" rows="4"
                            class="form-control rounded-4 shadow-sm border border-light p-3"
                            placeholder="أي معلومات إضافية عن التعديل الذي قمت به...">{{ old('notes', $transaction->notes) }}</textarea>
                </div>

              </div>

              <div class="alert alert-warning bg-warning bg-opacity-10 border border-warning border-opacity-25 rounded-4 mt-5 p-4 d-flex align-items-start shadow-sm">
                <i class="bi bi-exclamation-circle-fill text-warning me-3 fs-3 mt-1"></i>
                <div>
                    <h6 class="fw-bold text-dark mb-1">ملاحظة هامة</h6>
                    <span class="small text-muted fw-medium lh-lg">بعد حفظ التعديلات، سيعود الطلب مباشرة إلى المراجعة للحصول على الموافقة من قبل فريق الحسابات. يرجى التأكد من دقة البيانات المدخلة.</span>
                </div>
              </div>

              <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 mt-4 pt-3 border-top border-light">
                <button type="submit" class="btn btn-warning btn-lg rounded-pill px-5 fw-bold shadow-lg hover-lift d-flex justify-content-center align-items-center">
                  <span>حفظ التعديلات وإرسال للمراجعة</span>
                  <i class="bi bi-cloud-check-fill ms-2 fs-5 text-dark"></i>
                </button>
                <a href="{{ route('student.transactions.index') }}"
                   class="btn btn-light border border-gray-200 btn-lg rounded-pill px-5 fw-bold text-dark hover-bg-danger hover-text-white transition-300 d-flex justify-content-center align-items-center">
                   إلغاء التعديل
                </a>
              </div>

            </form>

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
.glow-2 { width: 300px; height: 300px; background: #f59e0b; bottom: -50px; left: -50px; animation-delay: 5s; }

@keyframes pulseGlow {
    0% { transform: scale(1) translate(0, 0); }
    100% { transform: scale(1.2) translate(-30px, 30px); }
}

/* Payment Cards */
.cursor-pointer { cursor: pointer; }
.payment-radio:checked + .payment-card {
    border-color: #3b82f6 !important;
    background-color: rgba(59, 130, 246, 0.05) !important;
    box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.2) !important;
    transform: translateY(-3px);
}
.payment-radio:checked + .payment-card .icon-box {
    background-color: #3b82f6 !important;
}
.payment-radio:checked + .payment-card .icon-box i {
    color: #fff !important;
}
.payment-card:hover { border-color: #93c5fd !important; background-color: #fff; transform: translateY(-2px); }

/* Upload Area */
.upload-area:hover { background-color: rgba(59, 130, 246, 0.05) !important; border-color: #93c5fd !important; }

/* Utilities */
.transition-300 { transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1); }
.hover-shadow:hover { box-shadow: 0 1.5rem 3rem rgba(59, 130, 246, 0.15) !important; border-color: #dbeafe !important; }
.hover-lift { transition: transform 0.2s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.2s cubic-bezier(0.165, 0.84, 0.44, 1); }
.hover-lift:hover { transform: translateY(-3px); }
.hover-bg-primary:hover { background-color: #3b82f6 !important; color: white !important; border-color: #3b82f6 !important;}
.hover-bg-danger:hover { background-color: #ef4444 !important; color: white !important; border-color: #ef4444 !important;}
.hover-text-white:hover { color: white !important; }
.hover-white:hover { color: white !important; }
</style>
@endpush

@push('scripts')
<script>
// File Preview Logic
function previewFile(input) {
    const preview = document.getElementById('file-preview');
    const fileName = document.getElementById('file-name');
    const oldNotice = document.getElementById('current-attachment-notice');
    
    if (input.files && input.files[0]) {
        fileName.textContent = input.files[0].name;
        preview.classList.remove('d-none');
        if(oldNotice) {
            oldNotice.classList.add('d-none'); // Hide the old notice if new file chosen
        }
    } else {
        preview.classList.add('d-none');
        if(oldNotice) {
            oldNotice.classList.remove('d-none');
        }
    }
}
</script>
@endpush
