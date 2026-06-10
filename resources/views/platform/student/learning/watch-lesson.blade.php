@extends('platform.layouts.app')

@section('title', $lesson->title . ' | ' . $course->currentVersion->title)

@push('styles')
<link rel="stylesheet" href="https://cdn.plyr.io/3.7.8/plyr.css" />
<style>
.max-w-900 { max-width: 900px; margin: 0 auto; }
.plyr { border-radius: 1rem; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
.plyr--video { --plyr-color-main: #0d6efd; }
.hover-lift { transition: transform 0.2s ease, box-shadow 0.2s ease; }
.hover-lift:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(0,0,0,0.1) !important; }
</style>
@endpush

@section('content')
<div class="bg-light py-4" style="min-height: 80vh;">
    <div class="container-fluid px-4 px-lg-5">
        
        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('student.courses.index') }}" class="text-decoration-none"><i class="bi bi-collection-play me-1"></i>كورساتي</a></li>
                <li class="breadcrumb-item"><a href="{{ route('student.course.content', $course->id) }}" class="text-decoration-none">{{ $course->currentVersion->title }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $lesson->title }}</li>
            </ol>
        </nav>

        <div class="row g-4">
            <!-- Left Sidebar (Accordion) -->
            <div class="col-lg-4 col-xl-3">
                @include('platform.student.learning.partials.sidebar', ['folders' => $folders, 'lesson' => $lesson])
            </div>

            <!-- Right Content Area: Video Player & Meta -->
            <div class="col-lg-8 col-xl-9">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                    <div class="card-body p-4 p-xl-5">
                        
                        <!-- 1. Video Player -->
                        <div class="mb-4 max-w-900 mx-auto">
                            <div class="video-wrapper shadow-lg rounded-4 overflow-hidden border">
                                @if($lesson->video_path)
                                    <video id="player" playsinline controls data-poster="{{ $course->currentVersion->thumbnail ? asset('storage/'.$course->currentVersion->thumbnail) : '' }}">
                                        <source src="{{ asset('storage/' . $lesson->video_path) }}" type="video/mp4" />
                                    </video>
                                @else
                                    <div class="bg-light d-flex flex-column align-items-center justify-content-center text-muted" style="height: 450px; border: 2px dashed #dee2e6;">
                                        <i class="bi bi-camera-video-off display-1 mb-3"></i>
                                        <h5>عذراً، لا يوجد فيديو متاح لهذا الدرس</h5>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- 2. Navigation Bar -->
                        <div class="max-w-900 mx-auto mb-5">
                            <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded-4 border shadow-sm">
                                <!-- Previous Button -->
                                <div style="flex: 1;">
                                    @if($prevLesson)
                                        <a href="{{ route('student.lesson.watch', $prevLesson->id) }}" class="btn btn-outline-secondary rounded-pill fw-bold hover-lift px-4 d-flex align-items-center gap-2 w-auto d-inline-flex float-start">
                                            <i class="bi bi-arrow-right fs-5"></i>
                                            <div class="text-start d-none d-sm-block">
                                                <small class="d-block text-muted" style="font-size: 0.7rem; line-height: 1;">الدرس السابق</small>
                                                <span>{{ Str::limit($prevLesson->title, 20) }}</span>
                                            </div>
                                        </a>
                                    @else
                                        <button class="btn btn-light border text-muted rounded-pill fw-bold px-4 float-start" disabled><i class="bi bi-arrow-right fs-5 me-2"></i>السابق</button>
                                    @endif
                                </div>
                                
                                <!-- Folder Name Center -->
                                <div class="text-center d-none d-md-block px-3" style="flex: 1;">
                                    <span class="badge bg-white shadow-sm border text-dark rounded-pill px-4 py-2 mt-1">
                                        <i class="bi bi-folder2-open text-primary me-1"></i> {{ $lesson->folder->title ?? 'مجلد الكورس' }}
                                    </span>
                                </div>

                                <!-- Next Button -->
                                <div style="flex: 1;">
                                    @if($nextLesson)
                                        <a href="{{ route('student.lesson.watch', $nextLesson->id) }}" class="btn btn-primary rounded-pill fw-bold hover-lift px-4 d-flex align-items-center gap-2 w-auto d-inline-flex float-end">
                                            <div class="text-end d-none d-sm-block">
                                                <small class="d-block text-white-50" style="font-size: 0.7rem; line-height: 1;">الدرس التالي</small>
                                                <span>{{ Str::limit($nextLesson->title, 20) }}</span>
                                            </div>
                                            <i class="bi bi-arrow-left fs-5"></i>
                                        </a>
                                    @else
                                        <button class="btn btn-light border text-muted rounded-pill fw-bold px-4 float-end" disabled>التالي<i class="bi bi-arrow-left fs-5 ms-2"></i></button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- 3. Lesson Details -->
                        <div class="max-w-900 mx-auto mb-5">
                            <div class="p-4 p-md-5 bg-white border rounded-4 shadow-sm">
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-medium border border-primary border-opacity-10">
                                        <i class="bi bi-journal-play me-1"></i> معلومات الدرس
                                    </span>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2 fw-medium border border-secondary border-opacity-10">
                                        <i class="bi bi-clock me-1"></i> {{ $lesson->duration > 0 ? floor($lesson->duration / 60) . ' دقيقة' : 'غير محدد' }}
                                    </span>
                                </div>
                                
                                <h3 class="fw-bold text-dark mb-4 pb-3 border-bottom">{{ $lesson->title }}</h3>
                                
                                <div class="text-muted lh-lg" style="font-size: 1.05rem;">
                                    {!! nl2br(e($lesson->description ?? 'لا يوجد وصف مضاف لهذا الدرس.')) !!}
                                </div>
                            </div>
                        </div>

                        <!-- 4. Content & Exercises -->
                        <div class="max-w-900 mx-auto">
                            @php
                                $activeExercises = $lesson->exercises->where('is_active', true);
                                $exCount = $activeExercises->count();
                            @endphp

                            @if($activeExercises->isNotEmpty())
                                @php
                                    $lessonExIds = $activeExercises->pluck('id')->toArray();
                                    $solvedCount = isset($studentAnswers) ? collect($lessonExIds)->intersect($studentAnswers->keys())->count() : 0;
                                    $isFullySolved = $solvedCount === $exCount;
                                @endphp
                                <div class="card border-{{ $isFullySolved ? 'success' : 'primary' }} border-opacity-25 shadow-sm rounded-4 overflow-hidden">
                                    <div class="card-body p-4 p-md-5 bg-{{ $isFullySolved ? 'success' : 'primary' }} bg-opacity-10 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">
                                        <div>
                                            <div class="d-flex align-items-center mb-2">
                                                <h5 class="fw-bold text-{{ $isFullySolved ? 'success' : 'primary' }} mb-0 me-3">
                                                    <i class="bi bi-patch-question-fill me-2 fs-4 align-middle"></i>اختبر معلوماتك!
                                                </h5>
                                                @if($isFullySolved)
                                                    <span class="badge bg-success rounded-pill px-3 py-2 shadow-sm"><i class="bi bi-check-circle-fill me-1"></i>مكتمل ({{ $solvedCount }}/{{ $exCount }})</span>
                                                @else
                                                    <span class="badge bg-danger bg-opacity-75 text-white rounded-pill px-3 py-2 shadow-sm"><i class="bi bi-circle text-white opacity-75 me-1"></i>متبقي ({{ $exCount - $solvedCount }} تمارين)</span>
                                                @endif
                                            </div>
                                            <p class="text-muted mb-0 mt-3" style="font-size: 0.95rem;">هذا الدرس يحتوي على <strong>{{ $exCount }}</strong> تمارين تفاعلية لاختبار مدى استيعابك للمحتوى.</p>
                                        </div>
                                        <div class="flex-shrink-0">
                                            <a href="{{ route('student.lesson.exercises', $lesson->id) }}" class="btn btn-{{ $isFullySolved ? 'success' : 'primary' }} btn-lg rounded-pill px-4 fw-bold hover-lift shadow-sm">
                                                {{ $isFullySolved ? 'مراجعة التمارين' : 'بدء التمارين الآن' }} <i class="bi bi-arrow-left-short fs-4 align-middle"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.plyr.io/3.7.8/plyr.polyfilled.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const player = new Plyr('#player', {
        controls: [
            'play-large', // The large play button in the center
            'play', // Play/pause playback
            'progress', // The progress bar and scrubber for playback and buffering
            'current-time', // The current time of playback
            'duration', // The full duration of the media
            'mute', // Toggle mute
            'volume', // Volume control
            'settings', // Settings menu
            'pip', // Picture-in-picture (currently Safari only)
            'fullscreen' // Toggle fullscreen
        ],
        settings: ['speed'],
        speed: { selected: 1, options: [0.5, 0.75, 1, 1.25, 1.5, 2] }
    });
});
</script>
@endpush
