@extends('admin.layouts.dashboard')

@php $version = $course->activeVersion; @endphp

@section('title', 'تفاصيل الكورس: ' . ($version->title ?? ''))
@section('page-title', 'تفاصيل الكورس')

@section('content')

{{-- Session Alerts --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-times-circle me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>يوجد خطأ في البيانات:</strong>
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Breadcrumb --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0 small">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.home') }}" class="text-decoration-none">Dashboard</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('admin.courses.index') }}" class="text-decoration-none">Courses</a>
            </li>
            <li class="breadcrumb-item active">{{ Str::limit($version->title ?? '', 30) }}</li>
        </ol>
    </nav>
    <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary btn-sm shadow-sm">
        <i class="fas fa-arrow-right me-1"></i> رجوع
    </a>
</div>

<div class="row g-4">

    {{-- ============ القسم الأول: معلومات الكورس ============ --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">

            {{-- صورة الكورس --}}
            @if($version && $version->thumbnail)
                <img src="{{ asset('storage/' . $version->thumbnail) }}"
                     class="card-img-top object-fit-cover"
                     style="height: 200px;"
                     onerror="this.src='https://via.placeholder.com/600x200?text=Course'">
            @else
                <div class="bg-light d-flex align-items-center justify-content-center text-muted" style="height:200px;">
                    <i class="fas fa-image fa-3x opacity-25"></i>
                </div>
            @endif

            <div class="card-body p-4">
                {{-- الحالة --}}
                <div class="mb-3 d-flex align-items-center gap-2 flex-wrap">
                    @if($version)
                    <span class="badge {{ $version->statusBadgeClass() }} px-3 py-2 rounded-pill fs-6">
                        {{ $version->statusLabel() }}
                    </span>
                    @endif

                    @if(!$course->is_active)
                    <span class="badge bg-secondary px-3 py-2 rounded-pill fs-6">
                        <i class="fas fa-ban me-1"></i> معطّل
                    </span>
                    @endif
                </div>

                {{-- العنوان --}}
                <h5 class="fw-bold text-dark mb-2">{{ $version->title ?? '' }}</h5>

                {{-- الوصف --}}
                <p class="text-muted small mb-4">{{ $version->description ?? '' }}</p>

                <hr class="my-3">

                {{-- تفاصيل --}}
                <div class="d-grid gap-2">
                    <div class="d-flex justify-content-between small">
                        <span class="text-muted"><i class="fas fa-user ms-2"></i> المدرّب</span>
                        <span class="fw-bold text-dark">{{ $course->instructor?->full_name ?? '—' }}</span>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="text-muted"><i class="fas fa-tag ms-2"></i> السعر</span>
                        <span class="fw-bold text-dark">{{ number_format($version->price ?? 0, 2) }} ر.س</span>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="text-muted"><i class="fas fa-folder ms-2"></i> المجلدات</span>
                        <span class="fw-bold text-dark">{{ $version ? $version->sections->count() : 0 }}</span>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="text-muted"><i class="fas fa-play-circle ms-2"></i> الدروس</span>
                        <span class="fw-bold text-dark">
                            {{ $version ? $version->sections->sum(fn($f) => $f->lessons->count()) : 0 }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between small">
                        <span class="text-muted"><i class="fas fa-calendar ms-2"></i> تاريخ الإنشاء</span>
                        <span class="fw-bold text-dark">{{ $course->created_at->format('Y-m-d') }}</span>
                    </div>
                    @if($course->publish_date)
                    <div class="d-flex justify-content-between small">
                        <span class="text-muted"><i class="fas fa-check ms-2"></i> تاريخ النشر</span>
                        <span class="fw-bold text-success">{{ $course->publish_date->format('Y-m-d') }}</span>
                    </div>
                    @endif
                </div>

                <hr class="my-3">

                {{-- زر التفعيل / التعطيل --}}
                <form action="{{ route('admin.courses.toggle-status', $course) }}"
                      method="POST"
                      onsubmit="return confirm('{{ $course->is_active ? 'هل تريد تعطيل هذا الكورس مؤقتاً؟' : 'هل تريد إعادة تفعيل هذا الكورس؟' }}')">
                    @csrf
                    @if($course->is_active)
                        <button type="submit" class="btn btn-outline-warning w-100">
                            <i class="fas fa-pause-circle me-2"></i> تعطيل الكورس مؤقتاً
                        </button>
                    @else
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-play-circle me-2"></i> إعادة تفعيل الكورس
                        </button>
                    @endif
                </form>
            </div>
        </div>
    </div>

    {{-- ============ القسم الثاني والثالث ============ --}}
    <div class="col-lg-7">

        {{-- ====== القسم الثاني: محتوى الكورس (Accordion) ====== --}}
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-0 p-4 pb-2">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-layer-group text-primary me-2"></i>
                    محتوى الكورس (قراءة فقط)
                </h6>
            </div>
            <div class="card-body p-4 pt-2">

                @if(!$version || $version->sections->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-inbox fa-2x mb-2 opacity-25"></i>
                        <p class="small mb-0">لا توجد مجلدات بعد</p>
                    </div>
                @else
                    <div class="accordion" id="contentAccordion">
                        @foreach($version->sections->sortBy('folder_order') as $index => $folder)
                        <div class="accordion-item border rounded-3 mb-2 overflow-hidden">
                            <h2 class="accordion-header" id="heading{{ $folder->id }}">
                                <button class="accordion-button collapsed fw-bold py-3"
                                        type="button"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapse{{ $folder->id }}"
                                        aria-expanded="false">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-primary rounded-circle d-flex align-items-center justify-content-center"
                                              style="width:28px;height:28px;min-width:28px;">{{ $index + 1 }}</span>
                                        <i class="fas fa-folder text-warning"></i>
                                        <span>{{ $folder->title }}</span>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary ms-2 fw-normal small">
                                            {{ $folder->lessons->count() }} درس
                                        </span>
                                    </div>
                                </button>
                            </h2>

                            <div id="collapse{{ $folder->id }}"
                                 class="accordion-collapse collapse"
                                 data-bs-parent="#contentAccordion">
                                <div class="accordion-body p-0">
                                    @if($folder->lessons->isEmpty())
                                        <p class="text-muted text-center small py-3 mb-0">المجلد فارغ</p>
                                    @else
                                        <ul class="list-group list-group-flush">
                                            @foreach($folder->lessons as $lesson)
                                            <li class="list-group-item d-flex align-items-center justify-content-between px-4 py-2">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span class="badge bg-dark text-white d-flex align-items-center justify-content-center rounded-circle"
                                                          style="width:22px;height:22px;min-width:22px;font-size:11px;">
                                                        {{ $lesson->lesson_order }}
                                                    </span>
                                                    <i class="far fa-play-circle text-primary small"></i>
                                                    <span class="small text-dark">{{ $lesson->title }}</span>
                                                </div>
                                                <span class="small text-muted">
                                                    <i class="far fa-clock me-1"></i>{{ $lesson->duration }} د
                                                </span>
                                            </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>

        {{-- ====== القسم الثالث: إجراءات المراجعة (فقط عند pending_review) ====== --}}
        @if($version && $version->status === \App\Models\CourseVersion::STATUS_PENDING)
        <div class="card border-0 shadow-sm rounded-4 border-top border-warning border-3">
            <div class="card-header bg-warning bg-opacity-10 border-0 p-4 pb-2">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-gavel text-warning me-2"></i>
                    إجراء المراجعة
                </h6>
            </div>
            <div class="card-body p-4">

                {{-- زر القبول --}}
                <form method="POST" action="{{ route('admin.courses.approve', $course) }}"
                      onsubmit="return confirm('هل أنت متأكد من قبول هذا الكورس ونشره؟')">
                    @csrf
                    <button type="submit" class="btn btn-success w-100 shadow-sm fw-bold py-3 mb-3">
                        <i class="fas fa-check-circle me-2 fs-5"></i> قبول الكورس ونشره
                    </button>
                </form>

                <hr class="my-3 text-muted">

                {{-- زر الرفض مع سبب --}}
                <form method="POST" action="{{ route('admin.courses.reject', $course) }}"
                      onsubmit="return confirmReject()">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-bold text-danger">
                            <i class="fas fa-exclamation-circle me-1"></i>
                            سبب الرفض <span class="text-danger">*</span>
                        </label>
                        <textarea name="rejection_reason"
                                  class="form-control @error('rejection_reason') is-invalid @enderror"
                                  rows="4"
                                  placeholder="اكتب سبب رفض الكورس بوضوح حتى يتمكن المدرب من التعديل..."
                                  required>{{ old('rejection_reason') }}</textarea>
                        @error('rejection_reason')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text small text-muted">الحد الأدنى 10 أحرف. سيتم إرسال هذا السبب للمدرب.</div>
                    </div>

                    <button type="submit" class="btn btn-danger w-100 shadow-sm fw-bold py-3">
                        <i class="fas fa-times-circle me-2 fs-5"></i> رفض الكورس
                    </button>
                </form>

            </div>
        </div>
        @else
        {{-- حالة أخرى: عرض إشعار --}}
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 text-center text-muted">
                <i class="fas fa-info-circle fa-2x mb-3 opacity-50"></i>
                <p class="mb-0 small">
                    @if($version && $version->status === \App\Models\CourseVersion::STATUS_APPROVED)
                        هذا الكورس تم قبوله ونشره بالفعل.
                    @elseif($version && $version->status === \App\Models\CourseVersion::STATUS_REJECTED)
                        هذا الكورس مرفوض. بانتظار المدرب لإعادة الإرسال.
                        @if($version->rejection_reason)
                            <br><strong>سبب الرفض:</strong> {{ $version->rejection_reason }}
                        @endif
                    @else
                        هذا الكورس مسودة ولم يُرسل للمراجعة بعد.
                    @endif
                </p>
            </div>
        </div>
        @endif

    </div>

</div>

@endsection

@push('scripts')
<script>
function confirmReject() {
    const reason = document.querySelector('textarea[name="rejection_reason"]').value.trim();
    if (!reason || reason.length < 10) {
        alert('يجب إدخال سبب الرفض (10 أحرف على الأقل).');
        return false;
    }
    return confirm('هل أنت متأكد من رفض هذا الكورس؟ سيتم إرسال سبب الرفض للمدرب.');
}
</script>
@endpush
