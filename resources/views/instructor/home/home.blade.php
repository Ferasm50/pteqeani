@extends('instructor.layouts.dashboard')

@section('title', 'لوحة التحكم')
@section('page-title', 'مركز التحكم والإحصائيات')

@section('content')

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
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
        flex-shrink: 0;
    }

    .kpi-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #6b7280;
        letter-spacing: 0.3px;
    }

    .kpi-value {
        font-size: 1.75rem;
        font-weight: 800;
        color: #111827;
        margin-top: 4px;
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

    /* Welcome Banner */
    .welcome-banner {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #a855f7 100%);
        border-radius: 20px;
        color: white;
        padding: 2rem 2.5rem;
        position: relative;
        overflow: hidden;
    }
    .welcome-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -30%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.06);
        border-radius: 50%;
    }
    .welcome-banner::after {
        content: '';
        position: absolute;
        bottom: -40%;
        right: -10%;
        width: 250px;
        height: 250px;
        background: rgba(255, 255, 255, 0.04);
        border-radius: 50%;
    }
    .welcome-banner .content { position: relative; z-index: 1; }
    .welcome-banner h2 { font-weight: 800; font-size: 1.6rem; margin-bottom: 0.5rem; }
    .welcome-banner p { opacity: 0.85; font-size: 1rem; margin-bottom: 0; }

    /* Quick Actions */
    .quick-action-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1.25rem 1rem;
        border-radius: 16px;
        background: white;
        border: 1px solid #e5e7eb;
        color: #374151;
        text-decoration: none;
        transition: all 0.25s ease;
        gap: 8px;
    }
    .quick-action-btn:hover {
        background: #4f46e5;
        color: white;
        border-color: #4f46e5;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(79, 70, 229, 0.25);
    }
    .quick-action-btn i { font-size: 1.6rem; }

    /* Tables */
    .table-modern {
        border-collapse: separate;
        border-spacing: 0;
    }
    .table-modern th {
        background-color: #f8fafc;
        color: #64748b;
        font-weight: 600;
        font-size: 0.85rem;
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

    /* Rating Stars */
    .star-rating .fas { color: #f59e0b; }
    .star-rating .far { color: #d1d5db; }

    /* Status Item */
    .status-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px dashed #e2e8f0;
    }
    .status-item:last-child { border-bottom: none; }

    /* Balance card */
    .balance-card-inner {
        background: linear-gradient(135deg, #059669, #10b981);
        border-radius: 14px;
        padding: 1.5rem;
        color: white;
    }
    .balance-card-inner .balance-label { opacity: 0.85; font-size: 0.9rem; }
    .balance-card-inner .balance-value { font-size: 2rem; font-weight: 800; }

    /* Review card */
    .review-item {
        padding: 1rem 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .review-item:last-child { border-bottom: none; }
</style>

<!-- ======================= Welcome Banner ======================= -->
<div class="welcome-banner mb-4">
    <div class="content">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h2><i class="fas fa-hand-sparkles ms-2"></i> مرحباً، {{ $user->full_name }}!</h2>
                <p>هذا ملخص أدائك ونشاط دوراتك التدريبية على منصة تقني</p>
            </div>
            <div class="d-none d-md-block">
                <a href="{{ route('instructor.courses.create') }}" class="btn btn-light btn-lg fw-bold px-4 rounded-pill shadow-sm">
                    <i class="fas fa-plus-circle ms-1"></i> إضافة كورس جديد
                </a>
            </div>
        </div>
    </div>
</div>

<!-- ======================= Quick Actions ======================= -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <a href="{{ route('instructor.courses.index') }}" class="quick-action-btn shadow-sm">
            <i class="fas fa-book-open text-primary"></i>
            <span class="fw-bold">كورساتي</span>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('instructor.lessons.manage') }}" class="quick-action-btn shadow-sm">
            <i class="fas fa-video text-success"></i>
            <span class="fw-bold">إدارة المحتوى</span>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('instructor.wallet.index') }}" class="quick-action-btn shadow-sm">
            <i class="fas fa-wallet text-warning"></i>
            <span class="fw-bold">المحفظة</span>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('instructor.reviews.index') }}" class="quick-action-btn shadow-sm">
            <i class="fas fa-star text-danger"></i>
            <span class="fw-bold">التقييمات</span>
        </a>
    </div>
</div>

