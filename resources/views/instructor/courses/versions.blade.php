@extends('instructor.layouts.dashboard')

@section('title', 'إصدارات الكورس')
@section('page-title', 'إصدارات الكورس')

@section('content')

{{-- Alerts --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('info'))
    <div class="alert alert-info alert-dismissible fade show">
        <i class="fas fa-info-circle me-2"></i> {{ session('info') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="fas fa-history text-primary me-2"></i>
            إصدارات الكورس
        </h4>
        @if($course->currentVersion)
            <p class="text-muted mb-0">
                {{ $course->currentVersion->title }}
                <span class="badge bg-success ms-2">
                    الإصدار {{ $course->currentVersion->version_number }} منشور
                </span>
            </p>
        @endif
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('instructor.courses.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-right ms-1"></i> رجوع
        </a>
        @if($canCreateNewVersion && $course->currentVersion)
            <a href="{{ route('instructor.courses.edit', $course) }}" class="btn btn-primary">
                <i class="fas fa-plus-circle ms-1"></i> إنشاء إصدار جديد
            </a>
        @endif
    </div>
</div>

{{-- الكورس المنشور حالياً --}}
@if($course->currentVersion)
<div class="card border-success shadow-sm mb-4">
    <div class="card-header bg-success bg-opacity-10 border-success">
        <h6 class="mb-0 fw-bold text-success">
            <i class="fas fa-globe me-2"></i>
            الإصدار المنشور حالياً للطلاب
        </h6>
    </div>
    <div class="card-body">
        <div class="d-flex align-items-center gap-3">
            @if($course->currentVersion->thumbnail)
                <img src="{{ asset('storage/'.$course->currentVersion->thumbnail) }}"
                     class="rounded" width="80" height="55" style="object-fit:cover;">
            @endif
            <div>
                <strong>{{ $course->currentVersion->title }}</strong>
                <div class="small text-muted mt-1">
                    <span class="badge bg-success">الإصدار {{ $course->currentVersion->version_number }}</span>
                    <span class="ms-2">{{ number_format($course->currentVersion->price, 2) }} $</span>
                    @if($course->publish_date)
                        <span class="ms-2">
                            <i class="fas fa-calendar me-1"></i>
                            نُشر في: {{ $course->publish_date->format('Y-m-d') }}
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endif

{{-- جدول الإصدارات --}}
<div class="card shadow-sm">
    <div class="card-header bg-white border-0 pt-4 px-4 pb-2">
        <h6 class="fw-bold mb-0">
            <i class="fas fa-layer-group text-primary me-2"></i>
            جميع الإصدارات
        </h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>رقم الإصدار</th>
                        <th>الحالة</th>
                        <th>تاريخ التعديل</th>
                        <th>سبب الرفض</th>
                        <th class="text-end">الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($versions as $version)
                    <tr class="{{ $course->current_version_id === $version->id ? 'table-success' : '' }}">
                        {{-- رقم الإصدار --}}
                        <td>
                            <span class="fw-bold"># {{ $version->version_number }}</span>
                            @if($course->current_version_id === $version->id)
                                <span class="badge bg-success ms-1">منشور</span>
                            @endif
                        </td>

                        {{-- الحالة --}}
                        <td>
                            <span class="badge {{ $version->statusBadgeClass() }} px-3 py-2">
                                @if($version->status === \App\Models\CourseVersion::STATUS_DRAFT)
                                    <i class="fas fa-pencil-alt me-1"></i>
                                @elseif($version->status === \App\Models\CourseVersion::STATUS_PENDING)
                                    <i class="fas fa-clock me-1"></i>
                                @elseif($version->status === \App\Models\CourseVersion::STATUS_APPROVED)
                                    <i class="fas fa-check me-1"></i>
                                @elseif($version->status === \App\Models\CourseVersion::STATUS_REJECTED)
                                    <i class="fas fa-times me-1"></i>
                                @endif
                                {{ $version->statusLabel() }}
                            </span>
                        </td>

                        {{-- تاريخ التعديل --}}
                        <td>
                            <span class="text-muted small">
                                {{ $version->updated_at->format('Y-m-d H:i') }}
                            </span>
                        </td>

                        {{-- سبب الرفض --}}
                        <td>
                            @if($version->rejection_reason)
                                <div class="d-flex align-items-start gap-2">
                                    <i class="fas fa-exclamation-circle text-danger mt-1 small"></i>
                                    <span class="small text-danger" style="max-width: 300px;">
                                        {{ Str::limit($version->rejection_reason, 100) }}
                                        @if(strlen($version->rejection_reason) > 100)
                                            <a href="#" data-bs-toggle="modal"
                                               data-bs-target="#rejectionModal{{ $version->id }}"
                                               class="text-decoration-none small">عرض الكامل</a>
                                        @endif
                                    </span>
                                </div>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>

                        {{-- الإجراءات --}}
                        <td class="text-end">
                            @if($version->status === \App\Models\CourseVersion::STATUS_REJECTED)
                                {{-- تعديل الإصدار المرفوض وإعادة إرساله --}}
                                <a href="{{ route('instructor.courses.edit', $course) }}"
                                   class="btn btn-sm btn-outline-warning">
                                    <i class="fas fa-edit me-1"></i> تعديل الإصدار
                                </a>
                                <a href="{{ route('instructor.courses.publish-review', $course) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-paper-plane me-1"></i> إعادة الإرسال
                                </a>

                            @elseif($version->status === \App\Models\CourseVersion::STATUS_DRAFT)
                                {{-- متابعة التعديل --}}
                                <a href="{{ route('instructor.courses.edit', $course) }}"
                                   class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-pencil-alt me-1"></i> متابعة التعديل
                                </a>
                                <a href="{{ route('instructor.courses.publish-review', $course) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-paper-plane me-1"></i> إرسال للمراجعة
                                </a>

                            @elseif($version->status === \App\Models\CourseVersion::STATUS_PENDING)
                                {{-- قيد المراجعة — لا يمكن التعديل --}}
                                <span class="badge bg-warning text-dark px-3 py-2">
                                    <i class="fas fa-hourglass-half me-1"></i>
                                    قيد المراجعة
                                </span>

                            @elseif($version->status === \App\Models\CourseVersion::STATUS_APPROVED)
                                @if($canCreateNewVersion && $course->current_version_id === $version->id)
                                    {{-- إنشاء إصدار جديد من النسخة المعتمدة --}}
                                    <a href="{{ route('instructor.courses.edit', $course) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-code-branch me-1"></i> إنشاء تعديل جديد
                                    </a>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            @endif
                        </td>
                    </tr>

                    {{-- Modal: سبب الرفض كاملاً --}}
                    @if($version->rejection_reason && strlen($version->rejection_reason) > 100)
                    <div class="modal fade" id="rejectionModal{{ $version->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        <i class="fas fa-exclamation-circle text-danger me-2"></i>
                                        سبب رفض الإصدار {{ $version->version_number }}
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="alert alert-danger mb-0">
                                        {{ $version->rejection_reason }}
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                                    @if($version->status === \App\Models\CourseVersion::STATUS_REJECTED)
                                        <a href="{{ route('instructor.courses.edit', $course) }}"
                                           class="btn btn-warning">
                                            <i class="fas fa-edit me-1"></i> تعديل الإصدار
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="fas fa-inbox fa-2x mb-2 opacity-25 d-block"></i>
                            لا يوجد إصدارات لهذا الكورس
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // Tooltips
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
        new bootstrap.Tooltip(el)
    });
</script>
@endpush
