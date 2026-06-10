@extends('admin.layouts.dashboard')

@section('title', 'إدارة التقييمات | لوحة الأدمن')

@section('content')
<main id="main" class="main">

    <div class="pagetitle mb-4">
        <h1>إدارة التقييمات الشاملة</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.home') }}">الرئيسية</a></li>
                <li class="breadcrumb-item active">التقييمات</li>
            </ol>
        </nav>
    </div>

    <!-- الإحصائيات العلوية -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card info-card revenue-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title text-muted fw-bold">إجمالي التقييمات <span>| المنصة</span></h5>
                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary">
                            <i class="fas fa-comment-dots fs-3"></i>
                        </div>
                        <div class="ps-3">
                            <h6 class="fw-bold fs-2 mb-0">{{ $totalReviews }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card info-card sales-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title text-muted fw-bold">متوسط التقييم <span>| العام</span></h5>
                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning">
                            <i class="fas fa-star-half-alt fs-3"></i>
                        </div>
                        <div class="ps-3">
                            <h6 class="fw-bold fs-2 mb-0">{{ $avgPlatformRating }}</h6>
                            <div class="rating-stars text-warning small mt-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= round($avgPlatformRating) ? 'text-warning' : 'text-light' }}"></i>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card info-card customers-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title text-muted fw-bold">تقييمات <span>| هذا الشهر</span></h5>
                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-success bg-opacity-10 text-success">
                            <i class="fas fa-chart-line fs-3"></i>
                        </div>
                        <div class="ps-3">
                            <h6 class="fw-bold fs-2 mb-0">+{{ $reviewsThisMonth }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-1"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- الفلترة والبحث والجدول -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-4 gap-3">
                <h5 class="card-title m-0 fw-bold">سجل تقييمات الطلاب</h5>
                
                <form action="{{ route('admin.reviews.index') }}" method="GET" class="d-flex gap-2 flex-wrap" id="filterForm">
                    <!-- بحث سريع -->
                    <div class="input-group input-group-sm" style="max-width: 250px;">
                        <input type="text" name="search" class="form-control rounded-start-pill ps-3" placeholder="ابحث بكورس أو طالب..." value="{{ request('search') }}">
                        <button class="btn btn-outline-primary rounded-end-pill px-3" type="submit"><i class="fas fa-search"></i></button>
                    </div>

                    <!-- الفلاتر -->
                    <select name="filter" class="form-select form-select-sm rounded-pill px-3 w-auto" onchange="document.getElementById('filterForm').submit()">
                        <option value="all" {{ request('filter') == 'all' ? 'selected' : '' }}>كل التقييمات</option>
                        <option value="high" {{ request('filter') == 'high' ? 'selected' : '' }}>تقييمات عالية (4-5)</option>
                        <option value="low" {{ request('filter') == 'low' ? 'selected' : '' }}>تقييمات منخفضة (1-2)</option>
                    </select>

                    @if(request()->hasAny(['search', 'filter']))
                        <a href="{{ route('admin.reviews.index') }}" class="btn btn-light btn-sm rounded-pill text-danger px-3"><i class="fas fa-times me-1"></i>مسح الفلاتر</a>
                    @endif
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col" style="width: 20%;">الكورس</th>
                            <th scope="col">المدرب</th>
                            <th scope="col">الطالب</th>
                            <th scope="col" style="width: 25%;">التقييم / التعليق</th>
                            <th scope="col">التاريخ</th>
                            <th scope="col" class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reviews as $review)
                        <tr>
                            <td>
                                <span class="fw-bold text-dark text-wrap" style="display: inline-block;">
                                    {{ $review->course->currentVersion?->title ?? 'بدون عنوان' }}
                                </span>
                            </td>
                            <td>
                                <span class="text-muted small fw-medium">{{ $review->course->instructor->full_name }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $review->student->profile_picture ? asset('storage/'.$review->student->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($review->student->full_name) }}" 
                                         alt="Profile" class="rounded-circle me-2" width="32" height="32">
                                    <span class="fw-medium text-dark small">{{ $review->student->full_name }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="text-warning small text-nowrap mb-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $review->rating ? 'text-warning' : 'text-light shadow-none' }}"></i>
                                    @endfor
                                    @if($review->is_hidden)
                                        <span class="badge bg-danger ms-2" style="font-size: 0.65rem;">مخفي</span>
                                    @endif
                                </div>
                                <p class="text-muted small mb-0 lh-sm text-wrap {{ $review->is_hidden ? 'text-decoration-line-through opacity-50' : '' }}" style="max-height: 45px; overflow-y: auto;">
                                    {{ $review->comment ?: 'لا يوجد تعليق' }}
                                </p>
                            </td>
                            <td>
                                <span class="text-muted small text-nowrap">{{ $review->created_at->format('Y-m-d') }}</span>
                            </td>
                            <td class="text-center">
                                <div class="d-inline-flex gap-1">
                                    <!-- زر الإخفاء / الإظهار -->
                                    <form action="{{ route('admin.reviews.toggle_visibility', $review->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm px-2 rounded-2 {{ $review->is_hidden ? 'btn-success' : 'btn-warning' }}" 
                                                title="{{ $review->is_hidden ? 'إظهار التعليق' : 'إخفاء التعليق' }}">
                                            <i class="fas {{ $review->is_hidden ? 'fa-eye' : 'fa-eye-slash' }}"></i>
                                        </button>
                                    </form>

                                    <!-- زر الحذف -->
                                    <button type="button" class="btn btn-sm btn-danger px-2 rounded-2" 
                                            onclick="confirmDelete('{{ route('admin.reviews.destroy', $review->id) }}')" title="حذف بالكامل">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="fas fa-comment-slash fs-1 d-block mb-3 opacity-50"></i>
                                لا توجد تقييمات مطابقة للبحث أو الفلتر.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $reviews->links('pagination::bootstrap-5') }}
            </div>

        </div>
    </div>

</main>

<!-- Delete Form (Hidden) -->
<form id="delete-form" action="" method="POST" class="d-none">
    @csrf
    @method('DELETE')
</form>
@endsection

@push('scripts')
<script>
    function confirmDelete(url) {
        if (confirm('هل أنت متأكد من حذف هذا التقييم بشكل نهائي؟ (سيتم حذف التقييم والتعليق معاً وسيؤثر على متوسط تقييم الكورس)')) {
            document.getElementById('delete-form').action = url;
            document.getElementById('delete-form').submit();
        }
    }
</script>
@endpush
