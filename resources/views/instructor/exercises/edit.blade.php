@extends('instructor.layouts.dashboard')

@section('title', 'تعديل تمرين: ' . Str::limit($exercise->question_text, 30))
@section('page-title', 'تعديل التمرين')

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="fas fa-edit text-primary me-2"></i>
            تعديل تمرين للدرس: <span class="text-secondary">{{ $exercise->lesson->title }}</span>
        </h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ route('instructor.home') }}" class="text-decoration-none">الرئيسية</a></li>
                <li class="breadcrumb-item"><a href="{{ route('instructor.exercises.index', $exercise->lesson_uuid) }}" class="text-decoration-none">تمارين الدرس</a></li>
                <li class="breadcrumb-item active">تعديل تمرين</li>
            </ol>
        </nav>
    </div>
    <a href="{{ route('instructor.exercises.index', $exercise->lesson_uuid) }}" class="btn btn-outline-secondary shadow-sm">
        <i class="fas fa-arrow-right me-1"></i> الغاء ورجوع
    </a>
</div>

{{-- Validation Errors Alerts --}}
@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle me-2"></i>
        <strong>يرجى تصحيح الأخطاء التالية:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Exercise Form --}}
<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4 p-md-5">
        <form action="{{ route('instructor.exercises.update', $exercise->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row g-4 mb-5">
                {{-- Question Text --}}
                <div class="col-12">
                    <label class="form-label fw-bold">نص السؤال <span class="text-danger">*</span></label>
                    <textarea name="question_text" class="form-control @error('question_text') is-invalid @enderror" rows="3" placeholder="اكتب سؤال التمرين بوضوح..." required>{{ old('question_text', $exercise->question_text) }}</textarea>
                    @error('question_text')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Difficulty --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold">مستوى الصعوبة <span class="text-danger">*</span></label>
                    <select name="difficulty" class="form-select @error('difficulty') is-invalid @enderror" required>
                        <option value="easy" {{ old('difficulty', $exercise->difficulty) == 'easy' ? 'selected' : '' }}>سهل</option>
                        <option value="medium" {{ old('difficulty', $exercise->difficulty) == 'medium' ? 'selected' : '' }}>متوسط</option>
                        <option value="hard" {{ old('difficulty', $exercise->difficulty) == 'hard' ? 'selected' : '' }}>صعب</option>
                    </select>
                </div>

                {{-- Points --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold">النقاط <span class="text-danger">*</span></label>
                    <input type="number" name="points" class="form-control @error('points') is-invalid @enderror" value="{{ old('points', $exercise->points) }}" min="1" required>
                </div>

                {{-- Time Limit --}}
                <div class="col-md-4">
                    <label class="form-label fw-bold">الوقت المحدد للحل (بالثواني)</label>
                    <input type="number" name="time_limit" class="form-control @error('time_limit') is-invalid @enderror" value="{{ old('time_limit', $exercise->time_limit) }}" min="0" placeholder="0 لعدم تقييد بوقت">
                    <div class="form-text small">اتركه 0 إذا كان التمرين بدون وقت محدد.</div>
                </div>
            </div>

            <hr class="mb-4">

            {{-- Options Section --}}
            <div class="mb-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0"><i class="fas fa-list-ul text-primary me-2"></i> خيارات الإجابة</h5>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="addOption()">
                    <i class="fas fa-plus me-1"></i> إضافة خيار جديد
                </button>
            </div>

            <div class="alert alert-info bg-opacity-10 mb-4 border-start border-4 border-info">
                <i class="fas fa-info-circle me-2 text-info"></i>
                يرجى إدخال خيارين على الأقل، واختيار زر الإجابة الصحيحة بجوار الخيار الصح.
            </div>

            <div id="options-container">
                @php
                    // Retrieve old input for options and correct answers when the form fails validation
                    $oldOptions = old('options', $exercise->options->pluck('option_text')->toArray());
                    // Find correct answer index
                    $correctOptionIndex = old('correct_option', $exercise->options->search(function ($opt) { return $opt->is_correct; }));
                    if ($correctOptionIndex === false) { $correctOptionIndex = 0; }
                @endphp

                @foreach($oldOptions as $index => $optionStr)
                <div class="option-row" id="option-row-{{ $index }}">
                    <div class="input-group mb-3 shadow-sm rounded">
                        <div class="input-group-text bg-light border-end-0">
                            <input class="form-check-input mt-0 correct-radio" type="radio" 
                                   name="correct_option" value="{{ $index }}" 
                                   {{ $correctOptionIndex == $index ? 'checked' : '' }} required
                                   title="حدد الإجابة الصحيحة">
                        </div>
                        <input type="text" name="options[]" class="form-control border-start-0 ps-0" placeholder="اكتب الخيار هنا..." value="{{ $optionStr }}" required>
                        <button class="btn btn-outline-danger" type="button" onclick="removeOption({{ $index }})" title="حذف الخيار">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                @endforeach
            </div>

            <hr class="mt-5 mb-4">

            <div class="d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-primary px-5 shadow-sm fw-bold">
                    <i class="fas fa-save me-1"></i> حفظ وتحديث التمرين
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    let optionCount = {{ count($oldOptions) }};

    function addOption() {
        const container = document.getElementById('options-container');
        const rowId = `option-row-${optionCount}`;
        
        const html = `
            <div class="option-row" id="${rowId}">
                <div class="input-group mb-3 shadow-sm rounded">
                    <div class="input-group-text bg-light border-end-0">
                        <input class="form-check-input mt-0 correct-radio" type="radio" 
                               name="correct_option" value="${optionCount}" required
                               title="حدد الإجابة الصحيحة">
                    </div>
                    <input type="text" name="options[]" class="form-control border-start-0 ps-0" placeholder="اكتب الخيار هنا..." required>
                    <button class="btn btn-outline-danger" type="button" onclick="removeOption(${optionCount})" title="حذف الخيار">
                        <i class="fas fa-times"></i>
                     </button>
                </div>
            </div>
        `;
        
        container.insertAdjacentHTML('beforeend', html);
        optionCount++;
        reindexOptions();
    }

    function removeOption(id) {
        const container = document.getElementById('options-container');
        if (container.children.length <= 2) {
            alert('يجب أن يحتوي التمرين على خيارين كحد أدنى.');
            return;
        }
        
        const row = document.getElementById(`option-row-${id}`);
        row.remove();
        reindexOptions();
    }

    function reindexOptions() {
        const rows = document.querySelectorAll('.option-row');
        rows.forEach((row, index) => {
            row.id = `option-row-${index}`;
            const radio = row.querySelector('.correct-radio');
            radio.value = index;
            const deleteBtn = row.querySelector('.btn-outline-danger');
            deleteBtn.setAttribute('onclick', `removeOption(${index})`);
        });
        optionCount = rows.length;
    }
</script>
@endpush
@endsection
