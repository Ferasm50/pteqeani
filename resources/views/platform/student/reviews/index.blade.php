@extends('platform.layouts.app')

@section('title', 'تقييماتي - ' . config('app.name', 'تقني'))

@section('content')
<div class="reviews-page bg-light pb-5" style="min-height: 100vh;">
    {{-- Premium Hero Section --}}
    <div class="premium-hero mb-5">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-8 text-white" data-aos="fade-left">
                    <h1 class="display-4 fw-black mb-3 text-white">تقييماتي</h1>
                    <p class="lead opacity-90 mb-0 fs-5">إدارة وتعديل التقييمات التي شاركتها مع مجتمع الطلاب في المنصة.</p>
                </div>
                <div class="col-lg-4 text-lg-start mt-4 mt-lg-0" data-aos="fade-right">
                    <a href="{{ route('student.courses.index') }}" class="btn btn-glass px-4 py-3 fw-bold">
                        <i class="bi bi-collection-play me-2"></i>الذهاب إلى كورساتي
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container" data-aos="fade-up">
        {{-- Notifications --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show premium-card border-0 mb-4 p-3 d-flex align-items-center" role="alert">
                <div class="bg-success bg-opacity-10 p-2 rounded-circle me-3">
                    <i class="bi bi-check-circle-fill text-success"></i>
                </div>
                <div class="fw-bold">{{ session('success') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show premium-card border-0 mb-4 p-3 d-flex align-items-center" role="alert">
                <div class="bg-danger bg-opacity-10 p-2 rounded-circle me-3">
                    <i class="bi bi-x-circle-fill text-danger"></i>
                </div>
                <div class="fw-bold">{{ session('error') }}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($reviews->isEmpty())
            <div class="premium-card text-center py-5 px-4" data-aos="zoom-in">
                <div class="bg-light bg-opacity-50 d-inline-block p-4 rounded-circle mb-4">
                    <i class="bi bi-chat-left-stars display-1 text-primary opacity-25"></i>
                </div>
                <h2 class="fw-bold text-dark mb-3">لم تقم بتقييم أي كورس بعد</h2>
                <p class="text-muted fs-5 mb-4 mx-auto" style="max-width: 500px;">
                    رأيك يساعد الطلاب الآخرين في العثور على أفضل الكورسات. شاركنا تجربتك الآن!
                </p>
                <a href="{{ route('student.courses.index') }}" class="btn btn-premium px-5 py-3">
                    تصفح كورساتي للتقييم
                </a>
            </div>
        @else
            <div class="premium-card overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="px-4 py-4 text-muted small fw-bold text-uppercase border-0 bg-light">الكورس</th>
                                <th class="px-4 py-4 text-muted small fw-bold text-uppercase text-center border-0 bg-light">التقييم</th>
                                <th class="px-4 py-4 text-muted small fw-bold text-uppercase border-0 bg-light" style="width: 30%;">التعليق</th>
                                <th class="px-4 py-4 text-muted small fw-bold text-uppercase text-center border-0 bg-light">التاريخ</th>
                                <th class="px-4 py-4 text-muted small fw-bold text-uppercase text-center border-0 bg-light">الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @foreach ($reviews as $review)
                                @php 
                                    $version = $review->course->currentVersion;
                                    $stars = $review->stars_filled;
                                @endphp
                                <tr>
                                    <td class="px-4 py-4">
                                        <div class="d-flex align-items-center">
                                            <div class="course-thumb-wrap me-3">
                                                <img src="{{ $version->thumbnail ? asset('storage/'.$version->thumbnail) : 'https://placehold.co/600x400/f8f9fa/a3a3a3?text=Course' }}" 
                                                     alt="Course" class="rounded-3 shadow-sm" style="width: 70px; height: 50px; object-fit: cover;">
                                            </div>
                                            <div>
                                                <a href="{{ route('courses.show', $review->course_id) }}" class="fw-bold text-dark text-decoration-none hover-text-primary d-block mb-1" style="font-size: 1rem;">
                                                    {{ Str::limit($version->title ?? 'كورس بدون عنوان', 40) }}
                                                </a>
                                                <span class="small text-muted"><i class="bi bi-person me-1"></i>{{ $review->course->instructor->full_name ?? '' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <div class="rating-stars text-warning fs-5 mb-1">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="bi bi-star-fill {{ $i <= $stars ? 'text-warning' : 'text-light opacity-50' }}"></i>
                                            @endfor
                                        </div>
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-2">{{ $review->rating }}.0</span>
                                    </td>
                                    <td class="px-4 py-4">
                                        <div class="p-3 bg-light rounded-3 small text-dark border border-gray-100 italic" style="font-style: italic;">
                                            @if($review->is_hidden)
                                                <span class="text-danger opacity-75"><i class="bi bi-eye-slash-fill me-2"></i>هذا التعليق مخفي بواسطة الإدارة</span>
                                            @else
                                                "{{ \Illuminate\Support\Str::limit($review->comment ?: 'لا يوجد تعليق نصي', 100) }}"
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <div class="fw-bold text-dark small mb-1">{{ $review->created_at->format('Y-m-d') }}</div>
                                        <div class="text-muted opacity-75" style="font-size: 0.75rem;">{{ $review->created_at->format('h:i A') }}</div>
                                    </td>
                                    <td class="px-4 py-4 text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('courses.show', $review->course_id) }}" class="btn-action shadow-sm" title="عرض الكورس">
                                                <i class="bi bi-eye text-primary"></i>
                                            </a>
                                            <button class="btn-action shadow-sm" title="تعديل التقييم"
                                                    data-bs-toggle="modal" data-bs-target="#editReviewModal{{ $review->id }}">
                                                <i class="bi bi-pencil-square text-warning"></i>
                                            </button>
                                            <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('هل أنت متأكد من حذف هذا التقييم نهائياً؟');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn-action shadow-sm" title="حذف">
                                                    <i class="bi bi-trash text-danger"></i>
                                                </button>
                                            </form>
                                        </div>

                                        {{-- Edit Review Modal --}}
                                        <div class="modal fade" id="editReviewModal{{ $review->id }}" tabindex="-1" aria-hidden="true">
                                            <div class="modal-dialog modal-dialog-centered">
                                                <div class="modal-content premium-card border-0 p-2 shadow-lg">
                                                    <div class="modal-header border-0 pb-0">
                                                        <h5 class="modal-title fw-black text-dark"><i class="bi bi-star-half text-warning me-2"></i>تعديل التقييم</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <form action="{{ route('reviews.update', $review->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="modal-body py-4">
                                                            <div class="mb-4 text-center">
                                                                <label class="form-label fw-bold text-dark d-block mb-3">ما تقييمك الجديد للكورس؟</label>
                                                                <div class="star-rating edit-star-rating" data-review-id="{{ $review->id }}">
                                                                    @for($i = 5; $i >= 1; $i--)
                                                                        <input type="radio" id="star{{ $i }}_{{ $review->id }}" name="rating" value="{{ $i }}" {{ $review->rating == $i ? 'checked' : '' }} />
                                                                        <label for="star{{ $i }}_{{ $review->id }}" title="{{ $i }} نجوم"><i class="bi bi-star-fill"></i></label>
                                                                    @endfor
                                                                </div>
                                                            </div>
                                                            <div class="mb-3">
                                                                <label for="comment{{ $review->id }}" class="form-label fw-bold text-dark small mb-2">تحديث التعليق</label>
                                                                <textarea class="form-control rounded-4 bg-light border-0 p-3" id="comment{{ $review->id }}" name="comment" rows="4" placeholder="أخبرنا برأيك وتجربتك...">{{ $review->comment }}</textarea>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer border-0 pt-0">
                                                            <button type="button" class="btn btn-light rounded-pill px-4 py-2" data-bs-dismiss="modal">إلغاء</button>
                                                            <button type="submit" class="btn btn-premium px-5 py-2 btn-save">
                                                                <i class="bi bi-check2 me-1"></i>حفظ التعديلات
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pagination --}}
            @if ($reviews->hasPages())
                <div class="mt-5 d-flex justify-content-center">
                    {{ $reviews->links() }}
                </div>
            @endif
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
:root {
    --accent: #2563eb;
    --accent-dark: #1e40af;
}

.fw-black { font-weight: 900 !important; }
.premium-hero {
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    position: relative;
    overflow: hidden;
}
.premium-hero::before {
    content: '';
    position: absolute;
    top: -50px;
    left: -50px;
    width: 200px;
    height: 200px;
    background: var(--accent);
    filter: blur(100px);
    opacity: 0.3;
}

.premium-card {
    background: #ffffff;
    border-radius: 24px;
    border: 1px solid rgba(0,0,0,0.02);
    box-shadow: 0 10px 40px rgba(0,0,0,0.04);
}

.btn-premium {
    background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%);
    color: white;
    border: none;
    border-radius: 50px;
    font-weight: 700;
    transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
    box-shadow: 0 8px 20px rgba(37, 99, 235, 0.25);
}
.btn-premium:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 25px rgba(37, 99, 235, 0.35);
    color: white;
}

.btn-glass {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: white;
    border-radius: 50px;
    transition: all 0.3s ease;
}
.btn-glass:hover {
    background: rgba(255, 255, 255, 0.2);
    color: white;
    transform: translateY(-2px);
}

.btn-action {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    background: white;
    border: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    text-decoration: none;
}
.btn-action:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 15px rgba(0,0,0,0.05);
    background: #f8fafc;
}

.course-thumb-wrap {
    transition: transform 0.3s ease;
}
tr:hover .course-thumb-wrap {
    transform: scale(1.05);
}

.hover-text-primary:hover { color: var(--accent) !important; }

/* Star Rating */
.star-rating {
    display: inline-flex;
    flex-direction: row-reverse;
    justify-content: center;
}
.star-rating input { display: none; }
.star-rating label {
    color: #e2e8f0;
    font-size: 2.5rem;
    padding: 0 0.1rem;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
}
.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label {
    color: #ffc107;
    transform: scale(1.15);
    filter: drop-shadow(0 4px 10px rgba(255, 193, 7, 0.3));
}

.modal-content {
    backdrop-filter: blur(20px);
    background: rgba(255, 255, 255, 0.95) !important;
}

table thead th {
    letter-spacing: 0.5px;
}

tr {
    transition: background-color 0.2s ease;
}
tr:hover {
    background-color: #fbfcfe !important;
}

[dir="rtl"] .modal-header .btn-close {
    margin: -0.5rem auto -0.5rem -0.5rem;
}
</style>
@endpush

@push('scripts')
<script>
document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function() {
        if(this.querySelector('.btn-save')) {
            const btn = this.querySelector('.btn-save');
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>جاري الحفظ...';
            btn.disabled = true;
        }
    });
});
</script>
@endpush

