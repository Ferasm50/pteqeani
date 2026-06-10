@extends('instructor.layouts.dashboard')

@section('title', 'إضافة كورس جديد')
@section('page-title', 'إضافة كورس جديد')

@section('content')

<div class="mb-4">
    <h4 class="fw-bold mb-1">إضافة كورس جديد</h4>
    <p class="text-muted mb-0">
        قم بتعبئة البيانات التالية لإنشاء كورس جديد.
    </p>
</div>


<div class="container-fluid">

    <div class="card shadow-sm">
        <div class="card-body">

            <h5 class="card-title mb-4">بيانات الكورس الأساسية</h5>

            <form 
                action="{{ route('instructor.courses.store') }}" 
                method="POST" 
                enctype="multipart/form-data"
            >
                @csrf

                <div class="row">

                    <!-- عنوان الكورس -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">عنوان الكورس</label>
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

                    <!-- التصنيف -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">التصنيف</label>
                        <select 
                            name="category_id"
                            class="form-select @error('category_id') is-invalid @enderror"
                            required
                        >
                            <option value="">-- اختر تصنيفاً --</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <!-- السعر -->
                <div class="mb-3">
                    <label class="form-label">السعر ($)</label>
                    <input 
                        type="number"
                        name="price"
                        step="0.01"
                        class="form-control @error('price') is-invalid @enderror"
                        value="{{ old('price') }}"
                        required
                    >
                    @error('price')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- الوصف -->
                <div class="mb-3">
                    <label class="form-label">وصف الكورس</label>
                    <textarea 
                        name="description"
                        rows="5"
                        class="form-control @error('description') is-invalid @enderror"
                        required
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- صورة الكورس -->
                <div class="mb-4">
                    <label class="form-label">صورة الكورس</label>
                    <input 
                        type="file"
                        name="thumbnail"
                        class="form-control @error('thumbnail') is-invalid @enderror"
                    >
                    @error('thumbnail')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('instructor.courses.index') }}" class="btn btn-secondary">
                        إلغاء
                    </a>
                    <button type="submit" class="btn btn-primary">
                        حفظ الكورس
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

@endsection
