@extends('admin.layouts.dashboard')

@section('title', 'المعاملات المالية - لوحة الأدمن')
@section('page-title', 'المعاملات المالية')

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

{{-- إحصائيات سريعة --}}
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="card border-0 shadow-sm rounded-4 bg-white text-center p-4">
      <div class="text-warning fs-1 fw-bold">{{ $stats['pending'] }}</div>
      <div class="text-muted small fw-semibold mt-1"><i class="fas fa-clock me-1"></i>قيد المراجعة</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-0 shadow-sm rounded-4 bg-white text-center p-4">
      <div class="text-success fs-1 fw-bold">{{ $stats['approved'] }}</div>
      <div class="text-muted small fw-semibold mt-1"><i class="fas fa-check-circle me-1"></i>مقبولة</div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card border-0 shadow-sm rounded-4 bg-white text-center p-4">
      <div class="text-danger fs-1 fw-bold">{{ $stats['rejected'] }}</div>
      <div class="text-muted small fw-semibold mt-1"><i class="fas fa-times-circle me-1"></i>مرفوضة</div>
    </div>
  </div>
</div>

{{-- فلترة --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">
  <div class="card-body p-3">
    <form method="GET" action="{{ route('admin.transactions.index') }}" class="d-flex flex-wrap align-items-center gap-3">
      <label class="fw-semibold text-dark mb-0 small">فلترة حسب الحالة:</label>
      <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('admin.transactions.index') }}"
           class="btn btn-sm rounded-pill px-3 {{ !request('status') ? 'btn-dark' : 'btn-outline-secondary' }}">الكل</a>
        <a href="{{ route('admin.transactions.index', ['status' => 'pending_review']) }}"
           class="btn btn-sm rounded-pill px-3 {{ request('status') === 'pending_review' ? 'btn-warning' : 'btn-outline-warning' }}">قيد المراجعة</a>
        <a href="{{ route('admin.transactions.index', ['status' => 'approved']) }}"
           class="btn btn-sm rounded-pill px-3 {{ request('status') === 'approved' ? 'btn-success' : 'btn-outline-success' }}">مقبولة</a>
        <a href="{{ route('admin.transactions.index', ['status' => 'rejected']) }}"
           class="btn btn-sm rounded-pill px-3 {{ request('status') === 'rejected' ? 'btn-danger' : 'btn-outline-danger' }}">مرفوضة</a>
      </div>
    </form>
  </div>
</div>

