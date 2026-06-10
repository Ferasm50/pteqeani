@extends('admin.layouts.dashboard')

@section('title', 'إنشاء تصنيف')
@section('page-title', 'إضافة تصنيف جديد')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-bottom p-4">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="fas fa-tags text-primary ms-2"></i> بيانات التصنيف الجديد
                </h5>
            </div>
            <div class="card-body p-4 p-md-5">
                <form method="POST" action="{{ route('admin.categories.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">
                        {{-- الاسم --}}
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary">اسم التصنيف <span class="text-danger">*</span></label>
                            <input type="text" name="name"
                                   value="{{ old('name') }}"
                                   class="form-control form-control-lg @error('name') is-invalid @enderror"
                                   placeholder="أدخل اسم التصنيف..."
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- الصورة --}}
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary">صورة التصنيف</label>
                            
                            <div class="mb-3 d-none" id="preview-container">
                                <p class="small text-muted mb-2">معاينة الصورة المختارة:</p>
                                <img id="preview-image" src="#" alt="Preview" 
                                     class="rounded-3 shadow-sm border" 
                                     style="max-width: 200px; height: 150px; object-fit: cover;">
                            </div>

                            <div class="input-group">
                                <span class="input-group-text bg-light"><i class="fas fa-image"></i></span>
                                <input type="file" name="image" id="category-image"
                                       class="form-control @error('image') is-invalid @enderror"
                                       accept="image/*">
                            </div>
                            <div class="form-text mt-2 text-muted small">يفضل أن تكون الصورة بمقياس 400x400 بكسل.</div>
                            @error('image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- الوصف --}}
                        <div class="col-12">
                            <label class="form-label fw-bold text-secondary">الوصف</label>
                            <textarea name="description"
                                      class="form-control"
                                      rows="4"
                                      placeholder="اكتب وصفاً مختصراً للتصنيف...">{{ old('description') }}</textarea>
                        </div>

                        {{-- أزرار --}}
                        <div class="col-12 pt-4 border-top">
                            <div class="d-flex gap-3 justify-content-end">
                                <a href="{{ route('admin.categories.index') }}" class="btn btn-light px-4 py-2 fw-bold border">
                                    <i class="fas fa-arrow-right ms-1"></i> إلغاء
                                </a>
                                <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow-sm">
                                    <i class="fas fa-save ms-1"></i> حفظ التصنيف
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
        const previewContainer = document.getElementById('preview-container');
        const previewImage = document.getElementById('preview-image');

        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewContainer.classList.remove('d-none');
            }
            reader.readAsDataURL(file);
        } else {
            previewContainer.classList.add('d-none');
        }
    });
</script>
@endsection
