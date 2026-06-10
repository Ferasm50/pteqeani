@extends('platform.layouts.app')

@php 
    $version = $course->currentVersion; 
    $lessonsCount = $version->sections->sum(fn($s) => $s->lessons->count());
    $duration = $version->sections->sum(fn($s) => $s->lessons->sum('duration'));
    $hours = floor($duration / 60);
    $mins = $duration % 60;
    
    // إحصائيات التقييم
    $reviewsCount = $course->reviews_count ?? 0;
    $avgRating = $course->avg_rating ?? 0;
    $ratingStats = [];
    if ($reviewsCount > 0) {
        for ($i = 5; $i >= 1; $i--) {
            $count = $course->reviews()->where('rating', $i)->count();
            $ratingStats[$i] = [
                'count' => $count,
                'percent' => round(($count / $reviewsCount) * 100)
            ];
        }
    } else {
        for ($i = 5; $i >= 1; $i--) {
            $ratingStats[$i] = ['count' => 0, 'percent' => 0];
        }
    }
    $userReview = auth()->check() ? \App\Models\Review::where('course_id', $course->id)->where('student_id', auth()->id())->first() : null;
    $isApprovedStudent = auth()->check() && $studentTransaction && $studentTransaction->status === 'approved';
@endphp

@section('title', $version->title . ' - ' . config('app.name', 'تقني'))

@section('content')

{{-- ================= PREMIUM HERO SECTION ================= --}}
<section class="courses-premium-hero position-relative py-5 overflow-hidden mb-5">
    {{-- Animated Gradient Overlay --}}
    <div class="hero-gradient-overlay position-absolute top-0 start-0 w-100 h-100 z-0"></div>
    
    {{-- Glow Elements --}}
    <div class="position-absolute z-0 glow-shape glow-1"></div>
    <div class="position-absolute z-0 glow-shape glow-2"></div>

    <div class="container position-relative z-1 py-4" data-aos="fade-down">
        <div class="row">
            {{-- Course Info --}}
            <div class="col-lg-8 pe-lg-5 mb-4 mb-lg-0">
                <nav aria-label="breadcrumb" class="mb-4">
                    <ol class="breadcrumb bg-white bg-opacity-10 backdrop-blur rounded-pill d-inline-flex px-3 py-2 shadow-sm border border-white border-opacity-20">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-white-50 text-decoration-none hover-white"><i class="bi bi-house-door-fill me-1"></i>الرئيسية</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('courses.index') }}" class="text-white-50 text-decoration-none hover-white">الكورسات</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('courses.index', ['category' => $course->category_id]) }}" class="text-white text-decoration-none fw-bold">{{ $course->category->name ?? 'عام' }}</a></li>
                    </ol>
                </nav>
                
                <h1 class="display-5 fw-black text-white mb-4 lh-base text-shadow">{{ $version->title }}</h1>
                <p class="lead text-white opacity-85 mb-5 pe-lg-5 fw-light">
                    {{ $version->description ?? 'انضم إلينا في هذا الكورس الشامل لاكتساب مهارات جديدة وتطوير قدراتك بطرق عملية ومبتكرة تلبي احتياجات سوق العمل الحالي.' }}
                </p>

                <div class="d-flex flex-wrap align-items-center gap-4 text-white">
                    <div class="d-flex align-items-center bg-white bg-opacity-10 backdrop-blur rounded-pill px-3 py-2 border border-white border-opacity-20">
                        <div class="rating-stars text-warning fs-6 me-2" title="{{ number_format($avgRating, 1) }} من 5">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star-fill {{ $i <= round($avgRating) ? 'text-warning' : 'text-white-50' }}"></i>
                            @endfor
                        </div>
                        <span class="fs-6 fw-bold">{{ $avgRating > 0 ? number_format($avgRating, 1) : 'جديد' }}</span>
                        <span class="text-white-50 ms-2 small">({{ $reviewsCount }} تقييم)</span>
                    </div>
                    
                    <div class="d-flex align-items-center bg-white bg-opacity-10 backdrop-blur rounded-pill px-3 py-2 border border-white border-opacity-20">
                        <i class="bi bi-people-fill text-primary me-2 fs-5"></i> 
                        <span class="fw-bold small">{{ $course->students_count ?? 0 }} طالب مسجل</span>
                    </div>

                    <div class="d-flex align-items-center bg-white bg-opacity-10 backdrop-blur rounded-pill px-3 py-2 border border-white border-opacity-20">
                        <i class="bi bi-translate text-success me-2 fs-5"></i> 
                        <span class="fw-bold small">العربية</span>
                    </div>
                </div>

                <div class="mt-5 d-flex align-items-center">
                    <a href="{{ route('instructors.show', $course->instructor_id) }}" class="d-flex align-items-center text-decoration-none instructor-hover-card p-2 pe-4 rounded-pill border border-white border-opacity-20 bg-white bg-opacity-10 backdrop-blur transition-300">
                        <img src="{{ $course->instructor->profile_picture ? asset('storage/'.$course->instructor->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($course->instructor->full_name) }}" 
                            class="rounded-circle border border-2 border-white object-fit-cover shadow-sm ms-3" width="50" height="50" alt="{{ $course->instructor->full_name }}">
                        <div>
                            <span class="text-white-50 small d-block mb-0">تقديم المدرب المعتمد</span>
                            <span class="text-white fw-bold fs-6">{{ $course->instructor->full_name }}</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= MAIN CONTENT & SIDEBAR ================= --}}