{{-- الجدول الرئيسي --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
  <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
    <h6 class="fw-bold mb-0 text-dark"><i class="fas fa-money-bill-wave me-2 text-primary"></i>جميع المعاملات المالية</h6>
    <span class="badge bg-secondary rounded-pill">{{ $transactions->total() }} معاملة</span>
  </div>
  <div class="card-body p-0">
    @if ($transactions->isEmpty())
      <div class="text-center py-5">
        <i class="fas fa-inbox fa-3x text-muted opacity-50 mb-3 d-block"></i>
        <h6 class="text-muted">لا توجد معاملات</h6>
      </div>
    @else
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-dark">
            <tr>
              <th class="py-3 px-4">رقم المعاملة</th>
              <th class="py-3">اسم الطالب</th>
              <th class="py-3">الكورس</th>
              <th class="py-3">المبلغ</th>
              <th class="py-3">طريقة الدفع</th>
              <th class="py-3">تاريخ الدفع</th>
              <th class="py-3 text-center">الحالة</th>
              <th class="py-3 text-center">الإجراءات</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($transactions as $transaction)
            <tr>
              <td class="px-4 font-monospace small text-muted">#{{ $transaction->id }}</td>
              <td>
                <div class="d-flex align-items-center">
                  <img src="{{ $transaction->student->profile_picture
                        ? asset('storage/'.$transaction->student->profile_picture)
                        : 'https://ui-avatars.com/api/?name='.urlencode($transaction->student->full_name ?? 'U').'&size=32' }}"
                       class="rounded-circle me-2" width="32" height="32" style="object-fit:cover;">
                  <span class="fw-semibold small">{{ $transaction->student->full_name ?? '-' }}</span>
                </div>
              </td>
              <td class="small fw-semibold" style="max-width:200px;">
                {{ $transaction->course->currentVersion->title ?? 'كورس محذوف' }}
              </td>
              <td class="fw-bold text-success">{{ number_format($transaction->amount, 2) }} $</td>
              <td class="text-muted small">
                {{ $transaction->payment_method === 'bank_transfer' ? 'تحويل بنكي' : 'محفظة' }}
              </td>
              <td class="text-muted small">{{ $transaction->payment_date?->format('Y-m-d') ?? '-' }}</td>
              <td class="text-center">
                <span class="badge rounded-pill {{ $transaction->statusBadgeClass() }} px-3 py-1">
                  {{ $transaction->statusLabel() }}
                </span>
              </td>
              <td class="text-center">
                <div class="d-flex justify-content-center gap-1">
                  {{-- عرض الإيصال --}}
                  <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-2"
                          data-bs-toggle="modal"
                          data-bs-target="#viewModal"
                          data-id="{{ $transaction->id }}"
                          data-student="{{ $transaction->student->full_name ?? '-' }}"
                          data-course="{{ $transaction->course->currentVersion->title ?? '-' }}"
                          data-amount="{{ number_format($transaction->amount, 2) }}"
                          data-method="{{ $transaction->payment_method === 'bank_transfer' ? 'تحويل بنكي' : 'محفظة إلكترونية' }}"
                          data-transfer="{{ $transaction->transfer_number ?: '-' }}"
                          data-date="{{ $transaction->payment_date?->format('Y-m-d') ?? '-' }}"
                          data-status="{{ $transaction->statusLabel() }}"
                          data-image="{{ $transaction->transfer_image ? asset('storage/'.$transaction->transfer_image) : '' }}"
                          data-notes="{{ $transaction->notes ?: '-' }}"
                          title="عرض">
                    <i class="fas fa-eye"></i>
                  </button>

                  {{-- قبول --}}
                  @if ($transaction->status === 'pending_review')
                    <button type="button" class="btn btn-sm btn-success rounded-pill px-2"
                            data-bs-toggle="modal"
                            data-bs-target="#approveModal"
                            data-id="{{ $transaction->id }}"
                            title="قبول">
                      <i class="fas fa-check"></i>
                    </button>
                    {{-- رفض --}}
                    <button type="button" class="btn btn-sm btn-danger rounded-pill px-2"
                            data-bs-toggle="modal"
                            data-bs-target="#rejectModal"
                            data-id="{{ $transaction->id }}"
                            title="رفض">
                      <i class="fas fa-times"></i>
                    </button>
                  @else
                    <button class="btn btn-sm btn-outline-secondary rounded-pill px-2 disabled" title="تم البت في هذه المعاملة">
                      <i class="fas fa-check"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-secondary rounded-pill px-2 disabled">
                      <i class="fas fa-times"></i>
                    </button>
                  @endif
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      {{-- Pagination --}}
      @if ($transactions->hasPages())
        <div class="px-4 py-3 border-top">
          {{ $transactions->links() }}
        </div>
      @endif
    @endif
  </div>
</div>

