@extends('instructor.layouts.dashboard')

@section('title', 'المحفظة - لوحة المدرب')
@section('page-title', 'المحفظة')

@push('styles')
<style>
    .balance-card {
        transition: transform 0.2s;
    }
    .balance-card:hover {
        transform: translateY(-2px);
    }
    .tab-content > .tab-pane {
        animation: fadeIn 0.3s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(8px); }
        to   { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush

@section('content')

{{-- Stats Cards --}}
<div class="row g-3 mb-4">
  {{-- الرصيد المتاح --}}
  <div class="col-md-3 col-6">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden balance-card">
      <div class="card-body p-4 text-center position-relative">
        <div class="position-absolute top-0 start-0 w-100" style="height:4px;background:linear-gradient(90deg,#3b82f6,#2563eb);"></div>
        <div class="rounded-circle bg-primary bg-opacity-10 mx-auto d-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px;">
          <i class="fas fa-wallet fs-5 text-primary"></i>
        </div>
        <div class="d-flex align-items-center justify-content-center gap-2">
          <span class="text-primary fs-4 fw-bold balance-hidden" data-value="{{ number_format($balance->available_balance, 2) }} $">****</span>
          <button class="btn btn-sm p-0 toggle-balance-btn" style="border:none;background:none;" title="إظهار/إخفاء">
            <i class="fas fa-eye text-muted"></i>
          </button>
        </div>
        <div class="text-muted small fw-semibold mt-1">💰 الرصيد المتاح</div>
      </div>
    </div>
  </div>

  {{-- إجمالي الأرباح --}}
  <div class="col-md-3 col-6">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden balance-card">
      <div class="card-body p-4 text-center position-relative">
        <div class="position-absolute top-0 start-0 w-100" style="height:4px;background:linear-gradient(90deg,#10b981,#059669);"></div>
        <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px;background:rgba(16,185,129,0.1);">
          <i class="fas fa-chart-line fs-5 text-success"></i>
        </div>
        <div class="text-success fs-4 fw-bold">{{ number_format($balance->total_earnings, 2) }} $</div>
        <div class="text-muted small fw-semibold mt-1">📈 إجمالي الأرباح</div>
      </div>
    </div>
  </div>

  {{-- تم سحبه --}}
  <div class="col-md-3 col-6">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden balance-card">
      <div class="card-body p-4 text-center position-relative">
        <div class="position-absolute top-0 start-0 w-100" style="height:4px;background:linear-gradient(90deg,#ef4444,#dc2626);"></div>
        <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px;background:rgba(239,68,68,0.1);">
          <i class="fas fa-money-bill-transfer fs-5 text-danger"></i>
        </div>
        <div class="text-danger fs-4 fw-bold">{{ number_format($balance->withdrawn_amount, 2) }} $</div>
        <div class="text-muted small fw-semibold mt-1">💸 تم سحبه</div>
      </div>
    </div>
  </div>

  {{-- عدد المبيعات --}}
  <div class="col-md-3 col-6">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden balance-card">
      <div class="card-body p-4 text-center position-relative">
        <div class="position-absolute top-0 start-0 w-100" style="height:4px;background:linear-gradient(90deg,#8b5cf6,#7c3aed);"></div>
        <div class="rounded-circle mx-auto d-flex align-items-center justify-content-center mb-3" style="width:48px;height:48px;background:rgba(139,92,246,0.1);">
          <i class="fas fa-shopping-cart fs-5" style="color:#8b5cf6;"></i>
        </div>
        <div class="fs-4 fw-bold" style="color:#8b5cf6;">{{ $salesCount }}</div>
        <div class="text-muted small fw-semibold mt-1">📊 عدد المبيعات</div>
      </div>
    </div>
  </div>
</div>

{{-- Info Banner --}}
<div class="alert alert-info rounded-3 mb-4 d-flex align-items-start shadow-sm border-0" style="background:linear-gradient(135deg,#eff6ff,#dbeafe);">
  <i class="fas fa-info-circle me-2 mt-1 text-primary"></i>
  <div class="small text-dark">
    <strong>ملاحظة:</strong> يتم تحويل أرباحك بشكل دوري بواسطة إدارة المنصة. لا تحتاج لطلب سحب — سيتم إرسال الأرباح تلقائياً إلى حسابك.
  </div>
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
            <h6 class="text-muted">لا توجد مبيعات حتى الآن</h6>
            <p class="text-muted small">عندما يشتري طالب أحد كورساتك، ستظهر تفاصيل البيع هنا</p>
          </div>
        @else
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th class="py-3 px-4">الكورس</th>
                  <th class="py-3">السعر</th>
                  <th class="py-3">حصتك</th>
                  <th class="py-3">التاريخ</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($sales as $sale)
                <tr>
                  <td class="px-4 fw-semibold">{{ $sale->course->currentVersion->title ?? 'كورس #'.$sale->course_id }}</td>
                  <td class="fw-bold">{{ number_format($sale->amount, 2) }} $</td>
                  <td class="fw-bold text-success">+{{ number_format($sale->instructor_share, 2) }} $</td>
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
            <h6 class="text-muted">لم يتم إجراء أي تحويل بعد</h6>
            <p class="text-muted small">سيظهر هنا سجل التحويلات التي تمت بواسطة إدارة المنصة</p>
          </div>
        @else
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th class="py-3 px-4">المبلغ</th>
                  <th class="py-3">رقم التحويل</th>
                  <th class="py-3">الإيصال</th>
                  <th class="py-3">التاريخ</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($payouts as $payout)
                <tr>
                  <td class="px-4 fw-bold text-success">{{ number_format($payout->amount, 2) }} $</td>
                  <td class="font-monospace small">{{ $payout->transfer_number }}</td>
                  <td>
                    @if ($payout->transfer_image)
                      <a href="{{ asset('storage/'.$payout->transfer_image) }}" target="_blank" class="btn btn-sm btn-outline-info rounded-pill px-2">
                        <i class="fas fa-image me-1"></i> عرض
                      </a>
                    @else
                      <span class="text-muted">—</span>
                    @endif
                  </td>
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