<section class="course-details pb-5" style="margin-top: -30px; position: relative; z-index: 10;">
    <div class="container max-w-container">
        <div class="row g-5">
            
            {{-- Main Content (Right) --}}
            <div class="col-lg-8" data-aos="fade-up" data-aos-delay="100">
                
                {{-- Premium Tabs Navigation --}}
                <div class="bg-white rounded-pills shadow-sm border border-light p-2 mb-4 sticky-top z-2" style="top: 80px;">
                    <ul class="nav nav-pills nav-fill premium-nav-pills gap-2" id="courseTabs">
                        <li class="nav-item">
                            <a href="#about-pane" class="nav-link active rounded-pill fw-bold pb-2 pt-2"><i class="bi bi-info-circle me-1"></i> نظرة عامة</a>
                        </li>
                        <li class="nav-item">
                            <a href="#curriculum-pane" class="nav-link rounded-pill fw-bold pb-2 pt-2"><i class="bi bi-book-half me-1"></i> المنهج</a>
                        </li>
                        <li class="nav-item">
                            <a href="#instructor-pane" class="nav-link rounded-pill fw-bold pb-2 pt-2"><i class="bi bi-person-badge me-1"></i> المدرب</a>
                        </li>
                        <li class="nav-item">
                            <a href="#reviews-pane" class="nav-link rounded-pill fw-bold pb-2 pt-2"><i class="bi bi-star-half me-1"></i> التقييمات</a>
                        </li>
                    </ul>
                </div>

                <div id="courseContentSections">
                    {{-- Section: نظرة عامة --}}
                    <div id="about-pane" class="course-section" style="scroll-margin-top: 140px;">
                        <div class="card border-0 shadow-sm rounded-4 mb-5 bg-white overflow-hidden">
                            <div class="card-body p-4 p-md-5">
                                <h4 class="fw-bold text-dark mb-4 border-bottom border-light pb-3"><i class="bi bi-card-text text-primary me-2"></i>عن هذا الكورس</h4>
                                <div class="text-muted lh-lg fs-5 fw-light">
                                    {{ $version->description ?? 'لا يوجد وصف متاح حالياً.' }}
                                </div>

                                <div class="mt-5 p-4 bg-primary bg-opacity-10 rounded-4 border border-primary border-opacity-10">
                                    <h5 class="fw-bold text-dark mb-3">ماذا ستتعلم في هذا الكورس؟</h5>
                                    <div class="row g-3">
                                        {{-- Examples for what you'll learn --}}
                                        <div class="col-md-6 d-flex align-items-start">
                                            <i class="bi bi-check-circle-fill text-success fs-5 me-2 mt-1"></i>
                                            <span class="text-muted fw-medium">اكتساب مهارات احترافية تلبي احتياجات سوق العمل.</span>
                                        </div>
                                        <div class="col-md-6 d-flex align-items-start">
                                            <i class="bi bi-check-circle-fill text-success fs-5 me-2 mt-1"></i>
                                            <span class="text-muted fw-medium">تطبيق عملي خطوة بخطوة لمشاريع حقيقية.</span>
                                        </div>
                                        <div class="col-md-6 d-flex align-items-start">
                                            <i class="bi bi-check-circle-fill text-success fs-5 me-2 mt-1"></i>
                                            <span class="text-muted fw-medium">فهم الأساسيات والمبادئ المتقدمة بعمق الممارسة.</span>
                                        </div>
                                        <div class="col-md-6 d-flex align-items-start">
                                            <i class="bi bi-check-circle-fill text-success fs-5 me-2 mt-1"></i>
                                            <span class="text-muted fw-medium">الحصول على شهادة إتمام موثقة لدعم سيرتك الذاتية.</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Section: المنهج --}}
                    <div id="curriculum-pane" class="course-section" style="scroll-margin-top: 140px;">
                        <div class="card border-0 shadow-sm rounded-4 bg-white mb-5">
                            <div class="card-body p-4 p-md-5">
                                <div class="d-flex justify-content-between align-items-center border-bottom border-light pb-3 mb-4">
                                    <h4 class="fw-bold text-dark mb-0"><i class="bi bi-journal-album text-primary me-2"></i>محتوى الكورس</h4>
                                    <span class="text-primary fw-bold bg-primary bg-opacity-10 px-3 py-1 rounded-pill small">{{ $version->sections->count() }} أقسام • {{ $lessonsCount }} درس • {{ $hours ? $hours.'س ' : '' }}{{ $mins }}د</span>
                                </div>

                                <div class="accordion accordion-flush curriculum-accordion" id="curriculumAccordion">
                                    @forelse($version->sections as $index => $section)
                                        <div class="accordion-item border border-light rounded-4 mb-3 overflow-hidden bg-white shadow-sm transition-300">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button {{ $index !== 0 ? 'collapsed' : '' }} bg-light bg-opacity-50 fw-bold text-dark py-3 px-4" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSection{{ $section->id }}">
                                                    <div class="d-flex align-items-center w-100 pe-3">
                                                        <i class="bi bi-folder2-open ms-2 text-primary fs-4"></i>
                                                        <span class="fs-5">{{ $section->title }}</span>
                                                        <span class="badge bg-white text-dark border border-gray-200 ms-auto fw-bold rounded-pill shadow-sm px-3 py-2">{{ $section->lessons->count() }} دروس</span>
                                                    </div>
                                                </button>
                                            </h2>
                                            <div id="collapseSection{{ $section->id }}" class="accordion-collapse collapse {{ $index === 0 ? 'show' : '' }}" data-bs-parent="#curriculumAccordion">
                                                <div class="accordion-body p-0">
                                                    <ul class="list-group list-group-flush border-top border-light">
                                                        @forelse($section->lessons as $lesson_idx => $lesson)
                                                            <li class="list-group-item d-flex justify-content-between align-items-center px-4 py-3 bg-white border-bottom border-light hover-bg-light transition-300">
                                                                <div class="d-flex align-items-center">
                                                                    <div class="icon-circle bg-primary bg-opacity-10 text-primary ms-3 d-flex align-items-center justify-content-center rounded-circle" style="width: 35px; height: 35px;">
                                                                        <i class="bi bi-play-fill fs-5"></i>
                                                                    </div>
                                                                    <span class="text-dark fw-medium">{{ $lesson->title }}</span>
                                                                </div>
                                                                @if($lesson->duration)
                                                                    <span class="badge bg-light text-secondary border font-monospace px-2 py-1">{{ floor($lesson->duration / 60) }}:{{ str_pad($lesson->duration % 60, 2, '0', STR_PAD_LEFT) }}</span>
                                                                @endif
                                                            </li>
                                                        @empty
                                                            <li class="list-group-item text-muted text-center py-4 bg-light bg-opacity-50">لا توجد دروس في هذا القسم حالياً</li>
                                                        @endforelse
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center py-5 text-muted border border-dashed rounded-4 bg-light">
                                            <i class="bi bi-cone-striped fs-1 d-block mb-3 text-warning"></i>
                                            <h5 class="fw-bold">لا يوجد محتوى حالي</h5>
                                            <p class="mb-0">المدرب يعمل على إضافة الدروس قريباً.</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Section: المدرب --}}
                    <div id="instructor-pane" class="course-section" style="scroll-margin-top: 140px;">
                         <div class="card border-0 shadow-sm rounded-4 bg-white mb-5">
                            <div class="card-body p-4 p-md-5">
                                <h4 class="fw-bold text-dark mb-4 border-bottom border-light pb-3"><i class="bi bi-person-hearts text-primary me-2"></i>عن المدرب</h4>
                                <div class="d-flex flex-column flex-md-row align-items-center align-items-md-start text-center text-md-start">
                                    <div class="flex-shrink-0 ms-md-4 mb-4 mb-md-0 position-relative">
                                        <div class="avatar-frame border border-4 border-white shadow-lg overflow-hidden rounded-circle" style="width: 140px; height: 140px;">
                                            <img src="{{ $course->instructor->profile_picture ? asset('storage/'.$course->instructor->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($course->instructor->full_name) }}" 
                                                 alt="{{ $course->instructor->full_name }}" class="w-100 h-100 object-fit-cover">
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h3 class="fw-bold text-dark mb-1">{{ $course->instructor->full_name }}</h3>
                                        <p class="text-primary fw-bold mb-3">مدرب معتمد في منصة تقني</p>
                                        <div class="d-flex justify-content-center justify-content-md-start gap-4 mb-4">
                                            <div class="text-center">
                                                <div class="fw-black h4 text-dark mb-0"><i class="bi bi-star-fill text-warning me-1"></i>{{ number_format($course->instructor->reviews_avg_rating ?? 5, 1) }}</div>
                                                <small class="text-muted fw-bold">تقييم المدرب</small>
                                            </div>
                                            <div class="text-center">
                                                <div class="fw-black h4 text-dark mb-0"><i class="bi bi-people-fill text-info me-1"></i>{{ $course->instructor->enrollments_count ?? rand(100,500) }}</div>
                                                <small class="text-muted fw-bold">إجمالي الطلاب</small>
                                            </div>
                                            <div class="text-center">
                                                <div class="fw-black h4 text-dark mb-0"><i class="bi bi-play-btn-fill text-success me-1"></i>{{ $course->instructor->courses()->where('is_published', true)->count() }}</div>
                                                <small class="text-muted fw-bold">كورس حصري</small>
                                            </div>
                                        </div>
                                        <p class="text-muted lh-lg mb-4">
                                            {{ $course->instructor->bio ?? 'مدرب محترف يتمتع بخبرة واسعة في مجال تخصصه. يسعى دائماً لتقديم محتوى تعليمي هادف وعملي يساعد الطلاب على تحقيق أهدافهم المهنية وبناء مستقبل مشرق.' }}
                                        </p>
                                        <a href="{{ route('instructors.show', $course->instructor_id) }}" class="btn btn-outline-primary rounded-pill px-4 fw-bold">
                                            عرض تفاصيل المدرب وكافة كورساته
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Section: التقييمات --}}
                    <div id="reviews-pane" class="course-section" style="scroll-margin-top: 140px;">
                        <div class="card border-0 shadow-sm rounded-4 bg-white mb-5" id="reviews-section">
                            <div class="card-body p-4 p-md-5">
                                <h4 class="fw-bold text-dark mb-4 border-bottom border-light pb-3"><i class="bi bi-stars text-warning me-2"></i>تقييمات الطلاب الحقيقية</h4>

                                <div class="row mb-5 align-items-center bg-light bg-opacity-50 rounded-4 p-4 border border-light">
                                    <div class="col-md-4 text-center mb-4 mb-md-0 border-end border-light">
                                        <h1 class="display-1 fw-bold text-dark lh-1 mb-2">{{ $avgRating > 0 ? number_format($avgRating, 1) : '0' }}</h1>
                                        <div class="rating-stars text-warning fs-3 mb-2">
                                            @for($i = 1; $i <= 5; $i++)
                                                <i class="bi bi-star-fill {{ $i <= round($avgRating) ? 'text-warning' : 'text-secondary opacity-25' }}"></i>
                                            @endfor
                                        </div>
                                        <span class="text-primary fw-bold bg-primary bg-opacity-10 px-3 py-1 rounded-pill">{{ $reviewsCount }} تقييم معتمد</span>
                                    </div>
                                    <div class="col-md-8 ps-md-4">
                                        @if($reviewsCount > 0)
                                            @for($i = 5; $i >= 1; $i--)
                                                <div class="d-flex align-items-center mb-2">
                                                    <div class="text-dark small fw-bold text-end" style="width: 50px;">
                                                        @for($s=1; $s<=$i; $s++) <i class="bi bi-star-fill text-warning" style="font-size: 8px;"></i> @endfor
                                                    </div>
                                                    <div class="progress flex-grow-1 mx-3 rounded-pill" style="height: 12px; background-color: #e2e8f0;">
                                                        <div class="progress-bar bg-warning rounded-pill" role="progressbar" style="width: {{ $ratingStats[$i]['percent'] }}%" aria-valuenow="{{ $ratingStats[$i]['percent'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                                                    </div>
                                                    <span class="text-muted small fw-bold" style="width: 40px;">{{ $ratingStats[$i]['percent'] }}%</span>
                                                </div>
                                            @endfor
                                        @else
                                            <div class="text-center text-muted">
                                                <i class="bi bi-patch-exclamation display-4 text-secondary opacity-50 mb-3 d-block"></i>
                                                كونك أول المقيّمين سيكون شرفاً لنا!
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                {{-- فورم التقييم (إذا كان طالبا ولم يقيم) --}}
                                @if($isApprovedStudent)
                                    <div class="bg-primary bg-opacity-10 border border-primary border-opacity-25 p-4 rounded-4 mb-5 text-center shadow-sm">
                                        @if($userReview)
                                            <h5 class="fw-bold text-primary mb-3">شكراً لتقييمك هذا الكورس! 🌟</h5>
                                            <a href="{{ route('student.reviews.index') }}" class="btn btn-primary rounded-pill px-5 fw-bold shadow"><i class="bi bi-pencil-square me-2"></i>تعديل رأيك</a>
                                        @else
                                            <h5 class="fw-bold mb-3 text-dark">نطمح لمعرفة رأيك كطالب معتمد لدينا</h5>
                                            <form action="{{ route('reviews.store', $course->id) }}" method="POST" class="mx-auto" style="max-width: 500px;">
                                                @csrf
                                                <div class="mb-3 d-flex justify-content-center">
                                                    <div class="star-rating bg-white px-4 py-2 rounded-pill shadow-sm border border-light">
                                                        <input type="radio" id="st5" name="rating" value="5" required />
                                                        <label for="st5"><i class="bi bi-star-fill"></i></label>
                                                        <input type="radio" id="st4" name="rating" value="4" />
                                                        <label for="st4"><i class="bi bi-star-fill"></i></label>
                                                        <input type="radio" id="st3" name="rating" value="3" />
                                                        <label for="st3"><i class="bi bi-star-fill"></i></label>
                                                        <input type="radio" id="st2" name="rating" value="2" />
                                                        <label for="st2"><i class="bi bi-star-fill"></i></label>
                                                        <input type="radio" id="st1" name="rating" value="1" />
                                                        <label for="st1"><i class="bi bi-star-fill"></i></label>
                                                    </div>
                                                </div>
                                                <div class="mb-3">
                                                    <textarea name="comment" rows="3" class="form-control rounded-4 border-light shadow-sm" placeholder="أخبرنا عن تجربتك ومدى استفادتك من هذا الكورس..."></textarea>
                                                </div>
                                                <button type="submit" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow">نشر التقييم</button>
                                            </form>
                                        @endif
                                    </div>
                                @endif

                                {{-- التعليقات --}}
                                <div class="reviews-list">
                                    @forelse($course->reviews()->latest()->take(5)->get() as $review)
                                        <div class="card border-0 bg-light bg-opacity-50 rounded-4 mb-3 p-4 border border-light hover-shadow-sm transition-300">
                                            <div class="d-flex flex-column flex-sm-row">
                                                <img src="{{ $review->student->profile_picture ? asset('storage/'.$review->student->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($review->student->full_name) }}" 
                                                    class="rounded-circle ms-0 ms-sm-3 mb-3 mb-sm-0 border border-2 border-white shadow-sm" width="55" height="55" alt="{{ $review->student->full_name }}">
                                                <div class="flex-grow-1">
                                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                                        <h6 class="fw-bold text-dark mb-0">{{ $review->student->full_name }}</h6>
                                                        <span class="text-muted small fw-medium bg-white px-2 py-1 rounded-pill shadow-sm">{{ $review->created_at->diffForHumans() }}</span>
                                                    </div>
                                                    <div class="text-warning small mb-3">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <i class="bi bi-star-fill {{ $i <= $review->rating ? '' : 'text-secondary opacity-25' }}"></i>
                                                        @endfor
                                                    </div>
                                                    <p class="text-muted mb-0 fw-medium" style="font-size: 0.95rem;">
                                                        @if($review->is_hidden)
                                                            <span class="fst-italic text-danger bg-danger bg-opacity-10 px-2 py-1 rounded"><i class="bi bi-eye-slash-fill me-1"></i>التعليق محجوب بواسطة الإدارة بسبب مخالفته الشروط.</span>
                                                        @else
                                                            {{ $review->comment ?: 'قيّم الكورس ولم يترك تعليقاً.' }}
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center text-muted p-5 bg-light rounded-4 border border-dashed">
                                            <i class="bi bi-chat-left-dots display-4 text-secondary opacity-50 mb-3 d-block"></i>
                                            لم يتم إضافة تعليقات بعد، كن الأول!
                                        </div>
                                    @endforelse
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                
            </div>

            {{-- Premium Sidebar (Sticky Purchase/Action Card) --}}
            <div class="col-lg-4" data-aos="fade-left" data-aos-delay="200">
                <div class="card border-0 rounded-4 overflow-hidden position-sticky course-modern-card shadow-lg bg-white" style="top: 100px; margin-top: -160px; z-index: 20;">
                    
                    {{-- Thumbnail & Preview Video Overlay --}}
                    <div class="position-relative preview-wrapper card-thumb-container bg-dark">
                        <img src="{{ $version->thumbnail ? asset('storage/'.$version->thumbnail) : 'https://placehold.co/600x400/0f172a/a3a3a3?text=Course' }}" class="w-100 object-fit-cover transition-scale" style="height: 230px;" alt="{{ $version->title }}">
                        <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center card-glass-overlay transition-300">
                            <button class="btn btn-outline-light rounded-circle d-flex align-items-center justify-content-center shadow-lg preview-play-btn backdrop-blur" style="width: 70px; height: 70px; border-width: 2px;">
                                <i class="bi bi-play-fill text-white ms-1" style="font-size: 2.5rem;"></i>
                            </button>
                        </div>
                        <div class="position-absolute bottom-0 start-0 w-100 p-3 text-center" style="background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);">
                            <span class="badge bg-primary text-white rounded-pill px-3 py-2 fw-bold shadow">
                                <i class="bi bi-camera-video me-1"></i> شاهد فيديو تعريفي
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <div class="text-center mb-4 pb-4 border-bottom border-light">
                            @if($version->price > 0)
                                <h1 class="fw-black text-dark mb-1 display-5 lh-1">${{ number_format($version->price, 2) }}</h1>
                                <p class="text-success fw-bold small mb-0"><i class="bi bi-shield-check me-1"></i>اشتراك مدى الحياة</p>
                            @else
                                <h1 class="fw-black text-success mb-1 display-5 lh-1">مجاناً</h1>
                                <p class="text-muted fw-bold small mb-0"><i class="bi bi-gift me-1"></i>بادر بالتسجيل الآن</p>
                            @endif
                        </div>

                        {{-- Action Buttons --}}
                        <div class="d-grid gap-3 mb-4">
                            @auth
                                @if ($studentTransaction && $studentTransaction->status === 'approved')
                                    <a href="{{ route('student.course.learn', $course->id) }}"
                                       class="btn btn-primary d-flex align-items-center justify-content-center gap-2 btn-lg rounded-pill fw-bold shadow-lg hover-lift">
                                       متابعة التعلم <i class="bi bi-play-circle-fill"></i>
                                    </a>
                                @elseif ($studentTransaction && $studentTransaction->status === 'pending_review')
                                    <button class="btn btn-warning d-flex align-items-center justify-content-center gap-2 btn-lg rounded-pill fw-bold shadow-sm" disabled>
                                       الطلب قيد المراجعة <i class="bi bi-hourglass-split"></i>
                                    </button>
                                @else
                                    {{-- rejected  شراء الكورس --}}
                                    <a href="{{ route('checkout.index', $course->id) }}"
                                       class="btn btn-primary d-flex align-items-center justify-content-center gap-2 btn-lg rounded-pill fw-bold shadow-lg hover-lift">
                                       اشترك وامتلك الكورس <i class="bi bi-cart-check-fill"></i>
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary d-flex align-items-center justify-content-center gap-2 btn-lg rounded-pill fw-bold shadow-lg hover-lift">
                                    سجل واشترك الآن <i class="bi bi-box-arrow-in-right"></i>
                                </a>
                            @endauth
                        </div>

                        <ul class="list-unstyled text-dark fw-medium lh-lg mb-0 ps-0 mt-4 pt-2">
                            <li class="mb-3 d-flex align-items-center"><i class="bi bi-tv text-primary bg-primary bg-opacity-10 p-2 rounded-circle me-3"></i> {{ $hours }} ساعة تدريبية احترافية</li>
                            <li class="mb-3 d-flex align-items-center"><i class="bi bi-file-earmark-arrow-down text-primary bg-primary bg-opacity-10 p-2 rounded-circle me-3"></i> ملفات مصادر قابلة للتنزيل</li>
                            <li class="mb-3 d-flex align-items-center"><i class="bi bi-infinity text-primary bg-primary bg-opacity-10 p-2 rounded-circle me-3"></i> وصول دائم مدى الحياة</li>
                            <li class="mb-3 d-flex align-items-center"><i class="bi bi-phone text-primary bg-primary bg-opacity-10 p-2 rounded-circle me-3"></i> مشاهدة ذكية من الهاتف والحاسوب</li>
                            <li class="d-flex align-items-center"><i class="bi bi-award text-warning bg-warning bg-opacity-10 p-2 rounded-circle me-3"></i> شهادة موثقة عند الإتمام</li>
                        </ul>
                        
                        <div class="mt-4 pt-4 border-top border-light text-center">
                            <p class="small text-muted fw-bold mb-2">شارك الكورس مع المهتمين</p>
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-light border rounded-circle text-primary" style="width: 40px; height: 40px;"><i class="bi bi-twitter-x"></i></button>
                                <button class="btn btn-light border rounded-circle text-primary" style="width: 40px; height: 40px;"><i class="bi bi-linkedin"></i></button>
                                <button class="btn btn-light border rounded-circle text-primary" style="width: 40px; height: 40px;"><i class="bi bi-whatsapp"></i></button>
                                <button class="btn btn-light border rounded-circle text-primary" style="width: 40px; height: 40px;" onclick="navigator.clipboard.writeText(window.location.href); alert('تم نسخ الرابط!')"><i class="bi bi-link-45deg"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection

