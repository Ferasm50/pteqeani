@extends('platform.layouts.app')

@section('title', 'معاملاتي المالية - ' . config('app.name', 'تقني'))

@section('content')

{{-- ================= PREMIUM DASHBOARD HERO ================= --}}
<section class="dashboard-premium-hero position-relative py-5 overflow-hidden mb-5">
    <div class="hero-gradient-overlay position-absolute top-0 start-0 w-100 h-100 z-0"></div>
    <div class="position-absolute z-0 glow-shape glow-1"></div>
    <div class="position-absolute z-0 glow-shape glow-2"></div>

    <div class="container position-relative z-1 py-4" data-aos="fade-down">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-4">
            <div class="text-center text-md-start">
                <h1 class="display-5 fw-black text-white mb-2 text-shadow"><i class="bi bi-wallet2 me-2 text-primary"></i>معاملاتي المالية</h1>
                <p class="text-white opacity-85 fw-light mb-0 fs-5">سجل كامل بجميع عمليات الشراء الخاصة بك وحالتها</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('student.courses.index') }}" class="btn btn-light bg-opacity-10 text-white border border-white border-opacity-25 rounded-pill px-4 fw-bold shadow-sm hover-bg-white hover-text-primary transition-300 backdrop-blur">
                    <i class="bi bi-collection-play-fill me-1"></i>دوراتي المشترك بها
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ================= MAIN CONTENT ================= --}}
<section class="student-transactions-page pb-5" style="margin-top: -40px; position: relative; z-index: 10;">
  <div class="container max-w-container" data-aos="fade-up">

    {{-- Alerts --}}
    @if (session('success'))
      <div class="alert alert-success bg-success bg-opacity-10 border border-success border-opacity-25 rounded-4 mb-4 d-flex align-items-center shadow-sm p-4">
        <i class="bi bi-check-circle-fill text-success me-3 fs-3"></i> 
        <span class="fw-bold text-dark">{{ session('success') }}</span>
      </div>
    @endif
    @if (session('error'))
      <div class="alert alert-danger bg-danger bg-opacity-10 border border-danger border-opacity-25 rounded-4 mb-4 d-flex align-items-center shadow-sm p-4">
        <i class="bi bi-exclamation-triangle-fill text-danger me-3 fs-3"></i> 
        <span class="fw-bold text-dark">{{ session('error') }}</span>
      </div>
    @endif

    {{-- Filter Cards --}}
    <div class="card border border-light shadow-sm rounded-4 mb-4 bg-white overflow-hidden hover-border-primary transition-300">
      <div class="card-body p-4">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
          <span class="fw-bold text-dark mb-0 fs-5"><i class="bi bi-funnel-fill me-2 text-primary"></i>تصفية المعاملات حسب الحالة</span>
          <div class="d-flex gap-2 flex-wrap" id="transactions-filter">
            <button type="button" class="btn fw-bold rounded-pill px-4 py-2 filter-btn shadow-sm transition-300 active bg-primary text-white" data-filter="all">الكل</button>
            <button type="button" class="btn fw-bold rounded-pill px-4 py-2 filter-btn shadow-sm transition-300 bg-light text-dark hover-bg-success" data-filter="approved"><i class="bi bi-check-circle me-1"></i>مكتملة</button>
            <button type="button" class="btn fw-bold rounded-pill px-4 py-2 filter-btn shadow-sm transition-300 bg-light text-dark hover-bg-warning" data-filter="pending_review"><i class="bi bi-hourglass-split me-1"></i>قيد المراجعة</button>
            <button type="button" class="btn fw-bold rounded-pill px-4 py-2 filter-btn shadow-sm transition-300 bg-light text-dark hover-bg-danger" data-filter="rejected"><i class="bi bi-x-circle me-1"></i>مرفوضة</button>
          </div>
        </div>
      </div>
    </div>

    {{-- Transactions Table --}}
    <div class="card border border-light shadow-lg rounded-4 overflow-hidden bg-white">
      <div class="card-body p-0">
        @if ($transactions->isEmpty())
          <div class="text-center py-5">
            <div class="mb-4 position-relative d-inline-block">
                <div class="position-absolute top-50 start-50 translate-middle bg-primary bg-opacity-10 rounded-circle" style="width: 120px; height: 120px;"></div>
                <i class="bi bi-inbox text-primary position-relative z-1" style="font-size: 4rem;"></i>
            </div>
            <h4 class="text-dark fw-bold mb-2">لا توجد معاملات مالية حتى الآن</h4>
            <p class="text-muted fw-medium mb-4">تصفح الكورسات وقم بالتسجيل لتبدأ رحلتك التعليمية الممتعة!</p>
            <a href="{{ route('courses.index') }}" class="btn btn-primary rounded-pill px-5 py-3 fw-bold shadow-sm hover-lift">استكشف الكورسات المتاحة</a>
          </div>
        @else
          <div class="table-responsive">
            <table class="table table-borderless align-middle mb-0 custom-premium-table" id="transactions-table">
              <thead class="bg-light bg-opacity-75 text-muted small fw-bold text-uppercase border-bottom border-light">
                <tr>
                  <th class="py-4 px-4 rounded-start-3">الدورة التدريبية</th>
                  <th class="py-4">طريقة الدفع</th>
                  <th class="py-4">تاريخ الطلب</th>
                  <th class="py-4">المبلغ</th>
                  <th class="py-4 text-center">الحالة</th>
                  <th class="py-4 text-center rounded-end-3">إجراءات</th>
                </tr>
              </thead>
              <tbody class="border-top-0">
                @foreach ($transactions as $transaction)
                  @php
                    $course  = $transaction->course;
                    $version = $course?->currentVersion;
                  @endphp
                  <tr class="transaction-row transition-all border-bottom border-light hover-bg-light" data-status="{{ $transaction->status }}">
                    <td class="px-4 py-3">
                      <div class="d-flex align-items-center gap-3">
                        <div class="position-relative">
                            <img src="{{ $version?->thumbnail ? asset('storage/'.$version->thumbnail) : 'https://placehold.co/120x80/f8f9fa/a3a3a3?text=Course' }}" 
                                 class="rounded-3 shadow-sm object-fit-cover border border-light" style="width: 80px; height: 60px;" alt="Course">
                        </div>
                        <div>
                          <h6 class="fw-bold text-dark mb-1 text-truncate" style="max-width: 250px;">{{ $version?->title ?? 'كورس محذوف' }}</h6>
                          <span class="badge bg-light text-secondary border border-gray-200 fw-medium">#{{ $transaction->id }}</span>
                        </div>
                      </div>
                    </td>
                    <td class="text-dark fw-medium small">
                      @if ($transaction->payment_method === 'bank_transfer')
                        <span class="d-flex align-items-center"><i class="bi bi-bank text-primary bg-primary bg-opacity-10 p-2 rounded-circle me-2"></i> تحويل بنكي</span>
                      @else
                        <span class="d-flex align-items-center"><i class="bi bi-wallet2 text-success bg-success bg-opacity-10 p-2 rounded-circle me-2"></i> محفظة إلكترونية</span>
                      @endif
                    </td>
                    <td class="text-muted fw-medium small font-monospace">
                      {{ $transaction->payment_date?->format('Y-m-d') ?? '-' }}
                    </td>
                    <td class="fw-black text-dark fs-6">${{ number_format($transaction->amount, 2) }}</td>
                    <td class="text-center">
                      <span class="badge rounded-pill {{ $transaction->statusBadgeClass() }} px-3 py-2 fw-bold shadow-sm" style="font-size: 0.85rem;">
                        {{ $transaction->statusLabel() }}
                      </span>
                    </td>
                    <td class="text-center px-4">
                      <div class="d-flex justify-content-center gap-2">
                            <a href="{{ route('student.transactions.show', $transaction->id) }}" 
                               class="btn btn-sm btn-light border border-gray-200 rounded-pill px-3 shadow-sm hover-bg-primary hover-text-white transition-300">
                              <i class="bi bi-eye"></i> تفاصيل
                            </a>
                            @if ($transaction->status === 'pending_review')
                                <a href="{{ route('student.transactions.edit', $transaction->id) }}" 
                                   class="btn btn-sm btn-light border border-gray-200 rounded-pill px-3 shadow-sm hover-bg-warning hover-text-white transition-300">
                                  <i class="bi bi-pencil"></i> تعديل
                                </a>
                                <button class="btn btn-sm btn-light border border-gray-200 rounded-pill px-3 shadow-sm hover-bg-danger hover-text-white transition-300"
                                        data-bs-toggle="modal"
                                        data-bs-target="#deleteModal"
                                        data-id="{{ $transaction->id }}">
                                  <i class="bi bi-trash"></i> إزالة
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
            <div class="px-4 py-4 border-top border-light bg-white d-flex justify-content-center">
              {{ $transactions->links() }}
            </div>
          @endif
        @endif
      </div>
    </div>

  </div>
