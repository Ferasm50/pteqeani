@extends('platform.layouts.app')

@section('title', 'تمارين | ' . $lesson->title)

@push('styles')
<style>
.exercise-card { transition: all 0.3s ease; border: 2px solid transparent; }
.exercise-card.active { border-color: #0d6efd; box-shadow: 0 .5rem 1rem rgba(13,110,253,.15)!important; }
.option-label { cursor: pointer; transition: all 0.2s ease; border: 2px solid #dee2e6; border-radius: 0.75rem; padding: 1rem 1.25rem; font-weight: 500; }
.option-label:hover { border-color: #0d6efd; background-color: #f8f9fa; }
.option-input:checked + .option-label { border-color: #0d6efd; background-color: rgba(13,110,253,0.05); color: #0d6efd; }
.option-input:disabled + .option-label { cursor: not-allowed; opacity: 0.8; }
/* States */
.option-label.correct { border-color: #198754 !important; background-color: rgba(25,135,84,0.1) !important; color: #198754 !important; }
.option-label.incorrect { border-color: #dc3545 !important; background-color: rgba(220,53,69,0.1) !important; color: #dc3545 !important; }
</style>
@endpush

@section('content')
<div class="bg-light py-4" style="min-height: 80vh;">
    <div class="container-fluid px-4 px-lg-5">
        
        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="{{ route('student.courses.index') }}" class="text-decoration-none"><i class="bi bi-collection-play me-1"></i>كورساتي</a></li>
                <li class="breadcrumb-item"><a href="{{ route('student.lesson.watch', $lesson->id) }}" class="text-decoration-none">{{ $lesson->title }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">تمارين الدرس</li>
            </ol>
        </nav>

        <div class="row g-4">
            <!-- Left Sidebar -->
            <div class="col-lg-4 col-xl-3">
                @include('platform.student.learning.partials.sidebar', ['folders' => $course->currentVersion->folders, 'lesson' => $lesson])
            </div>

            <!-- Right Content Area: Exercises -->
            <div class="col-lg-8 col-xl-9">
                <div class="card border-0 shadow-sm rounded-4 h-100 bg-white p-4 p-xl-5">
                    
                    <div class="d-flex justify-content-between align-items-end border-bottom pb-4 mb-4">
                        <div>
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 mb-2 fw-medium">
                                <i class="bi bi-journal-check me-1"></i> تمارين
                            </span>
                            <h3 class="fw-bold text-dark mb-1">{{ $lesson->title }}</h3>
                            <p class="text-muted mb-0">اختبر معلوماتك في هذا الدرس. مجموع التمارين: {{ $exercises->count() }}</p>
                        </div>
                        <a href="{{ route('student.lesson.watch', $lesson->id) }}" class="btn btn-outline-secondary rounded-pill fw-bold hover-lift">
                            <i class="bi bi-arrow-right-short fs-5 align-middle"></i> العودة للدرس
                        </a>
                    </div>

                    <div class="exercises-container" style="max-width: 800px; margin: 0 auto; width: 100%;">
                        @foreach($exercises as $index => $exercise)
                            <div class="card exercise-card bg-white shadow-sm rounded-4 mb-5" id="exercise-{{ $exercise->id }}" data-id="{{ $exercise->id }}">
                                
                                <div class="card-header bg-white border-bottom-0 pt-4 px-4 pb-0 d-flex justify-content-between align-items-center">
                                    <span class="text-muted fw-bold">السؤال {{ $index + 1 }} من {{ $exercises->count() }}</span>
                                    <div>
                                        @if(isset($studentAnswers[$exercise->id]))
                                            @php $ans = $studentAnswers[$exercise->id]; @endphp
                                            <span class="badge {{ $ans->earned_points > 0 ? 'bg-success' : 'bg-danger' }} px-3 py-2 rounded-pill fw-bold me-2">
                                                <i class="bi {{ $ans->earned_points > 0 ? 'bi-check-circle' : 'bi-x-circle' }} me-1"></i>
                                                {{ $ans->earned_points }} / {{ $exercise->points }} نقطة
                                            </span>
                                        @else
                                            <span class="badge bg-light text-dark border px-3 py-2 rounded-pill fw-bold">
                                                <i class="bi bi-star-fill text-warning me-1"></i> {{ $exercise->points }} نقطة
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                <div class="card-body p-4">
                                    <h5 class="fw-bold text-dark mb-4 lh-base">{{ $exercise->question_text }}</h5>

                                    <form class="exercise-form" data-exercise-id="{{ $exercise->id }}">
                                        @csrf
                                        @php
                                            $hasAnswered = isset($studentAnswers[$exercise->id]);
                                            $prevAnswer = $hasAnswered ? $studentAnswers[$exercise->id] : null;
                                        @endphp
                                        <div class="d-flex flex-column gap-3 mb-4">
                                            @foreach($exercise->options as $option)
                                                @php
                                                    $isUserChoice = $hasAnswered && $prevAnswer->selected_option_id === $option->id;
                                                    $isCorrectOption = $hasAnswered && $option->is_correct;
                                                    $labelClass = '';
                                                    if ($hasAnswered) {
                                                        if ($isCorrectOption) $labelClass = 'correct';
                                                        elseif ($isUserChoice && !$isCorrectOption) $labelClass = 'incorrect';
                                                    }
                                                @endphp
                                                <div class="form-check p-0 mb-0">
                                                    <input class="form-check-input d-none option-input" type="radio" 
                                                           name="option_id" id="opt_{{ $option->id }}" value="{{ $option->id }}" 
                                                           {{ $isUserChoice ? 'checked' : '' }}
                                                           {{ $hasAnswered ? 'disabled' : 'required' }}>
                                                    <label class="form-check-label w-100 option-label d-flex align-items-center {{ $labelClass }}" for="opt_{{ $option->id }}">
                                                        <span class="custom-radio-circle border rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 20px; height: 20px;">
                                                            @if($isUserChoice) <i class="bi bi-stop-fill text-primary" style="font-size: 1.2rem; line-height: 0;"></i> @endif
                                                        </span>
                                                        {{ $option->option_text }}
                                                        @if($hasAnswered && $isCorrectOption)
                                                            <span class="badge bg-success ms-auto">الإجابة الصحيحة</span>
                                                        @endif
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="feedback-area {{ $hasAnswered ? '' : 'd-none' }} alert {{ $hasAnswered ? ($prevAnswer->earned_points > 0 ? 'alert-success' : 'alert-danger') : '' }} rounded-3 mb-4 fw-medium text-center">
                                            @if($hasAnswered)
                                                @if($prevAnswer->earned_points > 0)
                                                    <i class="bi bi-check-circle-fill fs-5 me-2 align-middle"></i> أحسنت! إجابة صحيحة ✅ (كسبت {{ $prevAnswer->earned_points }} نقطة)
                                                @else
                                                    <i class="bi bi-x-circle-fill fs-5 me-2 align-middle"></i> للأسف، الإجابة خاطئة ❌
                                                @endif
                                            @endif
                                        </div>

                                        <div class="text-start d-flex gap-2">
                                            @if(!$hasAnswered)
                                                <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-bold px-5 submit-btn">
                                                    تأكيد الإجابة
                                                </button>
                                            @else
                                                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-4 fw-bold retry-btn" data-exercise-id="{{ $exercise->id }}">
                                                    <i class="bi bi-arrow-repeat me-1"></i> اختبر نفسك مرة أخرى
                                                </button>
                                            @endif
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                        
                        <div class="text-center mt-5 mb-4">
                            <h4 class="fw-bold mb-3">انتهيت من التمارين؟</h4>
                            <a href="{{ route('student.lesson.watch', $lesson->id) }}" class="btn btn-outline-primary rounded-pill fw-bold px-5 py-2 hover-lift">
                                العودة لمشاهدة الدرس
                            </a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    
    document.querySelectorAll('.exercise-form').forEach(form => {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const submitBtn = this.querySelector('.submit-btn');
            const exerciseId = this.dataset.exerciseId;
            const isTraining = this.hasAttribute('data-is-training');
            const formData = new FormData(this);
            if (isTraining) formData.append('is_training', '1');

            const feedbackArea = this.querySelector('.feedback-area');
            const selectedOptionId = formData.get('option_id');
            const allInputs = this.querySelectorAll('.option-input');
            const allLabels = this.querySelectorAll('.option-label');

            if (!selectedOptionId) return;

            // Loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> جاري التحقق...';
            allInputs.forEach(input => input.disabled = true); // Disable changing answer

            try {
                const response = await fetch(`/exercise/${exerciseId}/check`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                
                const data = await response.json();
                
                // Remove visual active state on labels
                allLabels.forEach(label => {
                    label.classList.remove('active', 'correct', 'incorrect');
                    const badge = label.querySelector('.badge');
                    if(badge) badge.remove();
                });

                // Handle visual feedback
                const selectedLabel = this.querySelector(`label[for="opt_${selectedOptionId}"]`);
                
                if (data.correct) {
                    selectedLabel.classList.add('correct');
                    feedbackArea.className = 'feedback-area alert alert-success rounded-3 mb-4 fw-medium text-center';
                    let trainingMsg = isTraining ? ' <br><small class="text-muted">(هذه المحاولة تدريبية ولن يتم تعديل الدرجة الأصلية)</small>' : '';
                    feedbackArea.innerHTML = `<i class="bi bi-check-circle-fill fs-5 me-2 align-middle"></i> ${data.explanation} (كسبت ${data.points} نقطة)${trainingMsg}`;
                } else {
                    selectedLabel.classList.add('incorrect');
                    feedbackArea.className = 'feedback-area alert alert-danger rounded-3 mb-4 fw-medium text-center';
                    let trainingMsg = isTraining ? ' <br><small class="text-muted">(هذه المحاولة تدريبية ولن يتم تعديل الدرجة الأصلية)</small>' : '';
                    feedbackArea.innerHTML = `<i class="bi bi-x-circle-fill fs-5 me-2 align-middle"></i> ${data.explanation}${trainingMsg}`;
                    
                    // Show correct answer visually
                    if (data.correct_option) {
                        const correctLabel = this.querySelector(`label[for="opt_${data.correct_option}"]`);
                        if (correctLabel) {
                            correctLabel.classList.add('correct');
                            correctLabel.innerHTML += ' <span class="badge bg-success ms-auto">الإجابة الصحيحة</span>';
                        }
                    }
                }
                
                feedbackArea.classList.remove('d-none');

                if (isTraining) {
                    submitBtn.classList.add('d-none');
                    const retryBtn = document.createElement('button');
                    retryBtn.type = 'button';
                    retryBtn.className = 'btn btn-outline-primary btn-sm rounded-pill px-4 fw-bold retry-btn';
                    retryBtn.innerHTML = '<i class="bi bi-arrow-repeat me-1"></i> اختبر نفسك مرة أخرى';
                    retryBtn.dataset.exerciseId = exerciseId;
                    this.querySelector('.text-start').appendChild(retryBtn);
                    attachRetryEvent(retryBtn);ذ
                } else {
                    submitBtn.innerHTML = 'تم الإرسال وحفظ النتيجة';
                }

            } catch (error) {
                console.error('Error:', error);
                submitBtn.disabled = false;
                allInputs.forEach(input => input.disabled = false);
                submitBtn.innerHTML = isTraining ? 'تحقق من الإجابة' : 'تأكيد الإجابة';
                alert('حدث خطأ أثناء الاتصال بالخادم. يرجى المحاولة مرة أخرى.');
            }
        });
    });

    // Handle Retry button
    function attachRetryEvent(btn) {
        btn.addEventListener('click', function() {
            const form = this.closest('form');
            form.setAttribute('data-is-training', '1');
            
            // Reset UI
            form.querySelectorAll('.option-input').forEach(input => {
                input.disabled = false;
                input.checked = false;
            });
            form.querySelectorAll('.option-label').forEach(label => {
                label.classList.remove('correct', 'incorrect');
                const badge = label.querySelector('.badge');
                if(badge) badge.remove();
            });
            form.querySelectorAll('.custom-radio-circle').forEach(circle => {
                circle.innerHTML = '';
            });
            
            const feedbackArea = form.querySelector('.feedback-area');
            feedbackArea.className = 'feedback-area alert alert-info rounded-3 mb-4 fw-medium text-center';
            feedbackArea.innerHTML = '<i class="bi bi-info-circle-fill fs-5 me-2 align-middle"></i> هذه المحاولة تدريبية ولن يتم احتساب الدرجة ضمن نتيجتك الأصلية.';
            feedbackArea.classList.remove('d-none');

            // Replace retry btn with submit btn
            this.remove();
            const submitBtn = document.createElement('button');
            submitBtn.type = 'submit';
            submitBtn.className = 'btn btn-primary btn-lg rounded-pill fw-bold px-5 submit-btn';
            submitBtn.innerText = 'تحقق من الإجابة';
            form.querySelector('.text-start').appendChild(submitBtn);
        });
    }

    document.querySelectorAll('.retry-btn').forEach(btn => attachRetryEvent(btn));

    // Custom Radio Button Styling logic
    document.querySelectorAll('.exercise-form').addEventListener('change', function(e) {
        if (e.target.classList.contains('option-input')) {
            const form = e.target.closest('form');
            form.querySelectorAll('.custom-radio-circle').forEach(circle => {
                circle.innerHTML = '';
            });
            if (e.target.checked) {
                const circle = e.target.nextElementSibling.querySelector('.custom-radio-circle');
                circle.innerHTML = '<i class="bi bi-stop-fill text-primary d-flex align-items-center justify-content-center h-100" style="font-size: 1.2rem; line-height: 0;"></i>';
            }
        }
    });
});
</script>
@endpush
