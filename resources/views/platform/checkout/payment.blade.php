@extends('platform.layouts.app')

@section('title', 'إتمام الدفع - ' . config('app.name', 'تقني'))

@section('content')

{{-- ================= PREMIUM HERO SECTION ================= --}}
<section class="payment-premium-hero position-relative py-5 overflow-hidden mb-5">
    <div class="hero-gradient-overlay position-absolute top-0 start-0 w-100 h-100 z-0"></div>
    <div class="position-absolute z-0 glow-shape glow-1"></div>
    <div class="position-absolute z-0 glow-shape glow-2"></div>

    <div class="container position-relative z-1 py-4" data-aos="fade-down">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8">
                <nav aria-label="breadcrumb" class="mb-4 d-flex justify-content-center">
                    <ol class="breadcrumb bg-white bg-opacity-10 backdrop-blur rounded-pill d-inline-flex px-4 py-2 shadow-sm border border-white border-opacity-20">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none hover-white"><i class="bi bi-house-door-fill me-1"></i>الرئيسية</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('courses.index') }}" class="text-white-50 text-decoration-none hover-white">الكورسات</a></li>
                        <li class="breadcrumb-item"><span class="text-white fw-bold">إتمام الدفع ورفع الإيصال</span></li>
                    </ol>
                </nav>
                <h1 class="display-5 fw-black text-white mb-3 text-shadow"><i class="bi bi-shield-lock me-2 text-info"></i>إتمام الدفع بأمان</h1>
                <p class="lead text-white opacity-85 fw-light">اختر طريقة الدفع المناسبة، حوّل المبلغ، وارفع الإيصال لتأكيد اشتراكك</p>
            </div>
        </div>
    </div>
</section>

