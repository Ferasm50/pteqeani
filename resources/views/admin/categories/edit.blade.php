@extends('admin.layouts.dashboard')

@section('title', 'تعديل تصنيف')
@section('page-title', 'تعديل التصنيف')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-bottom p-4">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="fas fa-edit text-primary ms-2"></i> تعديل بيانات التصنيف
                </h5>
            </div>
            <div class="card-body p-4 p-md-5">
                <form method="POST" action="{{ route('admin.categories.update', $category) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">
                        {{-- الاسم --}}
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary">اسم التصنيف <span class="text-danger">*</span></label>
                            <input type="text" name="name"
                                   value="{{ old('name', $category->name) }}"
                                   class="form-control form-control-lg @error('name') is-invalid @enderror"
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- الصورة --}}
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary">صورة التصنيف</label>
                            
                            {{-- الصورة الحالية أو المعاينة --}}
                            <div class="mb-3" id="preview-container">
                                <p class="small text-muted mb-2">الصورة الحالية / المختارة:</p>
                                <img id="preview-image" 
                                     src="{{ $category->image_path ? Storage::url($category->image_path) : 'https://placehold.co/400x400?text=No+Image' }}" 
                                     alt="Preview" 
                                     class="rounded-3 shadow-sm border" 
                                     style="max-width: 200px; height: 150px; object-fit: cover;">
                            </div>

                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-image"></i></span>
                                <input type="file" name="image" id="category-image"
                                       class="form-control @error('image') is-invalid @enderror"
                                       accept="image/*">
                            </div>
                            <div class="form-text mt-2 text-muted small">اتركه فارغاً للاحتفاظ بالصورة الحالية.</div>
                            @error('image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- الوصف --}}
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary">الوصف</label>
                            <textarea name="description"
                                      class="form-control"
                                      rows="4">{{ old('description', $category->description) }}</textarea>
                        </div>

                        {{-- أزرار --}}
                        <div class="col-12 pt-4 border-top">
                            <div class="d-flex gap-3 justify-content-end">
                                <a href="{{ route('admin.categories.index') }}" class="btn btn-light px-4 py-2 fw-bold border">
                                    <i class="fas fa-arrow-right ms-1"></i> رجوع
                                </a>
                                <button type="submit" class="btn btn-success px-5 py-2 fw-bold shadow-sm">
                                    <i class="fas fa-sync ms-1"></i> تحديث البيانات
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('category-image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const previewImage = document.getElementById('preview-image');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection
