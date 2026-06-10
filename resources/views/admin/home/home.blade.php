@extends('admin.layouts.dashboard')

@section('title', 'لوحة التحكم الشاملة')
@section('page-title', 'مركز القيادة والإحصائيات')

@section('content')

<!-- تضمين مكتبة Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    /* تحسينات التصميم العام */
    .dashboard-card {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background: #fff;
        height: 100%;
        overflow: hidden;
    }
    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    .kpi-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .kpi-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .kpi-value {
        font-size: 1.75rem;
        font-weight: 800;
        color: #111827;
        margin-top: 5px;
    }

    .section-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1.25rem;
        position: relative;
        padding-right: 15px;
    }

    .section-title::before {
        content: '';
        position: absolute;
        right: 0;
        top: 50%;
        transform: translateY(-50%);
        width: 6px;
        height: 24px;
        background: #4f46e5;
        border-radius: 4px;
    }

    /* التنبيهات */
    .alert-card {
        border-right: 4px solid #f59e0b;
        background-color: #fffbfa;
    }
    
    /* الجداول */
    .table-modern {
        border-collapse: separate;
        border-spacing: 0;
    }
    .table-modern th {
        background-color: #f8fafc;
        color: #64748b;
        font-weight: 600;
        font-size: 0.85rem;
        text-transform: uppercase;
        padding: 1rem;
        border-bottom: 1px solid #e2e8f0;
    }
    .table-modern td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.95rem;
    }
    .table-modern tbody tr:last-child td { border-bottom: none; }
    .table-modern tbody tr:hover { background-color: #f8fafc; }

    /* أزرار الإجراءات السريعة */
    .quick-action-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1.5rem 1rem;
        border-radius: 16px;
        background: white;
        border: 1px solid #e5e7eb;
        color: #374151;
        text-decoration: none;
        transition: all 0.2s ease;
        gap: 10px;
    }
    .quick-action-btn:hover {
        background: #4f46e5;
        color: white;
        border-color: #4f46e5;
    }
    .quick-action-btn i { font-size: 1.75rem; }
    
    /* حالة النظام */
    .status-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px dashed #e2e8f0;
    }
    .status-item:last-child { border-bottom: none; }
</style>

<!-- ======================= 1. Pending Actions Alerts ======================= -->
@if($pendingActions['transactions'] > 0 || $pendingActions['instructors'] > 0 || $pendingActions['courses'] > 0)
<div class="row mb-4">
    <div class="col-12">
        <div class="card dashboard-card alert-card">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <i class="fas fa-exclamation-circle text-warning fs-4 ms-2"></i>
                    <h5 class="fw-bold mb-0 text-dark">مهام تتطلب تدخلك فوراً</h5>
                </div>
                <div class="row g-3">
                    @if($pendingActions['transactions'] > 0)
                    <div class="col-md-4">
                        <div class="p-3 bg-white border rounded d-flex justify-content-between align-items-center">
                            <div>
                                <span class="d-block text-muted small fw-bold">معاملات مالية قيد المراجعة</span>
                                <span class="fs-4 fw-bold text-danger">{{ $pendingActions['transactions'] }}</span>
                            </div>
                            <a href="{{ route('admin.transactions.index') }}" class="btn btn-sm btn-outline-danger">مراجعة الآن</a>
                        </div>
                    </div>
                    @endif
                    
                    @if($pendingActions['instructors'] > 0)
                    <div class="col-md-4">
                        <div class="p-3 bg-white border rounded d-flex justify-content-between align-items-center">
                            <div>
                                <span class="d-block text-muted small fw-bold">طلبات مدربين بانتظار الموافقة</span>
                                <span class="fs-4 fw-bold text-warning">{{ $pendingActions['instructors'] }}</span>
                            </div>
                            <a href="{{ route('admin.instructors.pending') }}" class="btn btn-sm btn-outline-warning">عرض الطلبات</a>
                        </div>
                    </div>
                    @endif
                    
                    @if($pendingActions['courses'] > 0)
                    <div class="col-md-4">
                        <div class="p-3 bg-white border rounded d-flex justify-content-between align-items-center">
                            <div>
                                <span class="d-block text-muted small fw-bold">كورسات جديدة للمراجعة</span>
                                <span class="fs-4 fw-bold text-info">{{ $pendingActions['courses'] }}</span>
                            </div>
                            <a href="{{ route('admin.courses.index') }}" class="btn btn-sm btn-outline-info">فحص الكورسات</a>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- ======================= 2. Quick Actions ======================= -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <a href="{{ route('admin.courses.index') }}" class="quick-action-btn shadow-sm">
            <i class="fas fa-layer-group text-primary quick-icon"></i>
            <span class="fw-bold fs-6">إدارة الكورسات</span>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('admin.users.index', ['role'=>'instructor']) }}" class="quick-action-btn shadow-sm">
            <i class="fas fa-chalkboard-teacher text-success quick-icon"></i>
            <span class="fw-bold fs-6">مراجعة المدربين</span>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('admin.earnings.platform') }}" class="quick-action-btn shadow-sm">
            <i class="fas fa-wallet text-warning quick-icon"></i>
            <span class="fw-bold fs-6">إدارة الأرباح</span>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('admin.transactions.index') }}" class="quick-action-btn shadow-sm">
            <i class="fas fa-shopping-cart text-danger quick-icon"></i>
            <span class="fw-bold fs-6">المبيعات والمعاملات</span>
        </a>
    </div>
</div>

<!-- ======================= 3. Core KPI Cards ======================= -->
<h4 class="section-title">مؤشرات الأداء الأساسية (KPIs)</h4>
<div class="row g-4 mb-4">
    <!-- إجمالي الأرباح -->
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card dashboard-card">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">أرباح المنصة الإجمالية</div>
                    <div class="kpi-value text-success">${{ number_format($stats['total_earnings'], 2) }}</div>
                </div>
                <div class="kpi-icon bg-success bg-opacity-10 text-success">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- أرباح الشهر -->
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card dashboard-card">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">أرباح هذا الشهر</div>
                    <div class="kpi-value text-primary">${{ number_format($stats['monthly_earnings'], 2) }}</div>
                </div>
                <div class="kpi-icon bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-chart-line"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- عدد المبيعات -->
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card dashboard-card">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">إجمالي الكورسات المباعة</div>
                    <div class="kpi-value">{{ number_format($stats['total_sales']) }}</div>
                </div>
                <div class="kpi-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-shopping-bag"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- الكورسات المعتمدة -->
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card dashboard-card">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">الكورسات المعتمدة الفعالة</div>
                    <div class="kpi-value">{{ number_format($stats['courses']) }}</div>
                </div>
                <div class="kpi-icon bg-info bg-opacity-10 text-info">
                    <i class="fas fa-book-open"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- المستخدمين -->
    <div class="col-12 col-md-4">
        <div class="card dashboard-card">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">جميع المستخدمين</div>
                    <div class="kpi-value">{{ number_format($stats['users']) }}</div>
                </div>
                <div class="kpi-icon bg-secondary bg-opacity-10 text-secondary">
                    <i class="fas fa-users"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- الطلاب -->
    <div class="col-12 col-md-4">
        <div class="card dashboard-card">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">الطلاب</div>
                    <div class="kpi-value">{{ number_format($stats['students']) }}</div>
                </div>
                <div class="kpi-icon bg-indigo bg-opacity-10" style="color: #6366f1;">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- المدربين -->
    <div class="col-12 col-md-4">
        <div class="card dashboard-card">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">المدربين النشطين</div>
                    <div class="kpi-value">{{ number_format($stats['instructors']) }}</div>
                </div>
                <div class="kpi-icon bg-pink bg-opacity-10" style="color: #ec4899;">
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ======================= 4. Charts Data ======================= -->
<h4 class="section-title">التدفق المالي والمبيعات (آخر 30 يوم)</h4>
<div class="row g-4 mb-4">
    <!-- Chart: أرباح المنصة -->
    <div class="col-12 col-lg-8">
        <div class="card dashboard-card">
            <div class="card-body p-4">
                <h6 class="fw-bold text-muted mb-4">أرباح المنصة (USD)</h6>
                <div style="position: relative; height: 350px; width: 100%;">
                    <canvas id="earningsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <!-- Chart & Status -->
    <div class="col-12 col-lg-4 d-flex flex-column gap-4">
        <!-- Sales Count Chart -->
        <div class="card dashboard-card flex-grow-1">
            <div class="card-body p-4">
                <h6 class="fw-bold text-muted mb-4">حركة المبيعات (عمليات البيع)</h6>
                <div style="position: relative; height: 250px; width: 100%;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
        
        <!-- System Status Summary -->
        <div class="card dashboard-card">
            <div class="card-body p-4">
                <h6 class="fw-bold text-muted mb-4"><i class="fas fa-server ms-2 text-primary"></i>حالة النظام اليوم</h6>
                <div class="status-item">
                    <span class="text-secondary"><i class="fas fa-user-plus ms-2"></i>مستخدمين جدد</span>
                    <span class="badge bg-success rounded-pill px-3 py-2 fs-6">{{ $systemStatus['new_users_today'] }}</span>
                </div>
                <div class="status-item">
                    <span class="text-secondary"><i class="fas fa-shopping-cart ms-2"></i>مبيعات اليوم</span>
                    <span class="badge bg-primary rounded-pill px-3 py-2 fs-6">{{ $systemStatus['sales_today'] }}</span>
                </div>
                <div class="status-item">
                    <span class="text-secondary"><i class="fas fa-check-circle ms-2"></i>منشور فعال</span>
                    <span class="badge bg-info rounded-pill px-3 py-2 fs-6">{{ $systemStatus['active_courses'] }} كورس</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ======================= 5. Top Lists ======================= -->
