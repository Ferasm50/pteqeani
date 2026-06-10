@extends('admin.layouts.dashboard')

@section('title', 'محفظة المدرب - لوحة الأدمن')
@section('page-title', 'محفظة المدرب: ' . $instructor->user->full_name)

@section('content')

{{-- Alerts --}}
@if (session('success'))
  <div class="alert alert-success rounded-3 mb-4 d-flex align-items-center shadow-sm">
    <i class="fas fa-check-circle me-2 fs-5"></i> {{ session('success') }}
  </div>
@endif
@if (session('error'))
  <div class="alert alert-danger rounded-3 mb-4 d-flex align-items-center shadow-sm">
    <i class="fas fa-exclamation-triangle me-2 fs-5"></i> {{ session('error') }}
  </div>
@endif

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="{{ route('admin.earnings.instructors') }}">أرباح المدربين</a></li>
    <li class="breadcrumb-item active">{{ $instructor->user->full_name }}</li>
  </ol>
</nav>

{{-- Stats Cards --}}
<div class="row g-3 mb-4">
  <div class="col-md-3">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
      <div class="card-body p-4 text-center position-relative">
        <div class="position-absolute top-0 start-0 w-100" style="height:4px;background:linear-gradient(90deg,#3b82f6,#2563eb);"></div>
        <i class="fas fa-wallet fs-3 text-primary mb-2"></i>
        <div class="d-flex align-items-center justify-content-center gap-2">
          <span class="text-primary fs-3 fw-bold balance-hidden" data-value="{{ number_format($balance->available_balance, 2) }} $">****</span>
          <button class="btn btn-sm p-0 toggle-balance-btn" style="border:none;background:none;">
            <i class="fas fa-eye text-muted fs-5"></i>
          </button>
        </div>
        <div class="text-muted small fw-semibold mt-1">الرصيد المتاح</div>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
      <div class="card-body p-4 text-center position-relative">
        <div class="position-absolute top-0 start-0 w-100" style="height:4px;background:linear-gradient(90deg,#10b981,#059669);"></div>
        <i class="fas fa-chart-line fs-3 text-success mb-2"></i>
        <div class="text-success fs-3 fw-bold">{{ number_format($balance->total_earnings, 2) }} $</div>
        <div class="text-muted small fw-semibold mt-1">إجمالي الأرباح</div>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
      <div class="card-body p-4 text-center position-relative">
        <div class="position-absolute top-0 start-0 w-100" style="height:4px;background:linear-gradient(90deg,#ef4444,#dc2626);"></div>
        <i class="fas fa-money-bill-transfer fs-3 text-danger mb-2"></i>
        <div class="text-danger fs-3 fw-bold">{{ number_format($balance->withdrawn_amount, 2) }} $</div>
        <div class="text-muted small fw-semibold mt-1">تم سحبه</div>
      </div>
    </div>
  </div>

  <div class="col-md-3">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
      <div class="card-body p-4 text-center position-relative">
        <div class="position-absolute top-0 start-0 w-100" style="height:4px;background:linear-gradient(90deg,#8b5cf6,#7c3aed);"></div>
        <i class="fas fa-shopping-cart fs-3" style="color:#8b5cf6;"></i>
        <div class="fs-3 fw-bold mt-1" style="color:#8b5cf6;">{{ $salesCount }}</div>
        <div class="text-muted small fw-semibold mt-1">عدد المبيعات</div>
      </div>
    </div>
  </div>
</div>

{{-- Action Button --}}
<div class="mb-4">
  <a href="{{ route('admin.wallet.payout', $instructor->id) }}"
     class="btn btn-success rounded-pill px-4 py-2 fw-bold shadow-sm {{ $balance->available_balance <= 0 ? 'disabled' : '' }}">
    <i class="fas fa-paper-plane me-2"></i> إرسال أرباح
  </a>
</div>

{{-- Tabs --}}
<ul class="nav nav-tabs mb-0" id="walletTabs">
  <li class="nav-item">
    <button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-sales">
      <i class="fas fa-shopping-bag me-1"></i> المبيعات
    </button>
  </li>
  <li class="nav-item">
    <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-transactions">
      <i class="fas fa-exchange-alt me-1"></i> سجل العمليات
    </button>
  </li>
  <li class="nav-item">
    <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-payouts">
      <i class="fas fa-paper-plane me-1"></i> التحويلات
    </button>
  </li>
</ul>

