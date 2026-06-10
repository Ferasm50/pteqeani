@extends('admin.layouts.dashboard')

@section('title', 'تعديل مستخدم')
@section('page-title', 'تعديل بيانات المستخدم')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-xl-10">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header bg-white border-bottom p-4">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="fas fa-user-edit text-primary ms-2"></i> تعديل بيانات: {{ $user->full_name }}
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

                <form method="POST" action="{{ route('admin.users.update', $user) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">
                        {{-- الصورة الشخصية --}}
                        <div class="col-12 col-md-4 text-center border-start border-md-end order-md-2">
                            <label class="form-label fw-bold text-secondary d-block mb-3">الصورة الشخصية</label>
                            
                            <div class="mb-3 p-1 bg-white border rounded-circle shadow-sm d-inline-block">
                                <img id="preview-image" 
                                     src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : 'https://ui-avatars.com/api/?name='.urlencode($user->full_name).'&background=f1f5f9&color=64748b' }}" 
                                     alt="Preview" 
                                     class="rounded-circle" 
                                     style="width: 150px; height: 150px; object-fit: cover;">
                            </div>

                            <div class="input-group input-group-sm justify-content-center">
                                <input type="file" name="profile_picture" id="profile-picture-input" 
                                       accept="image/*" class="d-none">
                                <label for="profile-picture-input" class="btn btn-outline-primary rounded-pill px-4 btn-sm">
                                    <i class="fas fa-sync-alt ms-1 text-xs"></i> تغيير الصورة
                                </label>
                            </div>
                            <small class="text-muted d-block mt-2">JPEG, PNG حتى 2MB</small>
                        </div>

                        {{-- معلومات الحساب --}}
                        <div class="col-12 col-md-8 order-md-1">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold text-secondary">الاسم الكامل <span class="text-danger">*</span></label>
                                    <input type="text" name="full_name" value="{{ old('full_name', $user->full_name) }}"
                                           class="form-control form-control-lg" placeholder="أدخل الاسم..." required>
                                </div>
                                
                                <div class="col-12 text-start">
                                    <label class="form-label fw-bold text-secondary">البريد الإلكتروني <span class="text-danger">*</span></label>
                                    <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                           class="form-control form-control-lg text-start" placeholder="example@mail.com" required>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-secondary">الدور <span class="text-danger">*</span></label>
                                    <select name="role" class="form-select" id="role-select">
                                        <option value="student" @selected($user->role === 'student')>طالب</option>
                                        <option value="instructor" @selected($user->role === 'instructor')>مدرب</option>
                                        <option value="admin" @selected($user->role === 'admin')>أدمن</option>
                                    </select>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label class="form-label fw-bold text-secondary">الحالة <span class="text-danger">*</span></label>
                                    <select name="status" class="form-select">
                                        <option value="active" @selected($user->status === 'active')>نشط</option>
                                        <option value="inactive" @selected($user->status === 'inactive')>معطل</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- بيانات المدرب --}}
                        <div id="instructor-fields" class="col-12 @if($user->role !== 'instructor') d-none @endif">
                            <div class="bg-light p-4 rounded-4 border border-dashed border-primary mt-3 shadow-sm">
                                <h6 class="fw-bold text-primary mb-4 border-bottom border-primary-subtle pb-2">
                                    <i class="fas fa-chalkboard-teacher ms-2 text-primary"></i> تفاصيل المدرب الإضافية
                                </h6>
                                
                                <div class="row g-4">
                                    <div class="col-12">
                                        <label class="form-label fw-bold small text-uppercase tracking-wider text-muted">نبذة تعريفية (Bio)</label>
                                        <textarea name="bio" rows="4" class="form-control border-0 shadow-sm" placeholder="اكتب نبذة عن المدرب وعن خبراته...">{{ old('bio', $user->instructor?->bio) }}</textarea>
                                    </div>
                                    
                                    <div class="col-12 col-md-6">
                                        <label class="form-label fw-bold small text-uppercase tracking-wider text-muted">السيرة الذاتية (CV)</label>
                                        <div class="p-3 bg-white border rounded-3 mb-2 row align-items-center g-2 mx-0 shadow-sm">
                                            <div class="col-auto">
                                                <i class="fas fa-file-alt text-primary fa-lg"></i>
                                            </div>
                                            <div class="col text-truncate small">
                                                @if($user->instructor?->cv)
                                                    <span class="text-dark fw-medium">ملف السيرة الحالي موجود</span>
                                                @else
                                                    <span class="text-muted">لا يوجد ملف حالي</span>
                                                @endif
                                            </div>
                                            @if($user->instructor?->cv)
                                                <div class="col-auto">
                                                    <a href="{{ asset('storage/' . $user->instructor->cv) }}" target="_blank" class="btn btn-sm btn-link text-decoration-none py-0">
                                                        عرض
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                        <input type="file" name="cv" accept=".pdf,image/*" class="form-control form-control-sm shadow-sm">
                                        <small class="text-muted text-xs mt-1 d-block">PDF أو صورة (اتركه فارغاً للاحتفاظ بالحالي)</small>
                                    </div>

                                    <div class="col-12 col-md-6">
                                        <label class="form-label fw-bold small text-uppercase tracking-wider text-muted">الشهادات والمهارات</label>
                                        <input type="text" name="certificates" value="{{ old('certificates', $user->instructor?->certificates) }}" 
                                               class="form-control shadow-sm" placeholder="شهادات ومهارات المدرب...">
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
                                <button type="submit" class="btn btn-success px-5 py-2 fw-bold shadow-sm">
                                    <i class="fas fa-save ms-2"></i> تحديث البيانات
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
            if (roleSelect && roleSelect.value === 'instructor') {
                instructorFields.classList.remove('d-none');
            } else {
                instructorFields.classList.add('d-none');
            }
        }

        if (roleSelect) {
            roleSelect.addEventListener('change', toggleInstructorFields);
            toggleInstructorFields(); // Run on load
        }

        // Preview Logic
        if (fileInput) {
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
        }
    });
</script>
@endsection