{{-- Modal: عرض التفاصيل --}}
<div class="modal fade" id="viewModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow">
      <div class="modal-header border-0 pb-0">
        <h5 class="modal-title fw-bold"><i class="fas fa-receipt me-2 text-primary"></i>تفاصيل المعاملة</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body px-4 pb-4">
        <div class="row g-3 mb-3">
          <div class="col-md-6"><label class="text-muted small">رقم المعاملة</label><p class="fw-bold font-monospace" id="view-id"></p></div>
          <div class="col-md-6"><label class="text-muted small">اسم الطالب</label><p class="fw-semibold" id="view-student"></p></div>
          <div class="col-md-6"><label class="text-muted small">الكورس</label><p class="fw-semibold" id="view-course"></p></div>
          <div class="col-md-6"><label class="text-muted small">المبلغ</label><p class="fw-bold text-success" id="view-amount"></p></div>
          <div class="col-md-6"><label class="text-muted small">رقم التحويل</label><p class="fw-bold font-monospace" id="view-transfer"></p></div>
          <div class="col-md-6"><label class="text-muted small">طريقة الدفع</label><p class="fw-semibold" id="view-method"></p></div>
          <div class="col-md-6"><label class="text-muted small">تاريخ الدفع</label><p class="fw-semibold" id="view-date"></p></div>
          <div class="col-md-6"><label class="text-muted small">الحالة</label><p class="fw-semibold" id="view-status"></p></div>
          <div class="col-12" id="view-notes-row"><label class="text-muted small">ملاحظات</label><p class="text-dark bg-light rounded-3 p-3" id="view-notes"></p></div>
        </div>
        <div id="view-image-container" class="text-center d-none">
          <label class="text-muted small d-block mb-2">صورة الإيصال</label>
          <img id="view-image" src="" class="img-fluid rounded-3 border shadow-sm" style="max-height:350px;">
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Modal: تأكيد القبول --}}
<div class="modal fade" id="approveModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold text-success"><i class="fas fa-check-circle me-2"></i>تأكيد القبول</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center py-3">
        <p class="text-muted mb-0">
          هل أنت متأكد من قبول هذه المعاملة؟
          <br>
          <small class="text-success fw-semibold">سيتم إنشاء سجل البيع وتفعيل الكورس للطالب فورًا.</small>
        </p>
      </div>
      <div class="modal-footer border-0 justify-content-center gap-3">
        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
        <form id="approveForm" method="POST">
          @csrf
          <button type="submit" class="btn btn-success rounded-pill px-5 fw-bold">نعم، قبول</button>
        </form>
      </div>
    </div>
  </div>
</div>

{{-- Modal: تأكيد الرفض --}}
<div class="modal fade" id="rejectModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold text-danger"><i class="fas fa-times-circle me-2"></i>تأكيد الرفض</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center py-3">
        <p class="text-muted mb-0">
          هل أنت متأكد من رفض هذه المعاملة؟
          <br>
          <small class="text-danger fw-semibold">سيتم إشعار الطالب بأن طلبه تم رفضه.</small>
        </p>
      </div>
      <div class="modal-footer border-0 justify-content-center gap-3">
        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
        <form id="rejectForm" method="POST">
          @csrf
          <button type="submit" class="btn btn-danger rounded-pill px-5 fw-bold">نعم، رفض</button>
        </form>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
// Modal: عرض التفاصيل
document.getElementById('viewModal').addEventListener('show.bs.modal', function (e) {
    const btn = e.relatedTarget;
    document.getElementById('view-id').textContent     = '#' + btn.dataset.id;
    document.getElementById('view-student').textContent = btn.dataset.student;
    document.getElementById('view-course').textContent  = btn.dataset.course;
    document.getElementById('view-amount').textContent  = btn.dataset.amount + ' $';
    document.getElementById('view-transfer').textContent = btn.dataset.transfer;
    document.getElementById('view-method').textContent  = btn.dataset.method;
    document.getElementById('view-date').textContent    = btn.dataset.date;
    document.getElementById('view-status').textContent  = btn.dataset.status;
    document.getElementById('view-notes').textContent   = btn.dataset.notes;

    const imageUrl = btn.dataset.image;
    const imgContainer = document.getElementById('view-image-container');
    if (imageUrl) {
        document.getElementById('view-image').src = imageUrl;
        imgContainer.classList.remove('d-none');
    } else {
        imgContainer.classList.add('d-none');
    }
});

// Modal: قبول
document.getElementById('approveModal').addEventListener('show.bs.modal', function (e) {
    const id = e.relatedTarget.dataset.id;
    document.getElementById('approveForm').action = `/admin/transactions/${id}/approve`;
});

// Modal: رفض
document.getElementById('rejectModal').addEventListener('show.bs.modal', function (e) {
    const id = e.relatedTarget.dataset.id;
    document.getElementById('rejectForm').action = `/admin/transactions/${id}/reject`;
});
</script>
@endpush
