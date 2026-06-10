@extends('instructor.layouts.dashboard')

@section('title', 'كورساتي')
@section('page-title', 'كورساتي')

@section('content')

{{-- Session Alerts --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if(session('info'))
    <div class="alert alert-info alert-dismissible fade show" role="alert">
        <i class="fas fa-info-circle me-2"></i> {{ session('info') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">كورساتي</h4>
        <p class="text-muted mb-0">إدارة جميع الكورسات الخاصة بك</p>
    </div>
    <a href="{{ route('instructor.courses.create') }}" class="btn btn-primary">
        <i class="fas fa-plus-circle ms-1"></i>
        إضافة كورس جديد
    </a>
</div>

{{-- Table Card --}}
<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>الصورة</th>
                        <th>عنوان الكورس</th>
                        <th>التصنيف</th>
                        <th>السعر</th>
                        <th>الحالة</th>
                        <th>تاريخ الإنشاء</th>
                        <th class="text-end">الإجراءات</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($courses as $course)
                        @php
                            // عرض النسخة المعتمدة للمعلومات الأساسية (العنوان، السعر، الصورة)
                            $displayVersion = $course->currentVersion ?? $course->activeVersion;
                            // أحدث نسخة لعرض الحالة الحقيقية
                            $latestVersion  = $course->activeVersion;
                        @endphp

                        @if($displayVersion)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            {{-- Thumbnail --}}
                            <td>
                                <img
                                    src="{{ $displayVersion->thumbnail
                                        ? asset('storage/'.$displayVersion->thumbnail)
                                        : 'https://placehold.co/60x40?text=No+Image' }}"
                                    class="rounded"
                                    width="60"
                                    height="40"
                                    style="object-fit: cover;"
                                >
                            </td>

                            {{-- Title --}}
                            <td>
                                <strong>{{ $displayVersion->title }}</strong>
                            </td>

                            {{-- Category --}}
                            <td>{{ $course->category->name ?? '-' }}</td>

                            {{-- Price --}}
                            <td>{{ number_format($displayVersion->price, 2) }} $</td>

                            {{-- Status: نعرض حالة الكورس الكاملة --}}
                            <td>
                                @if($latestVersion)
                                    {{-- الحالة الرئيسية (أحدث نسخة) --}}
                                    <span class="badge {{ $latestVersion->statusBadgeClass() }}">
                                        {{ $latestVersion->statusLabel() }}
                                    </span>

                                    {{-- إذا كان الكورس منشوراً ويوجد إصدار آخر --}}
                                    @if($course->currentVersion && $latestVersion->id !== $course->currentVersion->id)
                                        <br>
                                        <small class="text-muted">
                                            <i class="fas fa-check-circle text-success me-1"></i>
                                            الإصدار {{ $course->currentVersion->version_number }} منشور
                                        </small>
                                    @endif

                                    {{-- سبب الرفض --}}
                                    @if($latestVersion->status === \App\Models\CourseVersion::STATUS_REJECTED && $latestVersion->rejection_reason)
                                        <i class="fas fa-exclamation-circle text-danger ms-1"
                                           title="{{ $latestVersion->rejection_reason }}"
                                           data-bs-toggle="tooltip"></i>
                                    @endif
                                @endif
                            </td>

                            {{-- Created At --}}
                            <td>{{ $course->created_at->format('Y-m-d') }}</td>

                            {{-- Actions --}}
                            <td class="text-end">

                                {{-- زر الإصدارات --}}
                                <a href="{{ route('instructor.courses.versions', $course) }}"
                                   class="btn btn-sm btn-outline-info"
                                   title="عرض الإصدارات">
                                    <i class="fas fa-history"></i>
                                </a>

                                @if($latestVersion && $latestVersion->status === \App\Models\CourseVersion::STATUS_PENDING)
                                    {{-- مقفل أثناء المراجعة --}}
                                    <span class="badge bg-warning text-dark px-2 py-1" title="الكورس قيد المراجعة - لا يمكن التعديل">
                                        <i class="fas fa-lock me-1"></i> قيد المراجعة
                                    </span>

                                @else
                                    {{-- تعديل --}}
                                    <a href="{{ route('instructor.courses.edit', $course) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="تعديل">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    {{-- زر إرسال للمراجعة (إذا كان هناك draft أو rejected) --}}
                                    @if($latestVersion && in_array($latestVersion->status, [
                                        \App\Models\CourseVersion::STATUS_DRAFT,
                                        \App\Models\CourseVersion::STATUS_REJECTED,
                                    ]))
                                        <a href="{{ route('instructor.courses.publish-review', $course) }}"
                                           class="btn btn-sm btn-outline-warning"
                                           title="إرسال للمراجعة">
                                            <i class="fas fa-paper-plane"></i>
                                        </a>
                                    @endif

                                    {{-- حذف --}}
                                    <form action="{{ route('instructor.courses.destroy', $course) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('هل أنت متأكد من حذف الكورس؟')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" title="حذف">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                @endif

                            </td>
                        </tr>
                        @endif

                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                لا يوجد كورسات حتى الآن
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
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (el) {
        return new bootstrap.Tooltip(el)
    })
</script>
@endpush
