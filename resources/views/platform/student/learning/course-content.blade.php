@extends('platform.layouts.app')

@section('title', 'محتوى الكورس | ' . $course->currentVersion->title)

@section('content')
<div class="bg-light py-4" style="min-height: 80vh;">
    <div class="container-fluid px-4 px-lg-5">
        
        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('student.courses.index') }}" class="text-decoration-none"><i class="bi bi-collection-play me-1"></i>كورساتي</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $course->currentVersion->title }}</li>
            </ol>
        </nav>

        <div class="row g-4">
            <!-- Left Sidebar (Accordion) -->
            <div class="col-lg-4 col-xl-3">
                @include('platform.student.learning.partials.sidebar', ['folders' => $folders])
            </div>

            <!-- Right Content Area -->
            <div class="col-lg-8 col-xl-9">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-body p-4 p-lg-5 d-flex flex-column align-items-center justify-content-center text-center">
                        <div class="mb-4">
                            <img src="{{ $course->currentVersion->thumbnail ? asset('storage/'.$course->currentVersion->thumbnail) : 'https://placehold.co/600x400/f8f9fa/a3a3a3?text=Course' }}" 
                                 alt="{{ $course->currentVersion->title }}" 
                                 class="img-fluid rounded-4 shadow" style="max-height: 300px; object-fit: cover;">
                        </div>
                        
                        <h2 class="fw-bold text-dark mb-3">{{ $course->currentVersion->title }}</h2>
                        <p class="text-muted fs-5 mb-4 max-w-700 mx-auto">
                            مرحباً بك في الكورس! اختر درساً من القائمة الجانبية للبدء في المشاهدة.
                        </p>

                        <div class="d-flex flex-wrap justify-content-center gap-4 mb-5">
                            <div class="d-flex align-items-center bg-light border rounded-pill px-4 py-2">
                                <i class="bi bi-journal-text fs-4 text-primary me-2"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $totalLessons }}</h6>
                                    <span class="small text-muted">درس</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center bg-light border rounded-pill px-4 py-2">
                                <i class="bi bi-ui-checks-grid fs-4 text-success me-2"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $totalExercises }}</h6>
                                    <span class="small text-muted">تمرين</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-center bg-light border rounded-pill px-4 py-2 shadow-sm">
                                <i class="bi bi-person-fill fs-4 text-info me-2"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold">{{ $course->instructor->full_name }}</h6>
                                    <span class="small text-muted">المدرب</span>
                                </div>
                            </div>
                        </div>

                        <!-- Course Progress Bar -->
                        @php
                            $solvedExercisesTotal = isset($studentAnswers) ? $studentAnswers->count() : 0;
                            $progressPercentage = $totalExercises > 0 ? round(($solvedExercisesTotal / $totalExercises) * 100) : 0;
                        @endphp
                        
                        @if($totalExercises > 0)
                        <div class="w-100 max-w-700 mx-auto mb-5 text-start bg-light p-4 rounded-4 border shadow-sm">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-trophy text-warning me-2"></i>تقدمك في التمارين</h6>
                                <span class="badge bg-primary rounded-pill px-3">{{ $progressPercentage }}%</span>
                            </div>
                            <div class="progress" style="height: 12px; border-radius: 10px; background-color: #e9ecef;">
                                <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" style="width: {{ $progressPercentage }}%" aria-valuenow="{{ $progressPercentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <div class="d-flex justify-content-between mt-2 small fw-semibold">
                                <span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>تم حل {{ $solvedExercisesTotal }} تمارين</span>
                                <span class="text-muted"><i class="bi bi-hourglass-split me-1"></i>متبقي {{ $totalExercises - $solvedExercisesTotal }} تمارين</span>
                            </div>
                        </div>
                        @else
                        <div class="alert alert-info border-0 shadow-sm rounded-4 max-w-700 mx-auto mb-5">
                            <i class="bi bi-info-circle-fill me-2"></i> لا يوجد تمارين مرتبطة بهذا الكورس حالياً.
                        </div>
                        @endif

                        <!-- عرض تفاصيل المجلدات -->
                        <div class="course-folders-overview text-start w-100 mb-4 px-lg-4">
                            <h4 class="fw-bold mb-4 border-bottom pb-3"><i class="bi bi-list-nested text-primary me-2"></i>تفاصيل ومحتوى الكورس</h4>
                            <div class="row g-4">
                                @forelse($folders as $folder)
                                    @php
                                        $fLessons = $folder->lessons->count();
                                        $fExercises = $folder->lessons->sum(fn($l) => collect($l->exercises)->where('is_active', true)->count());
                                    @endphp
                                    <div class="col-md-6">
                                        <div class="card h-100 border-0 bg-light shadow-sm rounded-4 hover-lift folder-card transition-all">
                                            <div class="card-body p-4">
                                                <div class="d-flex justify-content-between align-items-start mb-3">
                                                    <h5 class="fw-bold text-dark d-flex align-items-center mb-0 lh-base">
                                                        <i class="bi bi-folder2-open text-primary fs-3 me-2"></i>{{ $folder->title }}
                                                    </h5>
                                                    <span class="badge bg-white text-dark border shadow-sm px-3 py-2 rounded-pill"><i class="bi bi-book me-1 text-primary"></i>مجلد</span>
                                                </div>
                                                @if($folder->description)
                                                    <p class="text-muted small mb-3 lh-lg">{{ Str::limit($folder->description, 120) }}</p>
                                                @endif
                                                <div class="d-flex align-items-center gap-3 mt-auto">
                                                    <span class="badge bg-primary bg-opacity-10 text-primary py-2 px-3 rounded-pill fw-semibold"><i class="bi bi-journal-play me-1"></i>{{ $fLessons }} دروس</span>
                                                    @if($fExercises > 0)
                                                        <span class="badge bg-success bg-opacity-10 text-success py-2 px-3 rounded-pill fw-semibold"><i class="bi bi-card-checklist me-1"></i>{{ $fExercises }} تمارين</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 text-center text-muted">لا يوجد محتوى مضاف حتى الآن.</div>
                                @endforelse
                            </div>
                        </div>

                        @php
                            $firstLesson = $folders->first()?->lessons->first();
                        @endphp
                        
                        @if($firstLesson)
                            <a href="{{ route('student.lesson.watch', $firstLesson->id) }}" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold hover-lift mt-2">
                                <i class="bi bi-play-circle-fill me-2"></i>ابدأ التعلم الآن
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.max-w-700 { max-width: 700px; }
.transition-all { transition: all 0.3s ease; }
.hover-lift { transition: transform 0.2s ease, box-shadow 0.2s ease; }
.hover-lift:hover { transform: translateY(-5px); box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important; }
.folder-card { border: 1px solid rgba(0,0,0,0.05) !important; }
.folder-card:hover { border-color: rgba(13, 110, 253, 0.3) !important; background-color: #fff !important; }
</style>
@endpush