<div class="row g-4 mb-4">
    <!-- Top Courses -->
    <div class="col-12 col-lg-6">
        <h4 class="section-title">أفضل الكورسات مبيعاً</h4>
        <div class="card dashboard-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern w-100 mb-0">
                        <thead>
                            <tr>
                                <th>اسم الكورس</th>
                                <th class="text-center">المبيعات</th>
                                <th class="text-start">أرباح المنصة</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topCourses as $courseSale)
                            <tr>
                                <td class="fw-bold text-dark">
                                    <i class="fas fa-play-circle text-primary ms-2 opacity-50"></i>
                                    {{ $courseSale->course?->currentVersion?->title ?? 'كورس محذوف أو بدون اسم' }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">{{ $courseSale->sales_count }}</span>
                                </td>
                                <td class="text-success fw-bold text-start">${{ number_format($courseSale->earnings, 2) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center py-4 text-muted">لا توجد بيانات متاحة بعد</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Instructors -->
    <div class="col-12 col-lg-6">
        <h4 class="section-title">أفضل المدربين نشاطاً</h4>
        <div class="card dashboard-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern w-100 mb-0">
                        <thead>
                            <tr>
                                <th>اسم المدرب</th>
                                <th class="text-center">الرصيد المتاح حالياً</th>
                                <th class="text-center">الإجراء</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topInstructors as $balance)
                            <tr>
                                <td class="fw-bold text-dark">
                                    <i class="fas fa-user-tie text-primary ms-2 opacity-50"></i>
                                    {{ $balance->instructor->user->full_name ?? 'مستخدم محذوف' }}
                                </td>
                                <td class="text-center text-success fw-bold">
                                    ${{ number_format($balance->available_balance, 2) }}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('admin.wallet.show', $balance->instructor_id) }}" class="btn btn-sm btn-light border shadow-sm rounded-pill px-3">المحفظة <i class="fas fa-arrow-left ms-1"></i></a>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center py-4 text-muted">لا توجد بيانات متاحة بعد</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ======================= 6. Latest Activities ======================= -->
<h4 class="section-title">أحدث عمليات البيع على المنصة</h4>
<div class="card dashboard-card mb-5">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern w-100 mb-0">
                <thead>
                    <tr>
                        <th>الوقت/التاريخ</th>
                        <th>الطالب</th>
                        <th>البرنامج التدريبي (الكورس)</th>
                        <th class="text-center">مبلغ الشراء</th>
                        <th class="text-start">حصة المنصة (30%)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestSales as $sale)
                    <tr>
                        <td class="text-muted small">
                            <i class="far fa-clock ms-1"></i> {{ $sale->sale_date->diffForHumans() }}
                            <br><span style="font-size: 0.75rem opacity:0.7;">{{ $sale->sale_date->format('Y-m-d h:i A') }}</span>
                        </td>
                        <td class="fw-bold">{{ $sale->student->full_name ?? 'طالب' }}</td>
                        <td>
                            <span class="d-inline-block text-truncate" style="max-width: 250px;">
                                {{ $sale->course?->currentVersion?->title ?? 'كورس غير معروف' }}
                            </span>
                        </td>
                        <td class="text-center fw-bold text-dark">${{ number_format($sale->amount, 2) }}</td>
                        <td class="text-start text-success fw-bold">+ ${{ number_format($sale->platform_share, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center p-5 text-muted"><i class="fas fa-inbox fa-3x mb-3 d-block opacity-25"></i> لاتوجد مبيعات حتى الان</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ======================= Scripts (Charts Init) ======================= -->
<script>
document.addEventListener("DOMContentLoaded", function() {
    
    // Data passed from controller
    const labels = {!! json_encode($chartLabels) !!};
    const earningsData = {!! json_encode($chartEarningsData) !!};
    const salesData = {!! json_encode($chartSalesData) !!};

    Chart.defaults.font.family = "'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif";
    Chart.defaults.color = '#9ca3af';

    // 1. Earnings Line Chart
    const ctxEarnings = document.getElementById('earningsChart').getContext('2d');
    
    // Create gradient
    let gradientEarnings = ctxEarnings.createLinearGradient(0, 0, 0, 400);
    gradientEarnings.addColorStop(0, 'rgba(79, 70, 229, 0.4)');
    gradientEarnings.addColorStop(1, 'rgba(79, 70, 229, 0.0)');

    new Chart(ctxEarnings, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'أرباح المنصة (USD)',
                data: earningsData,
                borderColor: '#4f46e5',
                backgroundColor: gradientEarnings,
                borderWidth: 3,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#4f46e5',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: true,
                tension: 0.4 // Smooth curves
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1f2937',
                    padding: 12,
                    titleFont: { size: 14 },
                    bodyFont: { size: 14 },
                    callbacks: {
                        label: function(context) { return ' $' + context.raw; }
                    }
                }
            },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [4, 4], color: '#f3f4f6', drawBorder: false } },
                x: { grid: { display: false, drawBorder: false } }
            }
        }
    });

    // 2. Sales Bar Chart
    const ctxSales = document.getElementById('salesChart').getContext('2d');
    new Chart(ctxSales, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'عدد المبيعات',
                data: salesData,
                backgroundColor: '#10b981',
                borderRadius: 4,
                hoverBackgroundColor: '#059669',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#1f2937',
                    callbacks: {
                        label: function(context) { return ' ' + context.raw + ' كورس'; }
                    }
                }
            },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { borderDash: [4, 4], color: '#f3f4f6' } },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>

@endsection
