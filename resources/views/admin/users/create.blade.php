@extends('admin.layouts.dashboard')

@section('title', 'إنشاء مستخدم')
@section('page-title', 'إضافة مستخدم جديد')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-10">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-bottom p-4">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="fas fa-user-plus text-primary ms-2"></i> بيانات المستخدم الجديد
                </h5>
            </div>
            
            <div class="card-body p-4 p-md-5">
                {{-- Errors --}}
                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm mb-4">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.users.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="row g-4">
                        {{-- الصورة الشخصية --}}
                        <div class="col-12 col-md-4 text-center border-start border-md-end order-md-2">
                            <label class="form-label fw-bold text-secondary d-block mb-3">الصورة الشخصية</label>
                            
                            <div class="mb-3">
                                <img id="preview-image" 
                                     src="https://ui-avatars.com/api/?name=User&background=f1f5f9&color=64748b" 
                                     alt="Preview" 
                                     class="rounded-circle shadow-sm border border-4 border-white" 
                                     style="width: 150px; height: 150px; object-fit: cover;">
                            </div>

                            <div class="input-group input-group-sm justify-content-center">
                                <input type="file" name="profile_picture" id="profile-picture-input" 
                                       accept="image/*" class="d-none">
                                <label for="profile-picture-input" class="btn btn-outline-primary rounded-pill px-4">
                                    <i class="fas fa-camera ms-1"></i> اختر صورة
                                </label>
                            </div>
                            <small class="text-muted d-block mt-2">JPEG, PNG حتى 2MB</small>
                        </div>

                        {{-- معلومات الحساب --}}
                        <div class="col-12 col-md-8 order-md-1">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold text-secondary">الاسم الكامل <span class="text-danger">*</span></label>
                                    <input type="text" name="full_name" value="{{ old('full_name') }}"
                                           class="form-control form-control-lg" placeholder="أدخل الاسم..." required>
                                </div>
                                
                                <div class="col-12">
                                    <label class="form-label fw-bold text-secondary">البريد الإلكتروني <span class="text-danger">*</span></label>
                                    <input type="email" name="email" value="{{ old('email') }}"
                                           class="form-control form-control-lg text-start" placeholder="example@mail.com" required>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-secondary">كلمة المرور <span class="text-danger">*</span></label>
                                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-secondary">الدور <span class="text-danger">*</span></label>
                                    <select name="role" class="form-select" id="role-select">
                                        <option value="student">طالب</option>
                                        <option value="instructor">مدرب</option>
                                        <option value="admin">أدمن</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-bold text-secondary">الحالة <span class="text-danger">*</span></label>
                                    <select name="status" class="form-select">
                                        <option value="active">نشط</option>
                                        <option value="inactive">معطل</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- بيانات المدرب --}}
                        <div id="instructor-fields" class="col-12 d-none">
                            <div class="bg-light p-4 rounded-4 border border-dashed border-primary mt-3">
                                <h6 class="fw-bold text-primary mb-4 border-bottom pb-2">
                                    <i class="fas fa-chalkboard-teacher ms-2"></i> تفاصيل المدرب الإضافية
                                </h6>
                                
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label class="form-label fw-bold">نبذة تعريفية (Bio)</label>
                                        <textarea name="bio" rows="4" class="form-control" placeholder="اكتب نبذة عن المدرب وعن خبراته...">{{ old('bio') }}</textarea>
                                    </div>
                                    
                                    <div class="col-12 col-md-6">
                                        <label class="form-label fw-bold">السيرة الذاتية (CV)</label>
                                        <input type="file" name="cv" accept=".pdf,image/*" class="form-control">
                                        <small class="text-muted">PDF أو صورة (حتى 10MB)</small>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label fw-bold text-secondary">الشهادات والمهارات</label>
                                        <input type="text" name="certificates" value="{{ old('certificates') }}" 
                                               class="form-control" placeholder="مثال: شهادة PMP، خبير Laravel...">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- أزرار العمليات --}}
                        <div class="col-12 pt-4 border-top mt-5">
                            <div class="d-flex gap-3 justify-content-end">
                                <a href="{{ route('admin.users.index') }}" class="btn btn-light px-4 py-2 border fw-bold text-secondary">
                                    <i class="fas fa-arrow-right ms-2"></i> إلغاء
                                </a>
                                <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow-sm">
                                    <i class="fas fa-save ms-2"></i> حفظ المستخدم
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
    document.addEventListener('DOMContentLoaded', function() {
        const roleSelect = document.getElementById('role-select');
        const instructorFields = document.getElementById('instructor-fields');
        const fileInput = document.getElementById('profile-picture-input');
        const previewImage = document.getElementById('preview-image');

        // Toggle Logic
        function toggleInstructorFields() {
            if (roleSelect.value === 'instructor') {
                instructorFields.classList.remove('d-none');
            } else {
                instructorFields.classList.add('d-none');
            }
        }

        roleSelect.addEventListener('change', toggleInstructorFields);
        toggleInstructorFields(); // Run on load

        // Preview Logic
        fileInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    });
</script>
@endsection