<div class="tab-content">
  {{-- Sales Tab --}}
  <div class="tab-pane fade show active" id="tab-sales">
    <div class="card border-0 shadow-sm rounded-bottom-4 rounded-top-0 overflow-hidden">
      <div class="card-body p-0">
        @if ($sales->isEmpty())
          <div class="text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted opacity-50 mb-3 d-block"></i>
            <h6 class="text-muted">لا توجد مبيعات</h6>
          </div>
        @else
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th class="py-3 px-4">الكورس</th>
                  <th class="py-3">السعر</th>
                  <th class="py-3">حصة المدرب</th>
                  <th class="py-3">حصة المنصة</th>
                  <th class="py-3">التاريخ</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($sales as $sale)
                <tr>
                  <td class="px-4 fw-semibold">{{ $sale->course->currentVersion->title ?? 'كورس #'.$sale->course_id }}</td>
                  <td class="fw-bold">{{ number_format($sale->amount, 2) }} $</td>
                  <td class="fw-bold text-success">{{ number_format($sale->instructor_share, 2) }} $</td>
                  <td class="fw-bold text-info">{{ number_format($sale->platform_share, 2) }} $</td>
                  <td class="text-muted small">{{ $sale->sale_date->format('Y-m-d') }}</td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          @if ($sales->hasPages())
            <div class="px-4 py-3 border-top">{{ $sales->links() }}</div>
          @endif
        @endif
      </div>
    </div>
  </div>

  {{-- Transactions Tab --}}
  <div class="tab-pane fade" id="tab-transactions">
    <div class="card border-0 shadow-sm rounded-bottom-4 rounded-top-0 overflow-hidden">
      <div class="card-body p-0">
        @if ($transactions->isEmpty())
          <div class="text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted opacity-50 mb-3 d-block"></i>
            <h6 class="text-muted">لا توجد عمليات</h6>
          </div>
        @else
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th class="py-3 px-4">نوع العملية</th>
                  <th class="py-3">المبلغ</th>
                  <th class="py-3">الرصيد قبل</th>
                  <th class="py-3">الرصيد بعد</th>
                  <th class="py-3">الوصف</th>
                  <th class="py-3">التاريخ</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($transactions as $tx)
                <tr>
                  <td class="px-4">
                    <span class="badge {{ $tx->typeBadgeClass() }} rounded-pill px-3">{{ $tx->typeLabel() }}</span>
                  </td>
                  <td class="fw-bold {{ $tx->type === 'sale' ? 'text-success' : 'text-danger' }}">
                    {{ $tx->type === 'sale' ? '+' : '-' }}{{ number_format($tx->amount, 2) }} $
                  </td>
                  <td class="text-muted">{{ number_format($tx->balance_before, 2) }} $</td>
                  <td class="fw-semibold">{{ number_format($tx->balance_after, 2) }} $</td>
                  <td class="small text-muted" style="max-width:200px;">{{ $tx->description }}</td>
                  <td class="text-muted small">{{ $tx->created_at->format('Y-m-d H:i') }}</td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          @if ($transactions->hasPages())
            <div class="px-4 py-3 border-top">{{ $transactions->links() }}</div>
          @endif
        @endif
      </div>
    </div>
  </div>

  {{-- Payouts Tab --}}
  <div class="tab-pane fade" id="tab-payouts">
    <div class="card border-0 shadow-sm rounded-bottom-4 rounded-top-0 overflow-hidden">
      <div class="card-body p-0">
        @if ($payouts->isEmpty())
          <div class="text-center py-5">
            <i class="fas fa-inbox fa-3x text-muted opacity-50 mb-3 d-block"></i>
            <h6 class="text-muted">لا توجد تحويلات</h6>
          </div>
        @else
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th class="py-3 px-4">المبلغ</th>
                  <th class="py-3">رقم التحويل</th>
                  <th class="py-3">الإيصال</th>
                  <th class="py-3">ملاحظات</th>
                  <th class="py-3">بواسطة</th>
                  <th class="py-3">التاريخ</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($payouts as $payout)
                <tr>
                  <td class="px-4 fw-bold text-danger">{{ number_format($payout->amount, 2) }} $</td>
                  <td class="font-monospace small">{{ $payout->transfer_number }}</td>
                  <td>
                    @if ($payout->transfer_image)
                      <a href="{{ asset('storage/'.$payout->transfer_image) }}" target="_blank" class="btn btn-sm btn-outline-info rounded-pill px-2">
                        <i class="fas fa-image"></i>
                      </a>
                    @else
                      <span class="text-muted">—</span>
                    @endif
                  </td>
                  <td class="small text-muted">{{ $payout->notes ?? '—' }}</td>
                  <td class="small fw-semibold">{{ $payout->admin->full_name ?? '—' }}</td>
                  <td class="text-muted small">{{ $payout->created_at->format('Y-m-d H:i') }}</td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          @if ($payouts->hasPages())
            <div class="px-4 py-3 border-top">{{ $payouts->links() }}</div>
          @endif
        @endif
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
// إخفاء/إظهار الرصيد
document.querySelectorAll('.toggle-balance-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const span = this.previousElementSibling;
        const icon = this.querySelector('i');
        const realValue = span.dataset.value;

        if (span.textContent === '****') {
            span.textContent = realValue;
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            span.textContent = '****';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    });
});
</script>
@endpush
