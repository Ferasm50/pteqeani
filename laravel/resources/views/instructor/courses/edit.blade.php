@extends('instructor.layouts.dashboard')

@section('title', 'تعديل الكورس')
@section('page-title', 'تعديل الكورس')

@section('content')

{{-- Header --}}
<div class="mb-4">
    <h4 class="fw-bold mb-1">تعديل الكورس</h4>
    <p class="text-muted mb-0">
        يمكنك تعديل بيانات الكورس الأساسية من هنا
    </p>
</div>

<div class="container-fluid">

    <div class="row g-4">

        {{-- ================== Form ================== --}}
        <div class="col-lg-8">

            <div class="card shadow-sm h-100">
                <div class="card-body">

                    <h5 class="card-title mb-4">البيانات الأساسية</h5>

                    <form
                        action="{{ route('instructor.courses.update', $course) }}"
                        method="POST"
                        enctype="multipart/form-data"
                    >
                        @csrf
                        @method('PUT')

                        {{-- Title --}}
                        <div class="mb-3">
                            <label class="form-label">عنوان الكورس</label>
                            <input
                                type="text"
                                name="title"
                                class="form-control @error('title') is-invalid @enderror"
                                value="{{ old('title', $course->title) }}"
                                required
                            >
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Category --}}
                        <div class="mb-3">
                            <label class="form-label">التصنيف</label>
                            <select
                                name="category_id"
                                class="form-select @error('category_id') is-invalid @enderror"
                                required
                            >
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}"
                                        @selected(old('category_id', $course->category_id) == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Price --}}
                        <div class="mb-3">
                            <label class="form-label">السعر ($)</label>
                            <input
                                type="number"
                                name="price"
                                step="0.01"
                                class="form-control @error('price') is-invalid @enderror"
                                value="{{ old('price', $course->price) }}"
                                required
                            >
                            @error('price')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Description --}}
                        <div class="mb-3">
                            <label class="form-label">وصف الكورس</label>
                            <textarea
                                name="description"
                                rows="5"
                                class="form-control @error('description') is-invalid @enderror"
                                required
                            >{{ old('description', $course->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Thumbnail --}}
                        <div class="mb-4">
                            <label class="form-label">تغيير صورة الكورس (اختياري)</label>
                            <input
                                type="file"
                                name="thumbnail"
                                class="form-control @error('thumbnail') is-invalid @enderror"
                            >
                            @error('thumbnail')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Actions --}}
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('instructor.courses.index') }}"
                               class="btn btn-secondary">
                                إلغاء
                            </a>

                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save ms-1"></i>
                                حفظ التعديلات
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>

        {{-- ================== Sidebar Info ================== --}}
        <div class="col-lg-4">

            {{-- Course Preview --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body text-center">

                    <h6 class="fw-bold mb-3">صورة الكورس الحالية</h6>

                    <img
                        src="{{ $course->thumbnail
                            ? asset('storage/'.$course->thumbnail)
                            : 'https://placehold.co/300x180?text=No+Image' }}"
                        class="img-fluid rounded mb-3"
                        style="max-height: 180px; object-fit: cover;"
                    >

                </div>
            </div>

            {{-- Course Status --}}
            <div class="card shadow-sm">
                <div class="card-body">

                    <h6 class="fw-bold mb-3">معلومات الكورس</h6>

                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <strong>الحالة:</strong>
                            @if($course->status === 'draft')
                                <span class="badge bg-secondary">مسودة</span>
                            @elseif($course->status === 'pending')
                                <span class="badge bg-warning text-dark">بانتظار المراجعة</span>
                            @elseif($course->status === 'approved')
                                <span class="badge bg-success">منشور</span>
                            @elseif($course->status === 'rejected')
                                <span class="badge bg-danger">مرفوض</span>
                            @endif
                        </li>

                        <li class="mb-2">
                            <strong>تاريخ الإنشاء:</strong><br>
                            <span class="text-muted">
                                {{ $course->created_at->format('Y-m-d') }}
                            </span>
                        </li>

                        @if($course->publish_date)
                            <li>
                                <strong>تاريخ النشر:</strong><br>
                                <span class="text-muted">
                                    {{ $course->publish_date->format('Y-m-d') }}
                                </span>
                            </li>
                        @endif
                    </ul>

                </div>
            </div>

        </div>

    </div>
</div>

@endsection