@push('styles')
<style>
/* Core Utilities */
:root {
    --primary-gradient: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    --card-shadow: 0 10px 40px -10px rgba(0,0,0,0.08);
    --card-hover-shadow: 0 20px 40px -10px rgba(59, 130, 246, 0.25);
}

.max-w-container { max-width: 1320px; margin: 0 auto; }
.fw-black { font-weight: 900; }
.rounded-4 { border-radius: 1rem !important; }
.rounded-pills { border-radius: 50rem; }
.hover-white:hover { color: #fff !important; }

/* Backdrop Blur */
.backdrop-blur { backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }

/* Premium Hero */
.courses-premium-hero { background: #0f172a; border-bottom: 1px solid rgba(255,255,255,0.05); }
.hero-gradient-overlay {
    background: linear-gradient(to bottom right, rgba(15,23,42,0.95), rgba(15,23,42,0.7)), url('https://www.transparenttextures.com/patterns/micro-carbon.png');
    opacity: 0.9;
}
.glow-shape {
    position: absolute; border-radius: 50%; filter: blur(90px); opacity: 0.25;
    animation: pulseGlow 15s ease-in-out infinite alternate;
}
.glow-1 { width: 600px; height: 600px; background: #3b82f6; top: -100px; right: -100px; }
.glow-2 { width: 500px; height: 500px; background: #8b5cf6; bottom: -150px; left: -100px; animation-delay: 5s; }

@keyframes pulseGlow {
    0% { transform: scale(1) translate(0, 0); }
    100% { transform: scale(1.2) translate(-30px, 30px); }
}

.instructor-hover-card:hover { background: rgba(255,255,255,0.15) !important; transform: translateY(-3px); }

/* Premium Tabs */
.premium-nav-pills .nav-link { color: #64748b; transition: all 0.3s; }
.premium-nav-pills .nav-link:hover { color: #3b82f6; background: #f8fafc; }
.premium-nav-pills .nav-link.active { background: #3b82f6; color: #fff; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3); }

/* Sidebar Purchase Card */
.course-modern-card { transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275); border: 1px solid #f1f5f9 !important; }
.course-modern-card:hover { box-shadow: var(--card-hover-shadow) !important; border-color: #e0e7ff !important; }
.transition-scale { transition: transform 0.6s cubic-bezier(0.25, 0.46, 0.45, 0.94); }
.course-modern-card:hover .transition-scale { transform: scale(1.05); }

.card-glass-overlay { background: rgba(0,0,0,0.4); opacity: 0; }
.course-modern-card:hover .card-glass-overlay { opacity: 1; }
.preview-play-btn { transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275); }
.course-modern-card:hover .preview-play-btn { transform: scale(1.1); }

/* Accordion Custom */
.curriculum-accordion .accordion-item { border: 1px solid #f1f5f9; }
.curriculum-accordion .accordion-button:not(.collapsed) { background-color: #f8fafc !important; color: #3b82f6 !important; box-shadow: none !important; }
.curriculum-accordion .accordion-button:focus { box-shadow: none !important; }
.hover-bg-light:hover { background-color: #f8fafc !important; color: #3b82f6 !important; cursor: pointer; }

/* Star Rating Input */
.star-rating { display: inline-flex; flex-direction: row-reverse; }
.star-rating input { display: none; }
.star-rating label { color: #e2e8f0; font-size: 2rem; padding: 0 0.3rem; cursor: pointer; transition: color 0.2s, transform 0.2s; }
.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label { color: #ffc107; transform: scale(1.1); }

/* Utilities */
.transition-300 { transition: all 0.3s ease; }
.hover-shadow-sm:hover { box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.05); transform: translateY(-2px); }
.hover-lift { transition: transform 0.2s, box-shadow 0.2s; }
.hover-lift:hover { transform: translateY(-3px); box-shadow: 0 0.5rem 1rem rgba(59, 130, 246, 0.3) !important; }
.hover-bg-white:hover { background-color: #fff !important; }
</style>
@endpush