</section>

{{-- Delete Confirmation Modal --}}
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
      <div class="modal-header border-0 bg-danger bg-opacity-10 pb-4 pt-4">
        <h5 class="modal-title fw-black text-danger d-flex align-items-center" id="deleteModalLabel">
          <i class="bi bi-exclamation-triangle-fill fs-4 me-2"></i> تأكيد إلغاء الطلب
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
      </div>
      <div class="modal-body py-4 px-4">
        <p class="text-dark fw-medium fs-5 mb-0 text-center">هل أنت متأكد من رغبتك في إلغاء هذا الطلب وحذفه نهائياً؟</p>
        <p class="text-muted small mt-2 text-center">لن تتمكن من التراجع عن هذا الإجراء وسيتم إلغاء المراجعة.</p>
      </div>
      <div class="modal-footer border-0 pt-0 pb-4 px-4 d-flex justify-content-center gap-2">
        <button type="button" class="btn btn-light rounded-pill px-5 fw-bold" data-bs-dismiss="modal">تراجع</button>
        <form id="deleteForm" method="POST" action="">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-danger rounded-pill px-5 fw-bold shadow-lg hover-lift">
            نعم، قم بالإلغاء
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

@endsection

@push('styles')
<style>
/* Core Utilities */
:root {
    --primary-gradient: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
}
.max-w-container { max-width: 1320px; margin: 0 auto; }
.fw-black { font-weight: 900; }

