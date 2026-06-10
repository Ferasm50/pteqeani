@extends('admin.layouts.dashboard')

@section('title', 'سجل العمليات - لوحة الأدمن')
@section('page-title', 'سجل العمليات المالية')

@section('content')

@include('admin.earnings._nav')

{{-- Stats Cards --}}
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
      <div class="card-body p-4 text-center position-relative">
        <div class="position-absolute top-0 start-0 w-100" style="height:4px;background:linear-gradient(90deg,#10b981,#059669);"></div>
        <i class="fas fa-arrow-up fs-3 text-success mb-2"></i>
        <div class="text-success fs-3 fw-bold">{{ number_format($stats['total_sales'], 2) }} $</div>
        <div class="text-muted small fw-semibold mt-1">إجمالي الأرباح (مبيعات)</div>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
      <div class="card-body p-4 text-center position-relative">
        <div class="position-absolute top-0 start-0 w-100" style="height:4px;background:linear-gradient(90deg,#ef4444,#dc2626);"></div>
        <i class="fas fa-arrow-down fs-3 text-danger mb-2"></i>
        <div class="text-danger fs-3 fw-bold">{{ number_format($stats['total_withdraws'], 2) }} $</div>
        <div class="text-muted small fw-semibold mt-1">إجمالي التحويلات (سحب)</div>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
      <div class="card-body p-4 text-center position-relative">
        <div class="position-absolute top-0 start-0 w-100" style="height:4px;background:linear-gradient(90deg,#8b5cf6,#7c3aed);"></div>
        <i class="fas fa-list fs-3" style="color:#8b5cf6;"></i>
        <div class="fs-3 fw-bold mt-1" style="color:#8b5cf6;">{{ $stats['total_count'] }}</div>
        <div class="text-muted small fw-semibold mt-1">إجمالي العمليات</div>
      </div>
    </div>
  </div>
</div>

{{-- Filter --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">
  <div class="card-body p-3">
    <div class="d-flex flex-wrap align-items-center gap-3">
      <label class="fw-semibold text-dark mb-0 small">فلترة حسب النوع:</label>
      <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.wallet.transactions') }}"
           class="btn btn-sm rounded-pill px-3 {{ !request('type') ? 'btn-dark' : 'btn-outline-secondary' }}">الكل</a>
        <a href="{{ route('admin.wallet.transactions', ['type' => 'sale']) }}"
           class="btn btn-sm rounded-pill px-3 {{ request('type') === 'sale' ? 'btn-success' : 'btn-outline-success' }}">مبيعات</a>
        <a href="{{ route('admin.wallet.transactions', ['type' => 'withdraw']) }}"
           class="btn btn-sm rounded-pill px-3 {{ request('type') === 'withdraw' ? 'btn-danger' : 'btn-outline-danger' }}">سحب</a>
        <a href="{{ route('admin.wallet.transactions', ['type' => 'adjustment']) }}"
           class="btn btn-sm rounded-pill px-3 {{ request('type') === 'adjustment' ? 'btn-info' : 'btn-outline-info' }}">تعديل</a>
      </div>
    </div>
  </div>
</div>

{{-- Table --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
  <div class="card-header bg-white border-bottom py-3 px-4">
    <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-exchange-alt me-2 text-primary"></i>جميع العمليات</h6>
  </div>
  <div class="card-body p-0">
    @if ($walletTransactions->isEmpty())
      <div class="text-center py-5">
        <i class="fas fa-inbox fa-3x text-muted opacity-50 mb-3 d-block"></i>
        <h6 class="text-muted">لا توجد عمليات</h6>
      </div>
    @else
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-dark">
            <tr>
              <th class="py-3 px-4">المدرب</th>
              <th class="py-3">نوع العملية</th>
              <th class="py-3">المبلغ</th>
              <th class="py-3">الرصيد قبل</th>
              <th class="py-3">الرصيد بعد</th>
              <th class="py-3">الوصف</th>
              <th class="py-3">التاريخ</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($walletTransactions as $tx)
            <tr>
              <td class="px-4">
                <div class="d-flex align-items-center">
                  <img src="{{ $tx->instructor->user->profile_picture ?? ''
                        ? asset('storage/'.$tx->instructor->user->profile_picture)
                        : 'https://ui-avatars.com/api/?name='.urlencode($tx->instructor->user->full_name ?? 'U').'&size=32' }}"
                       class="rounded-circle me-2" width="32" height="32" style="object-fit:cover;">
                  <span class="fw-semibold small">{{ $tx->instructor->user->full_name ?? '—' }}</span>
                </div>
              </td>
              <td>
                <span class="badge {{ $tx->typeBadgeClass() }} rounded-pill px-3">{{ $tx->typeLabel() }}</span>
              </td>
              <td class="fw-bold {{ $tx->type === 'sale' ? 'text-success' : 'text-danger' }}">
                {{ $tx->type === 'sale' ? '+' : '-' }}{{ number_format($tx->amount, 2) }} $
              </td>
              <td class="text-muted">{{ number_format($tx->balance_before, 2) }} $</td>
              <td class="fw-semibold">{{ number_format($tx->balance_after, 2) }} $</td>
              <td class="small text-muted" style="max-width:180px;">{{ Str::limit($tx->description, 40) }}</td>
              <td class="text-muted small">{{ $tx->created_at->format('Y-m-d H:i') }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      @if ($walletTransactions->hasPages())
        <div class="px-4 py-3 border-top">{{ $walletTransactions->links() }}</div>
      @endif
    @endif
  </div>
</div>

@endsection