<!-- ======================= KPI Cards ======================= -->
<h4 class="section-title">مؤشرات الأداء</h4>
<div class="row g-4 mb-4">
    <!-- إجمالي الأرباح -->
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card dashboard-card">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">إجمالي أرباحك</div>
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
                    <div class="kpi-label">إجمالي المبيعات</div>
                    <div class="kpi-value">{{ number_format($stats['total_sales']) }}</div>
                </div>
                <div class="kpi-icon bg-warning bg-opacity-10 text-warning">
                    <i class="fas fa-shopping-bag"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- الطلاب -->
    <div class="col-12 col-md-6 col-xl-3">
        <div class="card dashboard-card">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">طلابك المسجلين</div>
                    <div class="kpi-value">{{ number_format($stats['total_students']) }}</div>
                </div>
                <div class="kpi-icon bg-info bg-opacity-10 text-info">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- الكورسات -->
    <div class="col-12 col-md-4">
        <div class="card dashboard-card">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">الكورسات المنشورة</div>
                    <div class="kpi-value">{{ $stats['published_courses'] }} <small class="text-muted fs-6">/ {{ $stats['total_courses'] }}</small></div>
                </div>
                <div class="kpi-icon" style="background: rgba(99, 102, 241, 0.1); color: #6366f1;">
                    <i class="fas fa-book"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- الدروس -->
    <div class="col-12 col-md-4">
        <div class="card dashboard-card">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">إجمالي الدروس</div>
                    <div class="kpi-value">{{ number_format($stats['total_lessons']) }}</div>
                </div>
                <div class="kpi-icon" style="background: rgba(236, 72, 153, 0.1); color: #ec4899;">
                    <i class="fas fa-play-circle"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- التقييم -->
    <div class="col-12 col-md-4">
        <div class="card dashboard-card">
            <div class="card-body p-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="kpi-label">متوسط التقييم</div>
                    <div class="kpi-value">
                        {{ $stats['avg_rating'] }}
                        <small class="text-muted fs-6"><i class="fas fa-star text-warning"></i> ({{ $stats['total_reviews'] }} تقييم)</small>
                    </div>
                </div>
                <div class="kpi-icon" style="background: rgba(245, 158, 11, 0.1); color: #f59e0b;">
                    <i class="fas fa-star-half-alt"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ======================= Charts + Balance ======================= -->
<h4 class="section-title">أرباحك ومبيعاتك (آخر 30 يوم)</h4>
<div class="row g-4 mb-4">
    <!-- Earnings Chart -->
    <div class="col-12 col-lg-8">
        <div class="card dashboard-card">
            <div class="card-body p-4">
                <h6 class="fw-bold text-muted mb-4">حركة الأرباح (USD)</h6>
                <div style="position: relative; height: 350px; width: 100%;">
                    <canvas id="earningsChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Balance + Sales Chart -->
    <div class="col-12 col-lg-4 d-flex flex-column gap-4">
        <!-- Balance Card -->
        <div class="card dashboard-card">
            <div class="card-body p-4">
                <div class="balance-card-inner text-center">
                    <div class="balance-label"><i class="fas fa-wallet ms-1"></i> رصيدك المتاح للسحب</div>
                    <div class="balance-value mt-2">${{ number_format($stats['available_balance'], 2) }}</div>
                    <a href="{{ route('instructor.wallet.index') }}" class="btn btn-light btn-sm fw-bold mt-3 rounded-pill px-4">
                        عرض المحفظة <i class="fas fa-arrow-left ms-1"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Sales Chart -->
        <div class="card dashboard-card flex-grow-1">
            <div class="card-body p-4">
                <h6 class="fw-bold text-muted mb-4">حركة المبيعات</h6>
                <div style="position: relative; height: 200px; width: 100%;">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ======================= Top Courses + Latest Reviews ======================= -->
