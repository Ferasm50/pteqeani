{{--
   Learning Sidebar View
   يُستدعى في صفحات (Course Content, Watch Lesson, Exercises)
--}}
<div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
    <div class="card-header bg-white border-bottom-0 pt-4 px-4">
        <h6 class="fw-bold mb-1 text-primary"><i class="bi bi-book-half me-2"></i>محتوى الكورس</h6>
        <p class="text-muted small mb-0 single-line-truncate" title="{{ $course->currentVersion->title }}">{{ $course->currentVersion->title }}</p>
    </div>
    
    <div class="card-body p-0">
        <div class="accordion accordion-flush" id="courseFoldersAccordion">
            @foreach ($folders as $idx => $folder)
                <div class="accordion-item border-0 border-bottom">
                    <h2 class="accordion-header" id="headingFolder{{ $folder->id }}">
                        <button class="accordion-button fw-bold text-dark px-4 py-3 {{ (isset($lesson) && $lesson->folder_id === $folder->id) || (!isset($lesson) && $idx === 0) ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFolder{{ $folder->id }}" aria-expanded="{{ (isset($lesson) && $lesson->folder_id === $folder->id) || (!isset($lesson) && $idx === 0) ? 'true' : 'false' }}" aria-controls="collapseFolder{{ $folder->id }}" style="background-color: transparent !important;">
                            <div class="d-flex flex-column w-100">
                                <span class="d-flex align-items-center">
                                    <i class="bi bi-folder2-open text-primary me-2 fs-5"></i>
                                    {{ $folder->title }}
                                </span>
                                <span class="text-muted small fw-normal mt-1">{{ $folder->lessons->count() }} دروس</span>
                            </div>
                        </button>
                    </h2>
                    <div id="collapseFolder{{ $folder->id }}" class="accordion-collapse collapse {{ (isset($lesson) && $lesson->folder_id === $folder->id) || (!isset($lesson) && $idx === 0) ? 'show' : '' }}" aria-labelledby="headingFolder{{ $folder->id }}" data-bs-parent="#courseFoldersAccordion">
                        <div class="accordion-body p-0">
                            <ul class="list-group list-group-flush">
                                @foreach ($folder->lessons as $folLesson)
                                    @php
                                        // التحقق من أن الدرس الحالي هو النشط
                                        $isActive = isset($lesson) && $lesson->id === $folLesson->id;
                                        
                                        $mins = $folLesson->duration ? floor($folLesson->duration / 60) : 0;
                                        $durationTxt = $mins > 0 ? $mins . ' دقيقة' : '';
                                        
                                        // حساب التمارين
                                        $lessonExIds = collect($folLesson->exercises)->where('is_active', true)->pluck('id')->toArray();
                                        $exCount = count($lessonExIds);
                                        $solvedCount = isset($studentAnswers) ? collect($lessonExIds)->intersect($studentAnswers->keys())->count() : 0;
                                        $isCompleted = $exCount > 0 && $solvedCount === $exCount;
                                    @endphp
                                    <a href="{{ route('student.lesson.watch', $folLesson->id) }}" class="list-group-item list-group-item-action border-0 px-4 py-3 d-flex align-items-center gap-3 {{ $isActive ? 'bg-primary bg-opacity-10 border-start border-4 border-primary' : '' }}">
                                        
                                        <div class="flex-shrink-0">
                                            @if($isCompleted)
                                                <i class="bi bi-check-circle-fill text-success fs-5"></i>
                                            @elseif($isActive)
                                                <i class="bi bi-play-circle-fill text-primary fs-5"></i>
                                            @else
                                                <i class="bi bi-circle text-secondary fs-5 opacity-50"></i>
                                            @endif
                                        </div>
                                        
                                        <div class="flex-grow-1 min-w-0">
                                            <p class="mb-1 text-truncate fw-semibold {{ $isActive ? 'text-primary' : ($isCompleted ? 'text-success' : 'text-dark') }}" style="font-size: 0.95rem;">
                                                {{ $folLesson->title }}
                                            </p>
                                            <div class="d-flex flex-wrap gap-3 text-muted small">
                                                @if($durationTxt)
                                                <span><i class="bi bi-clock me-1"></i>{{ $durationTxt }}</span>
                                                @endif
                                                
                                                @if($exCount > 0)
                                                    <span class="{{ $isActive && request()->routeIs('student.lesson.exercises') ? 'text-primary fw-bold' : '' }}">
                                                        <i class="bi bi-card-checklist me-1"></i>{{ $exCount }} تمارين
                                                    </span>
                                                @endif
                                            </div>
                                        </div>
                                    </a>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

@push('styles')
<style>
.accordion-button:not(.collapsed)::after {
    filter: brightness(0) saturate(100%) invert(32%) sepia(85%) saturate(1915%) hue-rotate(204deg) brightness(97%) contrast(98%);
}
.accordion-button:focus { outline: none; box-shadow: none; border-color: transparent; }
.min-w-0 { min-width: 0; }
</style>
@endpush
