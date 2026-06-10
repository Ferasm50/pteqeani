@extends('admin.layouts.dashboard')

@section('title', 'أرباح المدربين - لوحة الأدمن')
@section('page-title', 'أرباح المدربين')

@section('content')

@include('admin.earnings._nav')

{{-- Instructors Table --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
  <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
    <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-user-tie me-2 text-primary"></i>جميع المدربين</h6>
    <span class="badge bg-secondary rounded-pill">{{ $instructors->count() }} مدرب</span>
  </div>
  <div class="card-body p-0">
    @if ($instructors->isEmpty())
      <div class="text-center py-5">
        <i class="fas fa-users fa-3x text-muted opacity-50 mb-3 d-block"></i>
        <h6 class="text-muted">لا يوجد مدربين</h6>
      </div>
    @else
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-dark">
            <tr>
              <th class="py-3 px-4">المدرب</th>
              <th class="py-3">إجمالي الأرباح</th>
              <th class="py-3">الرصيد الحالي</th>
              <th class="py-3">تم سحبه</th>
              <th class="py-3 text-center">المبيعات</th>
              <th class="py-3 text-center">الإجراءات</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($instructors as $inst)
            <tr>
              <td class="px-4">
                <div class="d-flex align-items-center">
                  <img src="{{ $inst->profile_picture
                        ? asset('storage/'.$inst->profile_picture)
                        : 'https://ui-avatars.com/api/?name='.urlencode($inst->name).'&size=36&background=2563eb&color=fff' }}"
                       class="rounded-circle me-2" width="36" height="36" style="object-fit:cover;">
                  <span class="fw-semibold">{{ $inst->name }}</span>
                </div>
              </td>
              <td class="fw-bold text-success">{{ number_format($inst->total_earnings, 2) }} $</td>
              <td>
                <span class="fw-bold text-primary balance-hidden" data-value="{{ number_format($inst->available_balance, 2) }} $">****</span>
                <button class="btn btn-sm p-0 ms-1 toggle-balance-btn" title="إظهار/إخفاء" style="border:none;background:none;">
                  <i class="fas fa-eye text-muted"></i>
                </button>
              </td>
              <td class="fw-bold text-danger">{{ number_format($inst->withdrawn_amount, 2) }} $</td>
              <td class="text-center">
                <span class="badge bg-info rounded-pill px-3">{{ $inst->sales_count }}</span>
              </td>
              <td class="text-center">
                <a href="{{ route('admin.wallet.show', $inst->id) }}"
                   class="btn btn-sm btn-outline-primary rounded-pill px-3">
                  <i class="fas fa-wallet me-1"></i> عرض المحفظة
                </a>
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
