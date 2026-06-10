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

                    <!-- التصنيف (Cards) -->
                    <div class="col-12 mb-3">
                        <label class="form-label mb-2">اختر التصنيف</label>
                        <div class="row g-2">
                            @foreach($categories as $category)
                            <div class="col-6 col-md-4 col-lg-3">
                                <label class="border rounded p-3 d-flex flex-column align-items-center justify-content-center text-center h-100 cursor-pointer transition-all hover-shadow position-relative">
                                    
                                    <input 
                                        type="radio" 
                                        name="category_id" 
                                        value="{{ $category->id }}" 
                                        class="form-check-input position-absolute top-2 end-2"
                                        required
                                        @checked(old('category_id') == $category->id)
                                    >

                                    @if($category->image_url)
                                        <img src="{{ $category->image_url }}" class="mb-2" style="width: 40px; height: 40px; object-fit: contain;">
                                    @else
                                        <i class="fas fa-layer-group fs-2 mb-2 text-primary"></i>
                                    @endif

                                    <span class="fw-bold small">{{ $category->name }}</span>
                                </label>
                            </div>
                            @endforeach
                        </div>

                        @error('category_id')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <!-- السعر -->
                <div class="mb-3">
                    <label class="form-label">السعر</label>
                    <div class="input-group">
                        <span class="input-group-text">$</span>
                        <input 
                            type="number"
                            name="price"
                            step="0.01"
                            min="0"
                            class="form-control @error('price') is-invalid @enderror"
                            value="{{ old('price') }}"
                            required
                        >
                    </div>
                    <div class="form-text text-muted">
                        السعر بالدولار الأمريكي ($). أدخل 0 إذا كان مجانياً.
                    </div>
                    @error('price')
                        <div class="text-danger small mt-1">{{ $message }}</div>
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
                <div class="mb-4" x-data="{ photoName: null, photoPreview: null }">
                    <label class="form-label">صورة الكورس</label>

                    <input 
                        type="file" 
                        name="thumbnail" 
                        class="d-none"
                        x-ref="photo"
                        x-on:change="
                            photoName = $refs.photo.files[0].name;
                            const reader = new FileReader();
                            reader.onload = (e) => { photoPreview = e.target.result; };
                            reader.readAsDataURL($refs.photo.files[0]);
                        "
                    >

                    <div class="mt-2" x-show="!photoPreview">
                        <div 
                            class="border rounded p-5 text-center bg-light cursor-pointer"
                            x-on:click.prevent="$refs.photo.click()"
                        >
                            <i class="fas fa-image fa-3x text-muted mb-3"></i>
                            <p class="text-muted mb-0">اضغط لرفع صورة للكورس</p>
                            <small class="text-muted">(اختياري)</small>
                        </div>
                    </div>

                    <div class="mt-2 text-center" x-show="photoPreview" style="display: none;">
                        <div 
                            class="position-relative d-inline-block shadow-sm rounded overflow-hidden"
                            style="border: 2px solid #ddd;"
                        >
                            <img 
                                :src="photoPreview" 
                                style="width: 300px; height: 169px; object-fit: cover;"
                            >
                            <button 
                                type="button" 
                                class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2"
                                x-on:click="
                                    photoPreview = null; 
                                    photoName = null; 
                                    $refs.photo.value = ''
                                "
                            >
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>

                    @error('thumbnail')
                        <div class="text-danger small mt-1">{{ $message }}</div>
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
