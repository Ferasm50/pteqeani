@extends('admin.layouts.dashboard')

@section('title', 'إدارة الكورسات')
@section('page-title', 'إدارة الكورسات')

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

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1">إدارة الكورسات</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item">
                    <a href="{{ route('admin.home') }}" class="text-decoration-none">Dashboard</a>
                </li>
                <li class="breadcrumb-item active">Courses</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('admin.courses.pending') }}" class="btn btn-warning shadow-sm">
        <i class="fas fa-clock me-2"></i>
        طلبات المراجعة
        @if($stats['pending'] > 0)
            <span class="badge bg-dark ms-1">{{ $stats['pending'] }}</span>
        @endif
    </a>
</div>

{{-- Stats Cards --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center" style="width:52px;height:52px;">
                    <i class="fas fa-book text-primary fs-5"></i>
                </div>
                <div>
                    <div class="text-muted small">إجمالي الكورسات</div>
                    <div class="fw-bold fs-4 text-dark">{{ $stats['total'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="rounded-circle bg-warning bg-opacity-10 d-flex align-items-center justify-content-center" style="width:52px;height:52px;">
                    <i class="fas fa-clock text-warning fs-5"></i>
                </div>
                <div>
                    <div class="text-muted small">قيد المراجعة</div>
                    <div class="fw-bold fs-4 text-dark">{{ $stats['pending'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="rounded-circle bg-success bg-opacity-10 d-flex align-items-center justify-content-center" style="width:52px;height:52px;">
                    <i class="fas fa-check-circle text-success fs-5"></i>
                </div>
                <div>
                    <div class="text-muted small">منشورة</div>
                    <div class="fw-bold fs-4 text-dark">{{ $stats['approved'] }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body d-flex align-items-center gap-3 p-4">
                <div class="rounded-circle bg-danger bg-opacity-10 d-flex align-items-center justify-content-center" style="width:52px;height:52px;">
                    <i class="fas fa-times-circle text-danger fs-5"></i>
                </div>
                <div>
                    <div class="text-muted small">مرفوضة</div>
                    <div class="fw-bold fs-4 text-dark">{{ $stats['rejected'] }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Courses Table --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="py-3 px-4 text-center" style="width:60px;">#</th>
                    <th class="py-3 px-4" style="width:60px;">صورة</th>
                    <th class="py-3 px-4">عنوان الكورس</th>
                    <th class="py-3 px-4">المدرّب</th>
                    <th class="py-3 px-4 text-center">السعر</th>
                    <th class="py-3 px-4 text-center">الدروس</th>
                    <th class="py-3 px-4 text-center">الحالة</th>
                    <th class="py-3 px-4 text-center">التفعيل</th>
                    <th class="py-3 px-4 text-center">عرض</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $course)
                @php $version = $course->activeVersion; @endphp
                @if($version)
                <tr class="{{ !$course->is_active ? 'table-secondary' : '' }}">
                    <td class="text-center text-muted px-4">{{ $course->id }}</td>

                    <td class="px-4">
                        @if($version->thumbnail)
                            <img src="{{ asset('storage/' . $version->thumbnail) }}"
                                 class="rounded object-fit-cover"
                                 style="width:45px;height:45px;"
                                 onerror="this.src='https://via.placeholder.com/45?text=C'">
                        @else
                            <div class="rounded bg-light d-flex align-items-center justify-content-center text-muted" style="width:45px;height:45px;">
                                <i class="fas fa-image"></i>
                            </div>
                        @endif
                    </td>

                    <td class="px-4">
                        <div class="fw-bold text-dark text-truncate" style="max-width:220px;" title="{{ $version->title }}">
                            {{ $version->title }}
                        </div>
                        @if(!$course->is_active)
                            <span class="badge bg-secondary bg-opacity-75 mt-1">
                                <i class="fas fa-ban me-1"></i> معطّل
                            </span>
                        @endif
                    </td>

                    <td class="px-4">
                        <div class="d-flex align-items-center gap-2">
                            <img src="{{ $course->instructor?->profile_picture
                                ? asset('storage/' . $course->instructor->profile_picture)
                                : 'https://ui-avatars.com/api/?name='.urlencode($course->instructor?->full_name ?? 'U').'&background=random' }}"
                                 class="rounded-circle object-fit-cover"
                                 style="width:32px;height:32px;">
                            <span class="small text-dark">{{ $course->instructor?->full_name ?? '—' }}</span>
                        </div>
                    </td>

                    <td class="text-center px-4">
                        <span class="fw-bold text-dark">{{ number_format($version->price, 0) }} ر.س</span>
                    </td>

                    <td class="text-center px-4">
                        <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2">
                            {{ $version->sections->sum(fn($f) => $f->lessons->count()) }}
                        </span>
                    </td>

                    <td class="text-center px-4">
                        <span class="badge {{ $version->statusBadgeClass() }} px-3 py-2 rounded-pill">
                            {{ $version->statusLabel() }}
                        </span>
                    </td>

                    {{-- زر التفعيل / التعطيل --}}
                    <td class="text-center px-4">
                        <form action="{{ route('admin.courses.toggle-status', $course) }}"
                              method="POST"
                              class="d-inline"
                              onsubmit="return confirm('{{ $course->is_active ? 'هل تريد تعطيل هذا الكورس مؤقتاً؟' : 'هل تريد إعادة تفعيل هذا الكورس؟' }}')">
                            @csrf
                            @if($course->is_active)
                                <button type="submit" class="btn btn-sm btn-outline-warning" title="تعطيل مؤقت">
                                    <i class="fas fa-pause-circle"></i>
                                </button>
                            @else
                                <button type="submit" class="btn btn-sm btn-outline-success" title="إعادة التفعيل">
                                    <i class="fas fa-play-circle"></i>
                                </button>
                            @endif
                        </form>
                    </td>

                    <td class="text-center px-4">
                        <a href="{{ route('admin.courses.show', $course) }}"
                           class="btn btn-sm btn-primary shadow-sm">
                            <i class="fas fa-eye me-1"></i> عرض
                        </a>
                    </td>
                </tr>
                @endif
                @empty
                <tr>
                    <td colspan="9" class="text-center py-5 text-muted">
                        <div class="d-flex flex-column align-items-center">
                            <i class="fas fa-book-open fs-1 mb-3 opacity-25"></i>
                            <p class="mb-0">لا توجد كورسات بعد</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($courses->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $courses->links() }}
        </div>
    @endif
</div>

@endsection
