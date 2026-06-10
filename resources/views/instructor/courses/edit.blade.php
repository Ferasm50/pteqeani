@extends('instructor.layouts.dashboard')

@section('title', 'تعديل الكورس')
@section('page-title', 'تعديل الكورس')

@section('content')

{{-- تنبيه الحالة --}}
@if($version->status === \App\Models\CourseVersion::STATUS_PENDING)
    <div class="alert alert-warning d-flex align-items-center gap-3 mb-4">
        <i class="fas fa-lock fa-lg"></i>
        <div>
            <strong>الكورس مقفل - قيد المراجعة</strong><br>
            <small>لا يمكن تعديل الكورس أثناء المراجعة. يرجى انتظار قرار الإدارة.</small>
        </div>
    </div>
@elseif($version->status === \App\Models\CourseVersion::STATUS_APPROVED)
    <div class="alert alert-info d-flex align-items-center gap-3 mb-4">
        <i class="fas fa-info-circle fa-lg"></i>
        <div>
            <strong>الكورس منشور</strong><br>
            <small>عند حفظ التعديلات سيتم إنشاء نسخة جديدة (مسودة) تلقائياً. النسخة المنشورة لن تتأثر حتى يتم إعادة الإرسال للمراجعة.</small>
        </div>
    </div>
@elseif($version->status === \App\Models\CourseVersion::STATUS_REJECTED)
    <div class="alert alert-danger d-flex align-items-center gap-3 mb-4">
        <i class="fas fa-exclamation-circle fa-lg"></i>
        <div>
            <strong>الكورس مرفوض</strong><br>
            <small>{{ $version->rejection_reason ?? 'يمكنك تعديل الكورس وإعادة إرساله للمراجعة.' }}</small>
        </div>
    </div>
@endif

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
                                value="{{ old('title', $version->title) }}"
                                required
                            >
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Category (Cards) --}}
                        <div class="mb-3">
                            <label class="form-label mb-2">التصنيف</label>
                            <div class="row g-2">
                                @foreach($categories as $category)
                                <div class="col-6 col-md-4 col-lg-3">
                                    <label class="border rounded p-3 d-flex flex-column align-items-center justify-content-center text-center h-100 cursor-pointer transition-all hover-shadow position-relative">
                                        <input type="radio" name="category_id" value="{{ $category->id }}" class="form-check-input position-absolute top-2 end-2" required @checked(old('category_id', $course->category_id) == $category->id)>
                                        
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

                        {{-- Price --}}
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
                                    value="{{ old('price', $version->price) }}"
                                    required
                                >
                            </div>
                            <div class="form-text text-muted">السعر بالدولار الأمريكي ($). أدخل 0 إذا كان مجانياً.</div>
                            @error('price')
                                <div class="text-danger small mt-1">{{ $message }}</div>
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
                            >{{ old('description', $version->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Thumbnail (Alpine Preview) --}}
                        <div class="mb-4" x-data="{ photoName: null, photoPreview: null }">
                            <label class="form-label">تغيير صورة الكورس (اختياري)</label>
                            
                             <!-- File Input -->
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
                                <div class="border rounded p-4 text-center bg-light cursor-pointer" x-on:click.prevent="$refs.photo.click()">
                                    <i class="fas fa-camera fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-0 small">اضغط لتغيير الصورة</p>
                                </div>
                            </div>

                            <div class="mt-2 text-center" x-show="photoPreview" style="display: none;">
                                <span class="d-block w-100 rounded bg-cover bg-center position-relative"
                                      style="height: 200px; background-size: cover; background-position: center;"
                                      x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                                      <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 m-2" x-on:click="photoPreview = null; photoName = null; $refs.photo.value = ''">
                                        <i class="fas fa-times"></i> إلغاء
                                      </button>
                                </span>
                            </div>

                            @error('thumbnail')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Actions --}}
                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('instructor.courses.index') }}"
                               class="btn btn-secondary">
                                إلغاء
                            </a>

                            <button type="submit"
                                    class="btn btn-primary"
                                    {{ $version->status === \App\Models\CourseVersion::STATUS_PENDING ? 'disabled' : '' }}>
                                <i class="fas fa-save ms-1"></i>
                                @if($version->status === \App\Models\CourseVersion::STATUS_APPROVED)
                                    حفظ كنسخة جديدة
                                @else
                                    حفظ التعديلات
                                @endif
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
                        src="{{ $version->thumbnail
                            ? asset('storage/'.$version->thumbnail)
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
                            <span class="badge {{ $version->statusBadgeClass() }}">
                                {{ $version->statusLabel() }}
                            </span>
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