/* Backdrop Blur */
.backdrop-blur { backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }

/* Premium Hero */
.dashboard-premium-hero { background: #0f172a; border-bottom: 1px solid rgba(255,255,255,0.05); }
.hero-gradient-overlay {
    background: linear-gradient(to bottom right, rgba(15,23,42,0.95), rgba(15,23,42,0.7)), url('https://www.transparenttextures.com/patterns/micro-carbon.png');
    opacity: 0.9;
}
.glow-shape {
    position: absolute; border-radius: 50%; filter: blur(90px); opacity: 0.25;
    animation: pulseGlow 15s ease-in-out infinite alternate;
}
.glow-1 { width: 400px; height: 400px; background: #3b82f6; top: -50px; right: -50px; }
.glow-2 { width: 300px; height: 300px; background: #8b5cf6; bottom: -50px; left: -50px; animation-delay: 5s; }

@keyframes pulseGlow {
    0% { transform: scale(1) translate(0, 0); }
    100% { transform: scale(1.2) translate(-30px, 30px); }
}

/* Custom Premium Table */
.custom-premium-table th { letter-spacing: 0.5px; }
.custom-premium-table tbody tr:last-child { border-bottom: none !important; }

/* Utilities */
.transition-300 { transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1); }
.hover-border-primary:hover { border-color: #93c5fd !important; }
.hover-lift { transition: transform 0.2s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.2s cubic-bezier(0.165, 0.84, 0.44, 1); }
.hover-lift:hover { transform: translateY(-3px); }
.hover-bg-light:hover { background-color: rgba(248, 249, 250, 0.8) !important; }

/* Filter Buttons States */
.filter-btn { border: 1px solid transparent; }
.filter-btn:hover { border-color: #cbd5e1; }
.hover-bg-success:hover { background-color: #10b981 !important; color: white !important; border-color: #10b981 !important;}
.hover-bg-warning:hover { background-color: #f59e0b !important; color: white !important; border-color: #f59e0b !important;}
.hover-bg-danger:hover { background-color: #ef4444 !important; color: white !important; border-color: #ef4444 !important;}
.hover-bg-primary:hover { background-color: #3b82f6 !important; color: white !important; border-color: #3b82f6 !important;}

/* Active state is handled via JS but initial active is blue */
.filter-btn.active.bg-success { background-color: #10b981 !important; color: white !important; }
.filter-btn.active.bg-warning { background-color: #f59e0b !important; color: white !important; }
.filter-btn.active.bg-danger { background-color: #ef4444 !important; color: white !important; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterBtns = document.querySelectorAll('.filter-btn');
    const rows = document.querySelectorAll('.transaction-row');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            // Reset all buttons to default look (light bg)
            filterBtns.forEach(b => {
                b.classList.remove('bg-primary', 'bg-success', 'bg-warning', 'bg-danger', 'text-white', 'active');
                b.classList.add('bg-light', 'text-dark');
            });
            
            this.classList.remove('bg-light', 'text-dark');
            this.classList.add('active', 'text-white');
            
            if(this.dataset.filter === 'all') {
                this.classList.add('bg-primary');
            } else if(this.dataset.filter === 'pending_review') {
                this.classList.add('bg-warning');
            } else if(this.dataset.filter === 'approved') {
                this.classList.add('bg-success');
            } else if(this.dataset.filter === 'rejected') {
                this.classList.add('bg-danger');
            }

            const filterValue = this.dataset.filter;

            // Filter rows
            rows.forEach(row => {
                if (filterValue === 'all' || row.dataset.status === filterValue) {
                    row.style.display = '';
                    // small animation effect
                    row.style.opacity = '0';
                    setTimeout(() => {
                        row.style.transition = 'opacity 0.3s ease';
                        row.style.opacity = '1';
                    }, 50);
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });

    // Delete Modal: set form action dynamically
    const deleteModal = document.getElementById('deleteModal');
    if (deleteModal) {
        deleteModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const transactionId = button.getAttribute('data-id');
            const deleteForm = document.getElementById('deleteForm');
            deleteForm.action = '/student/transactions/' + transactionId;
        });
    }
});
</script>
@endpush
