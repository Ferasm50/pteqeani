@extends('admin.layouts.dashboard')

@section('title', 'إدارة المدربين')
@section('page-title', 'نظام إدارة المدربين')

@section('content')
<style>
    .kpi-card {
        border: none;
        border-radius: 12px;
        transition: transform 0.2s ease;
    }
    .kpi-card:hover { transform: translateY(-3px); }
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
    }
    .status-badge {
        font-size: 0.8rem;
        padding: 0.4rem 0.6rem;
        border-radius: 6px;
        font-weight: 600;
    }
    .avatar { width: 45px; height: 45px; object-fit: cover; border-radius: 10px; }
</style>

<!-- 1. KPIs -->
<div class="row g-4 mb-4">
    <div class="col-12 col-md-3">
        <div class="card kpi-card shadow-sm bg-white">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted mb-1 fw-bold">إجمالي المدربين</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $stats['total'] }}</h3>
                </div>
                <div class="rounded p-3 bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-users fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-3">
        <div class="card kpi-card shadow-sm bg-white">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted mb-1 fw-bold">النشطين</h6>
                    <h3 class="fw-bold mb-0 text-success">{{ $stats['active'] }}</h3>
                </div>
                <div class="rounded p-3 bg-success bg-opacity-10 text-success">
                    <i class="fas fa-user-check fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-3">
        <a href="{{ route('admin.instructors.pending') }}" class="text-decoration-none">
            <div class="card kpi-card shadow-sm bg-white" style="{{ $stats['pending'] > 0 ? 'border: 2px solid #f59e0b;' : '' }}">
                <div class="card-body p-4 d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1 fw-bold">طلبات جديدة</h6>
                        <h3 class="fw-bold mb-0 text-warning">{{ $stats['pending'] }}</h3>
                    </div>
                    <div class="rounded p-3 bg-warning bg-opacity-10 text-warning">
                        <i class="fas fa-clock fs-4"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-12 col-md-3">
        <div class="card kpi-card shadow-sm bg-white">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted mb-1 fw-bold">المرفوضين</h6>
                    <h3 class="fw-bold mb-0 text-danger">{{ $stats['rejected'] }}</h3>
                </div>
                <div class="rounded p-3 bg-danger bg-opacity-10 text-danger">
                    <i class="fas fa-user-times fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. Filters & Search -->
<div class="card shadow-sm border-0 mb-4 rounded-4">
    <div class="card-body p-4">
        <form action="{{ route('admin.instructors.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label text-muted fw-bold">البحث بالاسم أو البريد</label>
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control" placeholder="اكتب للبحث..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label text-muted fw-bold">تصفية حسب الحالة</label>
                <select name="status" class="form-select">
                    <option value="">جميع الحالات</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>نشط</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>قيد المراجعة</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>مرفوض</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary px-4"><i class="fas fa-filter ms-1"></i> تصفية</button>
                <a href="{{ route('admin.instructors.index') }}" class="btn btn-light border px-4 ms-2"><i class="fas fa-sync-alt"></i></a>
            </div>
            <div class="col-md-2 text-end">
                <a href="{{ route('admin.instructors.pending') }}" class="btn btn-warning fw-bold text-dark w-100">
                    <i class="fas fa-user-plus ms-1"></i> مراجعة الطلبات
                </a>
            </div>
        </form>
    </div>
</div>

<!-- 3. Instructors Table -->
<div class="card shadow-sm border-0 rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-modern w-100 mb-0 table-hover">
            <thead>
                <tr>
                    <th>المدرب</th>
                    <th>البريد الإلكتروني</th>
                    <th class="text-center">الكورسات</th>
                    <th class="text-center">المبيعات</th>
                    <th class="text-center">إجمالي الأرباح</th>
                    <th class="text-center">الحالة</th>
                    <th class="text-end">الإجراءات</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                @forelse($instructors as $instructor)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <img src="{{ $instructor->profile_picture ? asset('storage/'.$instructor->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($instructor->full_name) }}" class="avatar ms-3 shadow-sm">
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">{{ $instructor->full_name }}</h6>
                                <small class="text-muted">انضم {{ $instructor->created_at->format('Y-m-d') }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="text-secondary"><i class="far fa-envelope ms-1"></i>{{ $instructor->email }}</span>
                    </td>
                    <td class="text-center fw-bold">
                        <span class="badge bg-light text-dark border px-3 py-2 fs-6">{{ $instructor->published_courses_count }}</span>
                    </td>
                    <td class="text-center fw-bold">
                        <span class="badge bg-light text-dark border px-3 py-2 fs-6">{{ $instructor->total_sales_count }}</span>
                    </td>
                    <td class="text-center fw-bold text-success fs-6">
                        ${{ number_format($instructor->total_earnings, 2) }}
                    </td>
                    <td class="text-center">
                        @if($instructor->status == 'active')
                            <span class="status-badge bg-success bg-opacity-10 text-success"><i class="fas fa-check-circle ms-1"></i> نشط</span>
                        @elseif($instructor->status == 'pending')
                            <span class="status-badge bg-warning bg-opacity-10 text-warning"><i class="fas fa-clock ms-1"></i> قيد المراجعة</span>
                        @else
                            <span class="status-badge bg-danger bg-opacity-10 text-danger"><i class="fas fa-times-circle ms-1"></i> مرفوض</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <div class="btn-group">
                            <a href="{{ route('admin.instructors.show', $instructor->id) }}" class="btn btn-sm btn-light border text-primary" title="عرض التفاصيل">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.wallet.show', $instructor->instructor->id ?? 0) }}" class="btn btn-sm btn-light border text-success" title="المحفظة">
                                <i class="fas fa-wallet"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5">
                        <i class="fas fa-users-slash fa-3x text-muted opacity-25 mb-3 d-block"></i>
                        <h5 class="text-muted">لا يوجد مدربين يطابقون بحثك</h5>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($instructors->hasPages())
    <div class="card-footer bg-white border-top p-3 d-flex justify-content-center">
        {{ $instructors->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

@endsection
