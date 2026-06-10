@extends('instructor.layouts.dashboard')

@section('title', 'إدارة التقييمات | لوحة المدرب')

@section('content')
<main id="main" class="main">

    <div class="pagetitle mb-4">
        <h1>إدارة التقييمات</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('instructor.home') }}">الرئيسية</a></li>
                <li class="breadcrumb-item active">التقييمات</li>
            </ol>
        </nav>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card info-card revenue-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title text-muted fw-bold">إجمالي التقييمات</h5>
                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-chat-right-text fs-3"></i>
                        </div>
                        <div class="ps-3">
                            <h6 class="fw-bold fs-2 mb-0">{{ $totalReviews }}</h6>
                            <span class="text-muted small pt-2 ps-1">لكل الكورسات</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card info-card sales-card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title text-muted fw-bold">متوسط التقييم العام</h5>
                    <div class="d-flex align-items-center">
                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-star-fill fs-3"></i>
                        </div>
                        <div class="ps-3">
                            <h6 class="fw-bold fs-2 mb-0">{{ $avgRating }}</h6>
                            <div class="rating-stars text-warning small mt-1">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="bi bi-star-fill {{ $i <= round($avgRating) ? '' : 'text-light' }}"></i>
                                @endfor
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="card-title text-muted fw-bold mb-3 p-0">توزيع التقييمات</h5>
                    @if($totalReviews > 0)
                        @for($i = 5; $i >= 1; $i--)
                            <div class="d-flex align-items-center mb-2">
                                <span class="text-dark small fw-bold me-2" style="width: 25px;">{{ $i }} <i class="bi bi-star-fill text-warning"></i></span>
                                <div class="progress flex-grow-1" style="height: 6px; background-color: #f1f5f9;">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $starDistribution[$i]['percent'] }}%"></div>
                                </div>
                                <span class="text-muted small ms-2" style="width: 30px; font-size: 0.75rem;">{{ $starDistribution[$i]['count'] }}</span>
                            </div>
                        @endfor
                    @else
                        <div class="text-muted text-center mt-3">لا توجد بيانات</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Filters and Table -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4">
                <h5 class="card-title m-0 fw-bold">جميع التقييمات</h5>
                
                <form action="{{ route('instructor.reviews.index') }}" method="GET" class="d-flex gap-2 mt-3 mt-md-0" id="filterForm">
                    <select name="rating" class="form-select form-select-sm rounded-pill px-3" onchange="document.getElementById('filterForm').submit()">
                        <option value="">كل التقييمات</option>
                        @for($i=5; $i>=1; $i--)
                            <option value="{{ $i }}" {{ request('rating') == $i ? 'selected' : '' }}>{{ $i }} نجوم</option>
                        @endfor
                    </select>

                    <select name="sort" class="form-select form-select-sm rounded-pill px-3" onchange="document.getElementById('filterForm').submit()">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>الأحدث</option>
                        <option value="highest" {{ request('sort') == 'highest' ? 'selected' : '' }}>الأعلى تقييماً</option>
                        <option value="lowest" {{ request('sort') == 'lowest' ? 'selected' : '' }}>الأقل تقييماً</option>
                    </select>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">الكورس</th>
                            <th scope="col">الطالب</th>
                            <th scope="col">التقييم</th>
                            <th scope="col" style="width: 40%;">التعليق</th>
                            <th scope="col">التاريخ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($reviews as $review)
                        <tr>
                            <td>
                                <span class="fw-bold text-dark text-wrap" style="max-width: 200px; display: inline-block;">
                                    {{ $review->course->currentVersion?->title ?? 'بدون عنوان' }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $review->student->profile_picture ? asset('storage/'.$review->student->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($review->student->full_name) }}" 
                                         alt="Profile" class="rounded-circle me-2" width="35" height="35">
                                    <span class="fw-medium text-dark">{{ $review->student->full_name }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="text-warning small text-nowrap">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star-fill {{ $i <= $review->rating ? '' : 'text-light' }}"></i>
                                    @endfor
                                </div>
                            </td>
                            <td>
                                @if($review->is_hidden)
                                    <span class="fst-italic text-danger small"><i class="bi bi-eye-slash me-1"></i>التعليق محجوب بواسطة الإدارة</span>
                                @else
                                    <p class="text-muted small mb-0 lh-base text-wrap pe-3" style="max-width: 350px;">
                                        {{ $review->comment ?: 'بدون تعليق' }}
                                    </p>
                                @endif
                            </td>
                            <td>
                                <span class="text-muted small text-nowrap">{{ $review->created_at->format('Y-m-d') }}</span><br>
                                <span class="text-muted" style="font-size: 11px;">{{ $review->created_at->format('h:i A') }}</span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-chat-square-text fs-1 d-block mb-3 opacity-50"></i>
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
@endsection