<div class="row g-4 mb-4">
    <!-- Top Courses -->
    <div class="col-12 col-lg-7">
        <h4 class="section-title">أفضل كورساتك مبيعاً</h4>
        <div class="card dashboard-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern w-100 mb-0">
                        <thead>
                            <tr>
                                <th>اسم الكورس</th>
                                <th class="text-center">المبيعات</th>
                                <th class="text-start">أرباحك</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topCourses as $courseSale)
                            <tr>
                                <td class="fw-bold text-dark">
                                    <i class="fas fa-play-circle text-primary ms-2 opacity-50"></i>
                                    {{ $courseSale->course?->currentVersion?->title ?? 'كورس غير معروف' }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border px-3 py-2">{{ $courseSale->sales_count }}</span>
                                </td>
                                <td class="text-success fw-bold text-start">${{ number_format($courseSale->earnings, 2) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="text-center py-5 text-muted">
                                <i class="fas fa-chart-bar fa-2x mb-2 d-block opacity-25"></i>لا توجد مبيعات بعد
                            </td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Latest Reviews -->
    <div class="col-12 col-lg-5">
        <h4 class="section-title">آخر التقييمات</h4>
        <div class="card dashboard-card">
            <div class="card-body px-4 py-3">
                @forelse($latestReviews as $review)
                <div class="review-item">
                    <div class="d-flex justify-content-between align-items-start mb-1">
                        <span class="fw-bold text-dark">{{ $review->student->full_name ?? 'طالب' }}</span>
                        <div class="star-rating">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="{{ $i <= round($review->rating) ? 'fas' : 'far' }} fa-star" style="font-size: 0.8rem;"></i>
                            @endfor
                        </div>
                    </div>
                    <div class="text-muted small mb-1 text-truncate" style="max-width: 350px;">
                        <i class="fas fa-book-open ms-1 opacity-50"></i>
                        {{ $review->course?->currentVersion?->title ?? 'كورس' }}
                    </div>
                    @if($review->comment)
                    <p class="text-secondary small mb-0 text-truncate" style="max-width: 350px;">
                        "{{ $review->comment }}"
                    </p>
                    @endif
                </div>
                @empty
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-comments fa-2x mb-2 d-block opacity-25"></i>لا توجد تقييمات بعد
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- ======================= Latest Sales ======================= -->
<h4 class="section-title">أحدث عمليات البيع</h4>
<div class="card dashboard-card mb-5">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern w-100 mb-0">
                <thead>
                    <tr>
                        <th>الوقت/التاريخ</th>
                        <th>الطالب</th>
                        <th>الكورس</th>
                        <th class="text-center">مبلغ الشراء</th>
                        <th class="text-start">حصتك (70%)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestSales as $sale)
                    <tr>
                        <td class="text-muted small">
                            <i class="far fa-clock ms-1"></i> {{ $sale->sale_date->diffForHumans() }}
                            <br><span style="font-size: 0.75rem; opacity: 0.7;">{{ $sale->sale_date->format('Y-m-d h:i A') }}</span>
                        </td>
                        <td class="fw-bold">{{ $sale->student->full_name ?? 'طالب' }}</td>
                        <td>
                            <span class="d-inline-block text-truncate" style="max-width: 220px;">
                                {{ $sale->course?->currentVersion?->title ?? 'كورس غير معروف' }}
                            </span>
                        </td>
                        <td class="text-center fw-bold text-dark">${{ number_format($sale->amount, 2) }}</td>
                        <td class="text-start text-success fw-bold">+ ${{ number_format($sale->instructor_share, 2) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center p-5 text-muted">
                        <i class="fas fa-inbox fa-3x mb-3 d-block opacity-25"></i> لا توجد مبيعات حتى الآن
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ======================= Charts Init ======================= -->
<script>
document.addEventListener("DOMContentLoaded", function() {

    const labels = {!! json_encode($chartLabels) !!};
    const earningsData = {!! json_encode($chartEarningsData) !!};
    const salesData = {!! json_encode($chartSalesData) !!};

    Chart.defaults.font.family = "'Tajawal', 'Segoe UI', sans-serif";
    Chart.defaults.color = '#9ca3af';

    // Earnings Chart
    const ctxEarnings = document.getElementById('earningsChart').getContext('2d');
    let gradient = ctxEarnings.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(79, 70, 229, 0.35)');
    gradient.addColorStop(1, 'rgba(79, 70, 229, 0.0)');

    new Chart(ctxEarnings, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'أرباحك (USD)',
                data: earningsData,
                borderColor: '#4f46e5',
                backgroundColor: gradient,
                borderWidth: 3,
                pointBackgroundColor: '#ffffff',
                pointBorderColor: '#4f46e5',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6,
                fill: true,
                tension: 0.4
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
                        label: function(ctx) { return ' $' + ctx.raw; }
                    }
                }
            },
            scales: {
                y: { beginAtZero: true, grid: { borderDash: [4, 4], color: '#f3f4f6', drawBorder: false } },
                x: { grid: { display: false, drawBorder: false } }
            }
        }
    });

    // Sales Chart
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
                        label: function(ctx) { return ' ' + ctx.raw + ' كورس'; }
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
