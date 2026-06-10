@extends('admin.layouts.dashboard')

@section('title', 'طلبات تسجيل المدربين')
@section('page-title', 'مراجعة طلبات المدربين الجدد')

@section('content')
<style>
    .table-modern th {
        background-color: #f8fafc;
        color: #475569;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        padding: 1rem;
        border-bottom: 2px solid #e2e8f0;
    }
    .table-modern td {
        vertical-align: middle;
        padding: 1rem;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
        line-height: 1.6;
    }
    .avatar { width: 50px; height: 50px; object-fit: cover; border-radius: 50%; border: 2px solid #e2e8f0; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <a href="{{ route('admin.instructors.index') }}" class="btn btn-light border text-primary rounded-pill px-4">
        <i class="fas fa-arrow-right ms-2"></i> عودة لجميع المدربين
    </a>
    <span class="badge bg-warning text-dark px-3 py-2 fs-6 rounded-pill">
        <i class="fas fa-clock ms-1"></i> بانتظار المراجعة ({{ $pendingInstructors->count() }})
    </span>
</div>

@if(session('success'))
    <div class="alert alert-success fw-bold"><i class="fas fa-check-circle ms-2"></i>{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger fw-bold"><i class="fas fa-times-circle ms-2"></i>{{ session('error') }}</div>
@endif

<div class="card shadow-sm border-0 rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern w-100 mb-0">
            <thead>
                <tr>
                    <th class="ps-4">المدرب</th>
                    <th>البريد الإلكتروني</th>
                    <th style="width: 35%;">بيانات وخبرات المدرب</th>
                    <th class="text-center">المرفقات</th>
                    <th class="text-center">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                @forelse($pendingInstructors as $instructor)
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center">
                            <img src="{{ $instructor->profile_picture ? asset('storage/'.$instructor->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($instructor->full_name) }}" class="avatar ms-3 shadow-sm">
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">{{ $instructor->full_name }}</h6>
                                <small class="text-muted">سجل منذ {{ $instructor->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="text-secondary fw-bold">{{ $instructor->email }}</span>
                        <div class="small text-muted mt-1"><i class="fas fa-phone ms-1"></i> {{ $instructor->phone ?? 'لا يوجد رقم' }}</div>
                    </td>
                    <td>
                        @if($instructor->instructor)
                            <div class="small text-truncate text-muted d-block" style="max-width: 300px; margin-bottom: 5px;">
                                <strong class="text-dark">النبذة:</strong> {{ $instructor->instructor->bio ?? 'لا يوجد' }}
                            </div>
                            <div class="small text-truncate text-muted d-block" style="max-width: 300px;">
                                <strong class="text-dark">الشهادات:</strong> {{ $instructor->instructor->certificates ?? 'لا يوجد' }}
                            </div>
                        @else
                            <span class="badge bg-light text-warning border px-3 py-2">لم يكمل بيانات السيرة الذاتية بعد</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($instructor->instructor && $instructor->instructor->cv)
                            <a href="{{ asset('storage/'.$instructor->instructor->cv) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                <i class="fas fa-file-pdf ms-1"></i> عرض السيرة الذاتية
                            </a>
                        @else
                            <span class="text-muted small"><i class="fas fa-times opacity-50 ms-1"></i> لا توجد مرفقات</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">
                            <!-- Approve -->
                            <form action="{{ route('admin.instructors.approve', $instructor->id) }}" method="POST" onsubmit="return confirm('تأكيد الموافقة على هذا المدرب وتفعيل حسابه؟');">
                                @csrf
                                <button type="submit" class="btn btn-success text-white fw-bold px-3 py-2 rounded-pill shadow-sm">
                                    <i class="fas fa-check ms-1"></i> قبول
                                </button>
                            </form>
                            <!-- Reject -->
                            <form action="{{ route('admin.instructors.reject', $instructor->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من رغبتك برفض تسجيل هذا المدرب؟');">
                                @csrf
                                <button type="submit" class="btn btn-danger text-white fw-bold px-3 py-2 rounded-pill shadow-sm">
                                    <i class="fas fa-times ms-1"></i> رفض
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <i class="fas fa-user-check fa-4x text-success bg-success bg-opacity-10 p-4 rounded-circle mb-4"></i>
                        <h5 class="text-dark fw-bold mb-2">الأمور ممتازة!</h5>
                        <p class="text-muted mb-0">لا توجد طلبات مدربين بانتظار الموافقة حالياً.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
