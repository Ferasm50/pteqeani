@extends('admin.layouts.dashboard')

@section('title', 'تفاصيل المدرب')
@section('page-title', 'ملف المدرب')

@section('content')
<style>
    .profile-header {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 16px;
        color: white;
        position: relative;
        overflow: hidden;
    }
    .profile-header::after {
        content: '';
        position: absolute;
        top: 0; right: 0; bottom: 0; left: 0;
        background: url('https://www.transparenttextures.com/patterns/cubes.png');
        opacity: 0.1;
        pointer-events: none;
    }
    .profile-avatar {
        width: 120px;
        height: 120px;
        object-fit: cover;
        border: 4px solid white;
        border-radius: 20px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }
    .kpi-card {
        border-radius: 14px;
        border: none;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
        transition: transform 0.2s;
    }
    .kpi-card:hover { transform: translateY(-3px); }
    .table-modern th { background-color: #f8fafc; color: #475569; text-transform: uppercase; font-size: 0.85rem; padding: 1rem; }
    .table-modern td { vertical-align: middle; padding: 1rem; border-bottom: 1px solid #f1f5f9; }
</style>

<div class="mb-3">
    <a href="{{ route('admin.instructors.index') }}" class="btn btn-light border text-primary rounded-pill px-4">
        <i class="fas fa-arrow-right ms-2"></i> عودة للمدربين
    </a>
</div>

<!-- Section 1: Profile Header -->
<div class="profile-header p-5 mb-4 shadow-sm">
    <div class="row align-items-center position-relative" style="z-index: 1;">
        <div class="col-md-auto text-center text-md-start mb-4 mb-md-0">
            <img src="{{ $instructor->profile_picture ? asset('storage/'.$instructor->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($instructor->full_name).'&background=3b82f6&color=fff' }}" class="profile-avatar">
        </div>
        <div class="col-md">
            <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-3 mb-2">
                <h3 class="fw-bold mb-0">{{ $instructor->full_name }}</h3>
                @if($instructor->status == 'active')
                    <span class="badge bg-success px-3 py-2 rounded-pill fs-6"><i class="fas fa-check-circle ms-1"></i> نشط</span>
                @elseif($instructor->status == 'pending')
                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fs-6"><i class="fas fa-clock ms-1"></i> بانتظار الموافقة</span>
                @else
                    <span class="badge bg-danger px-3 py-2 rounded-pill fs-6"><i class="fas fa-times-circle ms-1"></i> مرفوض</span>
                @endif
            </div>
            
            <p class="text-white-50 mb-3 fs-5"><i class="fas fa-envelope ms-2"></i>{{ $instructor->email }}</p>
            
            <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-md-start">
                <div class="bg-white bg-opacity-10 rounded px-4 py-2">
                    <small class="d-block text-white-50">تاريخ الانضمام</small>
                    <span class="fw-bold">{{ $instructor->created_at->format('M d, Y') }}</span>
                </div>
                <div class="bg-white bg-opacity-10 rounded px-4 py-2">
                    <small class="d-block text-white-50">رقم الهاتف</small>
                    <span class="fw-bold">{{ $instructor->phone ?? 'غير متوفر' }}</span>
                </div>
            </div>
        </div>
        <div class="col-md-auto mt-4 mt-md-0 text-center text-md-end">
            <a href="{{ route('admin.wallet.show', $instructor->instructor->id ?? 0) }}" class="btn btn-warning fw-bold px-4 py-2 rounded-pill shadow-sm mb-2 w-100">
                <i class="fas fa-wallet ms-2"></i> الذهاب للمحفظة
            </a>
            <br>
            @if($instructor->status == 'active')
                <form action="{{ route('admin.instructors.reject', $instructor->id) }}" method="POST" class="d-inline">
                    @csrf
                    <button class="btn btn-outline-light rounded-pill px-4 py-2 w-100" onclick="return confirm('هل أنت متأكد من رغبتك في توقيف هذا الحساب؟')">
                        <i class="fas fa-ban ms-2"></i> تعطيل الحساب
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>

<!-- Section 2: KPIs -->
<div class="row g-4 mb-4">
    <!-- Courses -->
    <div class="col-12 col-md-3">
        <div class="card kpi-card">
            <div class="card-body p-4 text-center">
                <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex p-3 mb-3 text-primary mx-auto">
                    <i class="fas fa-layer-group fs-3"></i>
                </div>
                <h6 class="text-muted fw-bold">الكورسات المنشورة</h6>
                <h3 class="fw-bold text-dark mb-0">{{ $publishedCoursesCount }} <span class="text-muted fs-6">/ {{ $coursesCount }} كلي</span></h3>
            </div>
        </div>
    </div>
    
    <!-- Sales -->
    <div class="col-12 col-md-3">
        <div class="card kpi-card">
            <div class="card-body p-4 text-center">
                <div class="rounded-circle bg-success bg-opacity-10 d-inline-flex p-3 mb-3 text-success mx-auto">
                    <i class="fas fa-shopping-cart fs-3"></i>
                </div>
                <h6 class="text-muted fw-bold">إجمالي المبيعات</h6>
                <h3 class="fw-bold text-dark mb-0">{{ $salesCount }} <span class="fs-6 text-muted">كورس مباع</span></h3>
            </div>
        </div>
    </div>

    <!-- Earnings -->
    <div class="col-12 col-md-3">
        <div class="card kpi-card">
            <div class="card-body p-4 text-center">
                <div class="rounded-circle bg-warning bg-opacity-10 d-inline-flex p-3 mb-3 text-warning mx-auto">
                    <i class="fas fa-money-bill-wave fs-3"></i>
                </div>
                <h6 class="text-muted fw-bold">إجمالي أرباح المدرب</h6>
                <h3 class="fw-bold text-dark mb-0">${{ number_format($instructor->instructor?->balance?->total_earnings ?? 0, 2) }}</h3>
            </div>
        </div>
    </div>

    <!-- Available Balance -->
    <div class="col-12 col-md-3">
        <div class="card kpi-card" style="border: 2px solid #10b981;">
            <div class="card-body p-4 text-center">
                <div class="rounded-circle bg-info bg-opacity-10 d-inline-flex p-3 mb-3 text-info mx-auto">
                    <i class="fas fa-piggy-bank fs-3"></i>
                </div>
                <h6 class="text-muted fw-bold">الرصيد المتاح للتحويل</h6>
                <h3 class="fw-bold text-success mb-0">${{ number_format($instructor->instructor?->balance?->available_balance ?? 0, 2) }}</h3>
            </div>
        </div>
    </div>
</div>

<!-- Section 3: Additional Basic Info -->
@if($instructor->instructor)
<div class="card shadow-sm border-0 rounded-4 mb-4">
    <div class="card-header bg-white border-bottom p-4">
        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-info-circle text-primary ms-2"></i> السيرة الذاتية ومعلومات المدرب</h5>
    </div>
    <div class="card-body p-4">
        <div class="row">
            <div class="col-md-8">
                <h6 class="text-muted fw-bold">النبذة التعريفية (Bio)</h6>
                <p class="mb-4 bg-light p-3 rounded text-dark lh-lg" style="min-height: 80px;">{{ $instructor->instructor->bio ?? 'لم يقم المدرب بإضافة نبذة تعريفية.' }}</p>
                
                <h6 class="text-muted fw-bold">الشهادات والخبرات</h6>
                <p class="mb-0">{{ $instructor->instructor->certificates ?? 'غير متوفر' }}</p>
            </div>
            <div class="col-md-4">
                <h6 class="text-muted fw-bold mb-3">المرفقات</h6>
                @if($instructor->instructor->cv)
                    <a href="{{ asset('storage/'.$instructor->instructor->cv) }}" target="_blank" class="btn btn-outline-primary w-100 py-3 rounded-3 mb-2 d-flex align-items-center justify-content-center flex-column">
                        <i class="fas fa-file-pdf fs-2 mb-2"></i>
                        <span>عرض السيرة الذاتية (CV)</span>
                    </a>
                @else
                    <div class="bg-light rounded p-4 text-center text-muted">
                        <i class="fas fa-file-excel fs-3 opacity-50 mb-2"></i>
                        <p class="mb-0 small">لا يوجد ملف CV مرفق</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endif

<!-- Section 4: Instructor's Courses -->
<div class="card shadow-sm border-0 rounded-4">
    <div class="card-header bg-white border-bottom p-4 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0 text-dark"><i class="fas fa-play-circle text-danger ms-2"></i> الكورسات التي أنشأها</h5>
        <span class="badge bg-secondary rounded-pill px-3 py-2 fs-6">{{ $coursesCount }} كورسات</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern w-100 mb-0 table-hover">
                <thead>
                    <tr>
                        <th class="ps-4">اسم الكورس</th>
                        <th class="text-center">السعر</th>
                        <th class="text-center">عدد الطلاب (المبيعات)</th>
                        <th class="text-start">أرباح المدرب من الكورس</th>
                        <th class="text-center">الحالة</th>
                        <th class="text-end pe-4">الإجراءات</th>
                    </tr>
                </thead>
                <tbody class="bg-white">
                    @forelse($courses as $course)
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-book text-muted opacity-50 ms-3 fs-3"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $course->currentVersion?->title ?? 'كورس جديد بدون اسم' }}</h6>
                                    @if($course->is_published && $course->is_active)
                                        <small class="text-success fw-bold"><i class="fas fa-globe"></i> منشور ومتاح للطلاب</small>
                                    @else
                                        <small class="text-warning text-dark"><i class="fas fa-lock"></i> غير متاح حالياً</small>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="text-center fw-bold text-dark">
                            ${{ number_format($course->currentVersion?->price ?? 0, 2) }}
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border px-3 py-2 fs-6">{{ $course->students_count }} طلاب</span>
                        </td>
                        <td class="text-start text-success fw-bold fs-6">
                            ${{ number_format($course->total_earnings, 2) }}
                        </td>
                        <td class="text-center">
                            @if($course->versions_count > 0 && optional($course->versions->sortByDesc('version_number')->first())->status == 'pending_review')
                                <span class="badge bg-warning text-dark rounded-pill">قيد مراجعة الأدمن</span>
                            @elseif($course->is_published && $course->is_active)
                                <span class="badge bg-success rounded-pill">معتمد ومفعل</span>
                            @else
                                <span class="badge bg-secondary rounded-pill">مسودة / معطل</span>
                            @endif
                        </td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.courses.show', $course->id) }}" class="btn btn-sm btn-light border text-primary" title="عرض تفاصيل الكورس">
                                <i class="fas fa-eye ms-1"></i> عرض
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <i class="fas fa-box-open fa-3x text-muted opacity-25 mb-3 d-block"></i>
                            <h6 class="text-muted">لم يقم هذا المدرب بإنشاء أي كورسات بعد.</h6>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
