@extends('instructor.layouts.dashboard')

@section('title', 'إضافة درس جديد')
@section('page-title', 'إضافة درس جديد')

@section('content')

{{-- Header --}}
<div class="mb-4">
    <h4 class="fw-bold mb-1">إضافة درس جديد</h4>
    <p class="text-muted mb-0">
        قم بإضافة درس جديد وربطه بأحد مجلدات الكورس
    </p>
</div>

<div class="container-fluid">

    <div class="row g-4">

        {{-- ================== Form ================== --}}
        <div class="col-lg-8">

            <div class="card shadow-sm">
                <div class="card-body">

                    <h5 class="card-title mb-4">بيانات الدرس</h5>

                    <form
                        action="{{ route('instructor.lessons.store') }}"
                        method="POST"
                    >
                        @csrf

                        {{-- Folder --}}
                        <div class="mb-3">
                            <label class="form-label">المجلد (القسم)</label>
                            <select
                                name="folder_id"
                                class="form-select @error('folder_id') is-invalid @enderror"
                                required
                            >
                                <option value="">-- اختر المجلد --</option>
                                @foreach($folders as $folder)
                                    <option value="{{ $folder->id }}" @selected(old('folder_id') == $folder->id)>
                                        {{ $folder->course->title }} → {{ $folder->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('folder_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Lesson Title --}}
                        <div class="mb-3">
                            <label class="form-label">عنوان الدرس</label>
                            <input
                                type="text"
                                name="title"
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title') }}"
                                required
                            >
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label class="form-label">وصف الدرس (اختياري)</label>
                            <textarea
                                name="description"
                                rows="3"
                                class="form-control @error('description') is-invalid @enderror"
                            >{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Content --}}
                        <div class="mb-3">
                            <label class="form-label">محتوى الدرس</label>
                            <textarea
                                name="content"
                                rows="6"
                                class="form-control @error('content') is-invalid @enderror"
                                placeholder="محتوى الدرس (نص / كود / شرح...)"
                                required
                            >{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">

                            {{-- Duration --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">مدة الدرس (بالدقائق)</label>
                                <input
                                    type="number"
                                    name="duration"
                                    class="form-control @error('duration') is-invalid @enderror"
                                    value="{{ old('duration') }}"
                                    min="1"
                                    required
                                >
                                @error('duration')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Order --}}
                            <div class="col-md-6 mb-3">
                                <label class="form-label">ترتيب الدرس</label>
                                <input
                                    type="number"
                                    name="lesson_order"
                                    class="form-control @error('lesson_order') is-invalid @enderror"
                                    value="{{ old('lesson_order') }}"
                                    min="1"
                                    required
                                >
                                @error('lesson_order')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        {{-- Actions --}}
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                                إلغاء
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save ms-1"></i>
                                حفظ الدرس
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

        {{-- ================== Info Sidebar ================== --}}
        <div class="col-lg-4">

            <div class="card shadow-sm">
                <div class="card-body">

                    <h6 class="fw-bold mb-3">ملاحظات</h6>

                    <ul class="text-muted mb-0">
                        <li class="mb-2">يجب ربط الدرس بمجلد داخل كورس.</li>
                        <li class="mb-2">ترتيب الدرس يحدد موقعه داخل المجلد.</li>
                        <li class="mb-2">مدة الدرس تُستخدم في حساب وقت الكورس.</li>
                        <li class="mb-2">سيكون الدرس <strong>مسودة</strong> عند الإنشاء.</li>
                    </ul>

                </div>
            </div>

        </div>

    </div>
</div>

@endsection
