@extends('instructor.layouts.dashboard')

@section('title', 'طلب نشر الكورس')
@section('page-title', 'طلب نشر الكورس')

@section('content')

{{-- =================== Page Header =================== --}}
<div class="mb-4 d-flex align-items-center justify-content-between">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="fas fa-paper-plane text-primary me-2"></i>
            طلب نشر الكورس
        </h4>
        <p class="text-muted mb-0">
            راجع بيانات الكورس وعدّلها إذا لزم، ثم اضغط "إرسال للمراجعة".
        </p>
    </div>
    <a href="{{ route('instructor.lessons.manage') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-right me-1"></i> رجوع
    </a>
</div>

{{-- =================== Alerts =================== --}}
@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-times-circle me-2"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>يرجى تصحيح الأخطاء التالية:</strong>
        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">

    {{-- =================== Left Column: Form =================== --}}
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-edit text-primary me-2"></i>
                    بيانات الكورس (قابلة للتعديل)
                </h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('instructor.courses.request-publish', $course) }}"
                      method="POST"
                      enctype="multipart/form-data"
                      id="publishForm">
                    @csrf

                    {{-- عنوان الكورس --}}
                    <div class="mb-4">
                        <label for="title" class="form-label fw-semibold">
                            عنوان الكورس <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               name="title"
                               id="title"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $version->title) }}"
                               placeholder="أدخل عنواناً واضحاً وجذاباً"
                               required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- وصف الكورس --}}
                    <div class="mb-4">
                        <label for="description" class="form-label fw-semibold">
                            وصف الكورس <span class="text-danger">*</span>
                        </label>
                        <textarea name="description"
                                  id="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="5"
                                  placeholder="اكتب وصفاً شاملاً يوضح ما سيتعلمه الطالب"
                                  required>{{ old('description', $version->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- السعر --}}
                    <div class="mb-4">
                        <label for="price" class="form-label fw-semibold">
                            السعر النهائي (ريال) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">
                                <i class="fas fa-tag text-muted"></i>
                            </span>
                            <input type="number"
                                   name="price"
                                   id="price"
                                   class="form-control @error('price') is-invalid @enderror"
                                   value="{{ old('price', $version->price) }}"
                                   min="0"
                                   step="0.01"
                                   placeholder="0.00"
                                   required>
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <small class="text-muted">أدخل 0 إذا كان الكورس مجانياً</small>
                    </div>

                    {{-- صورة الكورس --}}
                    <div class="mb-4">
                        <label for="thumbnail" class="form-label fw-semibold">
                            صورة الكورس (اختياري - اتركها فارغة للإبقاء على الحالية)
                        </label>

                        @if ($version->thumbnail)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $version->thumbnail) }}"
                                     alt="الصورة الحالية"
                                     class="rounded border"
                                     style="width: 120px; height: 80px; object-fit: cover;"
                                     onerror="this.src='https://via.placeholder.com/120x80?text=No+Image'">
                                <small class="text-muted d-block mt-1">الصورة الحالية</small>
                            </div>
                        @endif

                        <input type="file"
                               name="thumbnail"
                               id="thumbnail"
                               class="form-control @error('thumbnail') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png">
                        @error('thumbnail')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- زر الإرسال --}}
                    <div class="d-flex gap-2 mt-4 pt-3 border-top">
                        <button type="submit"
                                class="btn btn-primary px-4 fw-bold"
                                id="submitBtn"
                                onclick="return confirmSubmit()">
                            <i class="fas fa-paper-plane me-2"></i>
                            إرسال للمراجعة
                        </button>
                        <a href="{{ route('instructor.lessons.manage') }}"
                           class="btn btn-outline-secondary">
                            إلغاء
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>

    {{-- =================== Right Column: Stats + Content =================== --}}
    <div class="col-lg-4">

        {{-- ملخص الكورس --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-chart-bar text-success me-2"></i>
                    إحصائيات الكورس
                </h6>
            </div>
            <div class="card-body p-3">

                {{-- المجلدات --}}
                <div class="d-flex align-items-center justify-content-between p-3 rounded mb-2"
                     style="background: #f0f7ff;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-folder text-primary"></i>
                        <span class="fw-semibold">المجلدات (Sections)</span>
                    </div>
                    <span class="badge bg-primary fs-6">{{ $totalFolders }}</span>
                </div>

                {{-- الدروس --}}
                <div class="d-flex align-items-center justify-content-between p-3 rounded mb-2"
                     style="background: #f0fff4;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-play-circle text-success"></i>
                        <span class="fw-semibold">عدد الدروس</span>
                    </div>
                    <span class="badge bg-success fs-6">{{ $totalLessons }}</span>
                </div>

                {{-- المدة الإجمالية --}}
                <div class="d-flex align-items-center justify-content-between p-3 rounded"
                     style="background: #fff8f0;">
                    <div class="d-flex align-items-center gap-2">
                        <i class="fas fa-clock text-warning"></i>
                        <span class="fw-semibold">إجمالي المدة</span>
                    </div>
                    <span class="badge bg-warning text-dark fs-6">
                        @if ($totalDuration >= 60)
                            {{ floor($totalDuration / 60) }}س {{ $totalDuration % 60 }}د
                        @else
                            {{ $totalDuration }} دقيقة
                        @endif
                    </span>
                </div>

            </div>
        </div>

        {{-- تنبيه --}}
        <div class="alert alert-warning border-0 shadow-sm">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>تنبيه:</strong> بعد الإرسال، لن تتمكن من تعديل الكورس حتى تنهي المراجعة.
        </div>

        {{-- قائمة المحتوى --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-bottom py-3">
                <h6 class="fw-bold mb-0">
                    <i class="fas fa-list text-secondary me-2"></i>
                    محتوى الكورس
                </h6>
            </div>
            <div class="card-body p-2" style="max-height: 350px; overflow-y: auto;">
                @forelse ($version->sections as $folder)
                    <div class="mb-2">
                        {{-- Folder Header --}}
                        <div class="d-flex align-items-center gap-2 p-2 rounded"
                             style="background: #f8f9fa;">
                            <i class="fas fa-folder text-warning"></i>
                            <span class="fw-semibold small text-dark">{{ $folder->title }}</span>
                            <span class="badge bg-secondary ms-auto">{{ $folder->lessons->count() }} دروس</span>
                        </div>

                        {{-- Lessons --}}
                        @foreach ($folder->lessons as $lesson)
                            <div class="d-flex align-items-center gap-2 px-3 py-1 border-bottom">
                                <i class="far fa-play-circle text-primary small"></i>
                                <span class="small text-muted">{{ $lesson->title }}</span>
                                <span class="ms-auto small text-muted">{{ $lesson->duration }}د</span>
                            </div>
                        @endforeach
                    </div>
                @empty
                    <div class="text-center py-4 text-muted">
                        <i class="fas fa-inbox fa-2x mb-2 d-block opacity-50"></i>
                        <span class="small">لا يوجد محتوى بعد</span>
                    </div>
                @endforelse
            </div>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
function confirmSubmit() {
    return confirm(
        'هل أنت متأكد من إرسال الكورس للمراجعة?\n\n' +
        'بعد الإرسال لن تتمكن من تعديل الكورس حتى يتم اتخاذ قرار بشأنه.'
    );
}

// Preview thumbnail before upload
document.getElementById('thumbnail').addEventListener('change', function (e) {
    const file = e.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (ev) {
        // Find existing preview or create one
        let preview = document.getElementById('thumbnailPreview');
        if (!preview) {
            preview = document.createElement('img');
            preview.id = 'thumbnailPreview';
            preview.className = 'rounded border mt-2';
            preview.style.cssText = 'width:120px;height:80px;object-fit:cover;display:block;';
            e.target.after(preview);
        }
        preview.src = ev.target.result;
    };
    reader.readAsDataURL(file);
});
</script>
@endpush
