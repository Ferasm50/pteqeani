{{-- shared navigation for Admin Earnings --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-2">
        <ul class="nav nav-pills nav-fill gap-2 py-1">
            <li class="nav-item">
                <a href="{{ route('admin.earnings.platform') }}"
                   class="nav-link rounded-pill py-2 fw-bold text-dark px-0 {{ request()->routeIs('admin.earnings.platform') ? 'active bg-primary text-white shadow-sm' : 'hover-bg-light' }}">
                    <i class="fas fa-chart-line me-2"></i> أرباح ومبيعات المنصة
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.earnings.instructors') }}"
                   class="nav-link rounded-pill py-2 fw-bold text-dark px-0 {{ request()->routeIs('admin.earnings.instructors') ? 'active bg-primary text-white shadow-sm' : 'hover-bg-light' }}">
                    <i class="fas fa-chalkboard-teacher me-2"></i> أرصدة ومسحوبات المدربين
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('admin.wallet.transactions') }}"
                   class="nav-link rounded-pill py-2 fw-bold text-dark px-0 {{ request()->routeIs('admin.wallet.transactions') ? 'active bg-primary text-white shadow-sm' : 'hover-bg-light' }}">
                    <i class="fas fa-history me-2"></i> سجل العمليات الكلي
                </a>
            </li>
        </ul>
    </div>
</div>

@push('styles')
<style>
    .hover-bg-light:hover {
        background-color: #f8f9fa;
        color: #0d6efd !important;
        transition: all 0.2s ease;
    }
</style>
@endpush