{{-- ================= MAIN CONTENT ================= --}}
<section class="payment-page pb-5" style="margin-top: -40px; position: relative; z-index: 10;">
  <div class="container max-w-container" data-aos="fade-up">

    <div class="row g-5 justify-content-center">

      {{-- معلومات الكورس --}}
      <div class="col-lg-4">
        <div class="card border border-light shadow-lg rounded-4 bg-white mb-4 sticky-top hover-shadow transition-300" style="top: 100px;">
          <div class="card-header bg-white border-bottom border-light py-4 px-4 d-flex align-items-center">
            <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-3">
              <i class="bi bi-box-seam text-primary fs-5"></i>
            </div>
            <h5 class="fw-bold mb-0 text-dark">معلومات الكورس</h5>
          </div>
          <div class="card-body p-4 p-md-5">
            @php $version = $transaction->course->currentVersion; @endphp

            <div class="position-relative overflow-hidden rounded-4 shadow-sm border border-light mb-4">
                <img src="{{ $version->thumbnail ? asset('storage/'.$version->thumbnail) : 'https://placehold.co/600x340/f8f9fa/a3a3a3?text=Course' }}"
                     class="w-100 object-fit-cover hover-scale transition-300" style="height:180px;" alt="{{ $version->title }}">
            </div>

            <h5 class="fw-bold text-dark mb-3 lh-base">{{ $version->title }}</h5>

            <div class="d-flex align-items-center mb-4 pb-4 border-bottom border-light">
              <img src="{{ $transaction->course->instructor->profile_picture
                    ? asset('storage/'.$transaction->course->instructor->profile_picture)
                    : 'https://ui-avatars.com/api/?name='.urlencode($transaction->course->instructor->full_name) }}"
                   class="rounded-circle me-3 border border-1 border-light shadow-sm" width="35" height="35" style="object-fit:cover;">
              <div>
                  <span class="d-block small text-muted mb-0">بواسطة المدرب</span>
                  <span class="text-dark fw-bold">{{ $transaction->course->instructor->full_name }}</span>
              </div>
            </div>

            <div class="bg-primary bg-opacity-10 rounded-4 p-4 border border-primary border-opacity-10 text-center">
              <span class="d-block text-muted fw-bold mb-2">المبلغ المطلوب للتحويل</span>
              <span class="fw-black text-primary display-6">${{ number_format($transaction->amount, 2) }}</span>
            </div>
            
            <div class="text-center mt-4">
                <p class="small text-muted fw-medium mb-0"><i class="bi bi-info-circle text-info me-1"></i> يتم تفعيل الدورة خلال 24 ساعة كحد أقصى من المراجعة.</p>
            </div>
          </div>
        </div>
      </div>

      {{-- نموذج بيانات الدفع --}}
      <div class="col-lg-8">
        <div class="card border border-light shadow-lg rounded-4 bg-white mb-4 overflow-hidden">
          <div class="card-header bg-white border-bottom border-light py-4 px-4 d-flex align-items-center">
            <div class="bg-primary bg-opacity-10 p-2 rounded-circle me-3">
              <i class="bi bi-credit-card-2-front text-primary fs-5"></i>
            </div>
            <h5 class="fw-bold mb-0 text-dark">بيانات التحويل المالي</h5>
          </div>
          
          <div class="card-body p-4 p-md-5">

            @if ($errors->any())
              <div class="alert alert-danger bg-danger bg-opacity-10 border border-danger border-opacity-25 rounded-4 p-4 mb-4 shadow-sm">
                <h6 class="fw-bold text-danger mb-2"><i class="bi bi-exclamation-triangle-fill me-2"></i>يرجى تصحيح الأخطاء التالية:</h6>
                <ul class="mb-0 small fw-medium">
                  @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                  @endforeach
                </ul>
              </div>
            @endif

            <form action="{{ route('checkout.payment.submit', $transaction->id) }}" method="POST" enctype="multipart/form-data" id="paymentForm">
              @csrf

              {{-- طرق الدفع التفاعلية --}}
              <div class="mb-5">
                  <label class="form-label fw-bold fs-5 text-dark mb-4">1. اختر الحساب المراد التحويل إليه <span class="text-danger">*</span></label>
                  
                  <div class="row g-3">
                      {{-- Option 1: الكريمي --}}
                      <div class="col-md-6 col-lg-3">
                          <label class="w-100">
                              <input type="radio" name="payment_method" value="bank_transfer" class="d-none payment-radio" data-name="الكريمي" data-account="1234567" required>
                              <div class="payment-card border border-light rounded-4 p-3 text-center cursor-pointer transition-300 bg-light bg-opacity-50 h-100">
                                  <div class="icon-box bg-white shadow-sm rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:50px; height:50px;">
                                      <i class="bi bi-bank text-primary fs-4"></i>
                                  </div>
                                  <h6 class="fw-bold text-dark mb-1">الكريمي</h6>
                                  <span class="small text-muted">حساب بنكي</span>
                              </div>
                          </label>
                      </div>

                      {{-- Option 2: ون كاش --}}
                      <div class="col-md-6 col-lg-3">
                          <label class="w-100">
                              <input type="radio" name="payment_method" value="wallet" class="d-none payment-radio" data-name="ون كاش" data-account="770000000" required>
                              <div class="payment-card border border-light rounded-4 p-3 text-center cursor-pointer transition-300 bg-light bg-opacity-50 h-100">
                                  <div class="icon-box bg-white shadow-sm rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:50px; height:50px;">
                                      <i class="bi bi-wallet2 text-success fs-4"></i>
                                  </div>
                                  <h6 class="fw-bold text-dark mb-1">ون كاش</h6>
                                  <span class="small text-muted">محفظة إلكترونية</span>
                              </div>
                          </label>
                      </div>

                      {{-- Option 3: جوالي --}}
                      <div class="col-md-6 col-lg-3">
                          <label class="w-100">
                              <input type="radio" name="payment_method" value="wallet" class="d-none payment-radio" data-name="جوالي" data-account="771111111" required>
                              <div class="payment-card border border-light rounded-4 p-3 text-center cursor-pointer transition-300 bg-light bg-opacity-50 h-100">
                                  <div class="icon-box bg-white shadow-sm rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:50px; height:50px;">
                                      <i class="bi bi-phone text-purple fs-4" style="color: #6f42c1;"></i>
                                  </div>
                                  <h6 class="fw-bold text-dark mb-1">جوالي</h6>
                                  <span class="small text-muted">محفظة إلكترونية</span>
                              </div>
                          </label>
                      </div>

                      {{-- Option 4: فلوسك --}}
                      <div class="col-md-6 col-lg-3">
                          <label class="w-100">
                              <input type="radio" name="payment_method" value="wallet" class="d-none payment-radio" data-name="فلوسك" data-account="772222222" required>
                              <div class="payment-card border border-light rounded-4 p-3 text-center cursor-pointer transition-300 bg-light bg-opacity-50 h-100">
                                  <div class="icon-box bg-white shadow-sm rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width:50px; height:50px;">
                                      <i class="bi bi-cash-stack text-info fs-4"></i>
                                  </div>
                                  <h6 class="fw-bold text-dark mb-1">فلوسك</h6>
                                  <span class="small text-muted">محفظة إلكترونية</span>
                              </div>
                          </label>
                      </div>
                  </div>

                  {{-- الحساب المختار (يظهر عند الاختيار) --}}
                  <div id="accountDetailsBox" class="mt-4 p-4 rounded-4 border border-primary border-opacity-25 bg-primary bg-opacity-10 d-none transition-300">
                      <div class="d-flex flex-column flex-md-row align-items-center justify-content-between">
                          <div class="mb-3 mb-md-0 text-center text-md-start">
                              <span class="d-block text-muted small fw-bold mb-1">الرجاء إرسال المبلغ إلى الحساب التالي:</span>
                              <h5 class="fw-bold text-primary mb-1" id="selectedBankName">--</h5>
                              <div class="font-monospace fs-5 text-dark fw-bold bg-white px-3 py-2 rounded-3 shadow-sm border border-light d-inline-block mt-2" id="selectedAccountNumber" style="letter-spacing: 1px;">
                                  --
                              </div>
                          </div>
                          <button type="button" class="btn btn-primary rounded-pill px-4 shadow-sm" onclick="copyAccountNumber()">
                              <i class="bi bi-copy me-2"></i>نسخ الحساب
                          </button>
                      </div>
                  </div>
              </div>

              <hr class="border-light opacity-100 mb-5 border-dashed">

              <div class="row g-4">
                <div class="col-12">
                   <label class="form-label fw-bold fs-5 text-dark mb-3">2. أدخل بيانات الحوالة التي قمت بها</label>
                </div>

                {{-- رقم التحويل --}}
                <div class="col-md-6">
                  <label for="transfer_number" class="form-label fw-semibold">رقم التحويل / المرجعي <span class="text-danger">*</span></label>
                  <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden border border-light">
                      <span class="input-group-text bg-light border-0"><i class="bi bi-hash text-primary"></i></span>
                      <input type="text" name="transfer_number" id="transfer_number"
                             value="{{ old('transfer_number', $transaction->transfer_number) }}"
                             class="form-control border-0 @error('transfer_number') is-invalid @enderror"
                             placeholder="مثال: 1098230981" required>
                  </div>
                  @error('transfer_number')
                    <div class="text-danger small mt-1 fw-bold">{{ $message }}</div>
                  @enderror
                </div>

                {{-- تاريخ الدفع --}}
                <div class="col-md-6">
                  <label for="payment_date" class="form-label fw-semibold">تاريخ التحويل <span class="text-danger">*</span></label>
                  <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden border border-light">
                      <span class="input-group-text bg-light border-0"><i class="bi bi-calendar3 text-primary"></i></span>
                      <input type="date" name="payment_date" id="payment_date"
                             value="{{ old('payment_date', $transaction->payment_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
                             class="form-control border-0 @error('payment_date') is-invalid @enderror" required>
                  </div>
                  @error('payment_date')
                    <div class="text-danger small mt-1 fw-bold">{{ $message }}</div>
                  @enderror
                </div>

                {{-- المبلغ --}}
                <div class="col-md-6">
                  <label for="amount" class="form-label fw-semibold">المبلغ المحوَّل ($) <span class="text-danger">*</span></label>
                  <div class="input-group input-group-lg shadow-sm rounded-3 overflow-hidden border border-light">
                      <span class="input-group-text bg-light border-0"><i class="bi bi-currency-dollar text-success"></i></span>
                      <input type="number" name="amount" id="amount" step="0.01" min="0"
                             value="{{ old('amount', number_format($transaction->amount, 2, '.', '')) }}"
                             class="form-control border-0 @error('amount') is-invalid @enderror"
                             placeholder="0.00" required>
                  </div>
                  @error('amount')
                    <div class="text-danger small mt-1 fw-bold">{{ $message }}</div>
                  @enderror
                </div>

                {{-- رفع صورة الإيصال --}}
                <div class="col-12 mt-4">
                  <label class="form-label fw-semibold mb-2">صورة الإيصال (إثبات الدفع) <span class="text-danger">*</span></label>
                  <div class="upload-area border-dashed rounded-4 p-5 text-center bg-light bg-opacity-50 position-relative transition-300"
                       onclick="document.getElementById('transfer_image').click()" style="cursor:pointer;">
                    <i class="bi bi-cloud-arrow-up-fill display-4 text-primary opacity-50 d-block mb-3"></i>
                    <h5 class="fw-bold text-dark mb-2">اضغط هنا أو اسحب صورة الإيصال لإرفاقها</h5>
                    <p class="small text-muted mb-0 fw-medium">الصيغ المدعومة: JPG, PNG, PDF (الحد الأقصى 5 ميجابايت)</p>
                    <input type="file" name="transfer_image" id="transfer_image"
                           class="d-none @error('transfer_image') is-invalid @enderror"
                           accept="image/jpeg,image/png,image/jpg,application/pdf"
                           required onchange="previewFile(this)">
                  </div>
                  <div id="file-preview" class="mt-3 d-none text-center">
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-4 py-2 fs-6 shadow-sm">
                      <i class="bi bi-check-circle-fill me-2"></i>
                      <span id="file-name" class="fw-bold"></span>
                    </span>
                  </div>
                  @error('transfer_image')
                    <div class="text-danger small mt-2 fw-bold text-center">{{ $message }}</div>
                  @enderror
                </div>

                {{-- ملاحظات --}}
                <div class="col-12 mt-4">
                  <label for="notes" class="form-label fw-semibold">ملاحظات إضافية للإدارة (اختياري)</label>
                  <textarea name="notes" id="notes" rows="4"
                            class="form-control rounded-4 shadow-sm border border-light p-3"
                            placeholder="أي معلومات إضافية أو اسم المحول إذا اختلف عن اسمك...">{{ old('notes', $transaction->notes) }}</textarea>
                </div>

              </div>

              <div class="d-grid mt-5 pt-3 border-top border-light">
                <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold py-3 shadow-lg hover-lift d-flex justify-content-center align-items-center">
                  <span>إرسال الإيصال للمراجعة</span>
                  <i class="bi bi-send-check-fill ms-2 fs-5"></i>
                </button>
                <p class="text-center text-muted small fw-medium mt-3 mb-0"><i class="bi bi-clock-history me-1 text-primary"></i> يتم مراجعة الحوالات خلال أوقات الدوام الرسمي لمنصة تقني</p>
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
.payment-premium-hero { background: #0f172a; border-bottom: 1px solid rgba(255,255,255,0.05); }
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
.hover-scale:hover { transform: scale(1.05); }
.hover-shadow:hover { box-shadow: 0 1.5rem 3rem rgba(59, 130, 246, 0.15) !important; transform: translateY(-5px); border-color: #e0e7ff !important; }
.hover-lift { transition: transform 0.2s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.2s cubic-bezier(0.165, 0.84, 0.44, 1); }
.hover-lift:hover { transform: translateY(-4px); box-shadow: 0 1rem 2rem rgba(37, 99, 235, 0.3) !important; }
.hover-white:hover { color: #fff !important; }
</style>
@endpush

@push('scripts')
<script>
// File Preview Logic
function previewFile(input) {
    const preview = document.getElementById('file-preview');
    const fileName = document.getElementById('file-name');
    if (input.files && input.files[0]) {
        fileName.textContent = input.files[0].name;
        preview.classList.remove('d-none');
    } else {
        preview.classList.add('d-none');
    }
}

// Payment Methods Logic
document.addEventListener('DOMContentLoaded', function() {
    const radios = document.querySelectorAll('.payment-radio');
    const detailsBox = document.getElementById('accountDetailsBox');
    const bankNameEl = document.getElementById('selectedBankName');
    const accNumberEl = document.getElementById('selectedAccountNumber');
    
    // Check if there is an old value selected (on validation failure)
    let hasSelected = false;
    radios.forEach(radio => {
        if(radio.checked) {
            updateDetails(radio);
            hasSelected = true;
        }
    });

    radios.forEach(radio => {
        radio.addEventListener('change', function() {
            updateDetails(this);
        });
    });

    function updateDetails(radio) {
        const name = radio.getAttribute('data-name');
        const acc = radio.getAttribute('data-account');
        
        bankNameEl.textContent = name;
        accNumberEl.textContent = acc;
        
        detailsBox.classList.remove('d-none');
        // Add a small bounce animation
        detailsBox.style.transform = 'scale(0.98)';
        setTimeout(() => { detailsBox.style.transform = 'scale(1)'; }, 150);
    }
});

// Copy Account Number
function copyAccountNumber() {
    const accText = document.getElementById('selectedAccountNumber').textContent.trim();
    if(accText !== '--') {
        navigator.clipboard.writeText(accText).then(() => {
            alert('تم نسخ رقم الحساب بنجاح: ' + accText);
        });
    }
}

// Form Submission Logic: Append selected account to notes
document.getElementById('paymentForm').addEventListener('submit', function(e) {
    const selectedRadio = document.querySelector('.payment-radio:checked');
    if (selectedRadio) {
        const name = selectedRadio.getAttribute('data-name');
        const acc = selectedRadio.getAttribute('data-account');
        const notesField = document.getElementById('notes');
        
        // Ensure we don't append it multiple times if they submit, fail, and submit again
        const signature = `\n\n--- بيانات الحساب المحول إليه ---\nالمصرف: ${name}\nرقم الحساب: ${acc}`;
        
        if (!notesField.value.includes('--- بيانات الحساب المحول إليه ---')) {
            notesField.value = notesField.value + signature;
        } else {
            // Replace the old signature with the new one if they changed selection
            const regex = /\n\n--- بيانات الحساب المحول إليه ---[\s\S]*/;
            notesField.value = notesField.value.replace(regex, signature);
        }
    }
});
</script>
@endpush
