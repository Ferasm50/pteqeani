@extends('admin.layouts.dashboard')

@section('title', 'طلبات نشر الكورسات')
@section('page-title', 'طلبات نشر الكورسات')

@section('content')

{{-- Session Alerts --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1">طلبات نشر الكورسات</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.home') }}" class="text-decoration-none">Dashboard</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.courses.index') }}" class="text-decoration-none">Courses</a>
                </li>
                <li class="breadcrumb-item active">Pending Review</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary shadow-sm">
        <i class="fas fa-arrow-right me-2"></i> عودة للكل
    </a>
</div>

{{-- Empty State --}}
@if($courses->isEmpty())
    <div class="alert alert-info d-flex align-items-center gap-3 rounded-4 p-4" role="alert">
        <i class="fas fa-info-circle fs-4"></i>
        <div>
            <div class="fw-bold">لا توجد طلبات مراجعة حالياً</div>
            <div class="small">جميع الكورسات تمت مراجعتها أو لم يرسل أي مدرب طلب نشر بعد.</div>
        </div>
    </div>
@else
    {{-- Pending Table --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-header bg-warning bg-opacity-10 border-0 py-3 px-4 d-flex align-items-center gap-2">
            <i class="fas fa-clock text-warning"></i>
            <span class="fw-bold text-dark">{{ $courses->total() }} طلب بانتظار المراجعة</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="py-3 px-4" style="width:60px;">صورة</th>
                        <th class="py-3 px-4">عنوان الكورس</th>
                        <th class="py-3 px-4">المدرّب</th>
                        <th class="py-3 px-4 text-center">السعر</th>
                        <th class="py-3 px-4 text-center">الدروس</th>
                        <th class="py-3 px-4 text-center">تاريخ الطلب</th>
                        <th class="py-3 px-4 text-center">مراجعة</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($courses as $course)
                    @php $version = $course->activeVersion; @endphp
                    @if($version)
                    <tr>
                        <td class="px-4">
                            @if($version->thumbnail)
                                <img src="{{ asset('storage/' . $version->thumbnail) }}"
                                     class="rounded object-fit-cover"
                                     style="width:48px;height:48px;"
                                     onerror="this.src='https://via.placeholder.com/48?text=C'">
                            @else
                                <div class="rounded bg-light d-flex align-items-center justify-content-center text-muted" style="width:48px;height:48px;">
                                    <i class="fas fa-image"></i>
                                </div>
                            @endif
                        </td>

                        <td class="px-4">
                            <div class="fw-bold text-dark text-truncate" style="max-width:200px;" title="{{ $version->title }}">
                                {{ $version->title }}
                            </div>
                            <small class="text-muted">{{ Str::limit($version->description, 50) }}</small>
                        </td>

                        <td class="px-4">
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $course->instructor?->profile_picture
                                    ? asset('storage/' . $course->instructor->profile_picture)
                                    : 'https://ui-avatars.com/api/?name='.urlencode($course->instructor?->full_name ?? 'U').'&background=random' }}"
                                     class="rounded-circle object-fit-cover"
                                     style="width:32px;height:32px;">
                                <span class="small fw-bold text-dark">{{ $course->instructor?->full_name ?? '—' }}</span>
                            </div>
                        </td>

                        <td class="text-center px-4 fw-bold">
                            {{ number_format($version->price, 0) }} ر.س
                        </td>

                        <td class="text-center px-4">
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                                {{ $version->sections->sum(fn($f) => $f->lessons->count()) }} درس
                            </span>
                        </td>

                        <td class="text-center px-4 small text-muted">
                            {{ $course->updated_at->format('Y-m-d') }}
                            <br>
                            <span class="text-secondary">{{ $course->updated_at->diffForHumans() }}</span>
                        </td>

                        <td class="text-center px-4">
                            <a href="{{ route('admin.courses.show', $course) }}"
                               class="btn btn-sm btn-warning shadow-sm fw-bold">
                                <i class="fas fa-search me-1"></i> مراجعة
                            </a>
                        </td>
                    </tr>
                    @endif
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($courses->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $courses->links() }}
            </div>
        @endif
    </div>
@endif

@endsection
