@extends('admin.layouts.dashboard')

@section('title', 'أرباح المنصة - لوحة الأدمن')
@section('page-title', 'أرباح المنصة')

@section('content')

@include('admin.earnings._nav')

{{-- Alerts --}}
@if (session('success'))
  <div class="alert alert-success rounded-3 mb-4 d-flex align-items-center shadow-sm">
    <i class="fas fa-check-circle me-2 fs-5"></i> {{ session('success') }}
  </div>
@endif

{{-- Stats Cards --}}
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
      <div class="card-body p-4 text-center position-relative">
        <div class="position-absolute top-0 start-0 w-100" style="height:4px;background:linear-gradient(90deg,#10b981,#059669);"></div>
        <div class="rounded-circle bg-success bg-opacity-10 mx-auto d-flex align-items-center justify-content-center mb-3" style="width:56px;height:56px;">
          <i class="fas fa-building-columns fs-4 text-success"></i>
        </div>
        <div class="text-success fs-2 fw-bold">{{ number_format($totalPlatformEarnings, 2) }} $</div>
        <div class="text-muted small fw-semibold mt-1">أرباح المنصة (30%)</div>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
      <div class="card-body p-4 text-center position-relative">
        <div class="position-absolute top-0 start-0 w-100" style="height:4px;background:linear-gradient(90deg,#3b82f6,#2563eb);"></div>
        <div class="rounded-circle bg-primary bg-opacity-10 mx-auto d-flex align-items-center justify-content-center mb-3" style="width:56px;height:56px;">
          <i class="fas fa-coins fs-4 text-primary"></i>
        </div>
        <div class="text-primary fs-2 fw-bold">{{ number_format($totalRevenue, 2) }} $</div>
        <div class="text-muted small fw-semibold mt-1">إجمالي الإيرادات</div>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
      <div class="card-body p-4 text-center position-relative">
        <div class="position-absolute top-0 start-0 w-100" style="height:4px;background:linear-gradient(90deg,#8b5cf6,#7c3aed);"></div>
        <div class="rounded-circle bg-purple bg-opacity-10 mx-auto d-flex align-items-center justify-content-center mb-3" style="width:56px;height:56px;background:rgba(139,92,246,0.1);">
          <i class="fas fa-shopping-cart fs-4" style="color:#8b5cf6;"></i>
        </div>
        <div class="fs-2 fw-bold" style="color:#8b5cf6;">{{ $totalSales }}</div>
        <div class="text-muted small fw-semibold mt-1">عدد المبيعات</div>
      </div>
    </div>
  </div>
</div>

{{-- Course Sales Advanced Filter & Table --}}
<div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
  <div class="card-header bg-white border-bottom py-3 px-4">
    <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-shopping-bag me-2 text-primary"></i>سجل مبيعات الكورسات</h6>
  </div>
  
  {{-- Filter Form --}}
  <div class="bg-light p-3 border-bottom">
    <form method="GET" action="{{ route('admin.earnings.platform') }}" class="row g-2 align-items-center">
      <div class="col-md-5">
        <div class="input-group input-group-sm">
          <span class="input-group-text bg-white border-end-0"><i class="fas fa-search text-muted"></i></span>
          <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="ابحث باسم الكورس، المدرب، أو الطالب..." value="{{ request('search') }}">
        </div>
      </div>
      <div class="col-md-4">
        <select name="category_id" class="form-select form-select-sm">
          <option value="">جميع التصنيفات</option>
          @foreach($categories as $category)
            <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3 flex-grow-1"><i class="fas fa-filter me-1"></i> فلترة</button>
        @if(request()->hasAny(['search', 'category_id']))
          <a href="{{ route('admin.earnings.platform') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3" title="إلغاء الفلتر"><i class="fas fa-times"></i></a>
        @endif
      </div>
    </form>
  </div>

  {{-- Sales Table --}}
  <div class="card-body p-0">
    @if ($allSales->isEmpty())
      <div class="text-center py-5">
        <i class="fas fa-box-open fa-3x text-muted opacity-50 mb-3 d-block"></i>
        <h6 class="text-muted">لا توجد مبيعات مطابقة لبحثك</h6>
      </div>
    @else
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th class="py-3 px-4">تفاصيل الكورس</th>
              <th class="py-3">المدرب</th>
              <th class="py-3">الطالب</th>
              <th class="py-3 text-center">المبلغ الكلي</th>
              <th class="py-3 text-center">أرباح المنصة</th>
              <th class="py-3">تاريخ البيع</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($allSales as $sale)
            <tr>
              <td class="px-4">
                <div class="fw-bold text-dark">{{ $sale->course->currentVersion->title ?? 'كورس #' . $sale->course_id }}</div>
                <span class="badge bg-secondary bg-opacity-10 text-secondary border mt-1 small" style="font-size: 0.75rem;">
                  {{ $sale->course->category->name ?? 'بدون تصنيف' }}
                </span>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <img src="{{ $sale->instructor->profile_picture ? asset('storage/'.$sale->instructor->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($sale->instructor->full_name ?? 'U').'&size=32' }}" class="rounded-circle me-2" width="32" height="32" style="object-fit:cover;">
                  <span class="fw-semibold small">{{ $sale->instructor->full_name ?? '—' }}</span>
                </div>
              </td>
              <td>
                <div class="d-flex align-items-center">
                  <span class="fw-semibold small text-muted"><i class="fas fa-user-graduate me-1 opacity-50"></i> {{ $sale->student->full_name ?? '—' }}</span>
                </div>
              </td>
              <td class="text-center fw-bold">{{ number_format($sale->amount, 2) }} $</td>
              <td class="text-center fw-bold text-success">+{{ number_format($sale->platform_share, 2) }} $</td>
              <td class="text-muted small">{{ $sale->sale_date->format('Y-m-d H:i') }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @if ($allSales->hasPages())
        <div class="px-4 py-3 border-top bg-light">
          {{ $allSales->links() }}
        </div>
      @endif
    @endif
  </div>
</div>

{{-- Monthly Earnings Table --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
  <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
    <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-chart-bar me-2 text-primary"></i>الأرباح الشهرية</h6>
  </div>
  <div class="card-body p-0">
    @if ($monthlyEarnings->isEmpty())
      <div class="text-center py-5">
        <i class="fas fa-chart-area fa-3x text-muted opacity-50 mb-3 d-block"></i>
        <h6 class="text-muted">لا توجد بيانات أرباح حتى الآن</h6>
      </div>
    @else
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-dark">
            <tr>
              <th class="py-3 px-4">الشهر</th>
              <th class="py-3">إجمالي الإيرادات</th>
              <th class="py-3">حصة المنصة</th>
              <th class="py-3">حصة المدربين</th>
              <th class="py-3 text-center">عدد المبيعات</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($monthlyEarnings as $month)
            <tr>
              <td class="px-4 fw-semibold">{{ $month->month }}</td>
              <td class="fw-bold text-primary">{{ number_format($month->revenue_total, 2) }} $</td>
              <td class="fw-bold text-success">{{ number_format($month->platform_total, 2) }} $</td>
              <td class="fw-bold text-info">{{ number_format($month->instructor_total, 2) }} $</td>
              <td class="text-center">
                <span class="badge bg-secondary rounded-pill px-3">{{ $month->sales_count }}</span>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
</div>

@endsection
