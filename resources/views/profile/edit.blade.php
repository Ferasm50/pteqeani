@php
    $layout = 'platform.layouts.app';
    if(auth()->user()->role === 'admin') {
        $layout = 'admin.layouts.dashboard';
    } elseif(auth()->user()->role === 'instructor') {
        $layout = 'instructor.layouts.dashboard';
    }
@endphp

@extends($layout)

@section('title', 'تعديل الملف الشخصي')
@section('page-title', 'تعديل الملف الشخصي')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-0 pt-4 px-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 p-2 rounded-3 me-3">
                            <i class="fas fa-user-edit text-primary fs-4"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0 text-dark">معلومات الملف الشخصي</h4>
                            <p class="text-muted small mb-0">قم بتحديث بيانات حسابك وبريدك الإلكتروني بسهولة.</p>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                        @csrf
                    </form>

                    <form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="needs-validation">
                        @csrf
                        @method('patch')

                        <div class="mb-5 text-center text-sm-start" x-data="{ photoName: null, photoPreview: null }">
                            <label class="form-label d-block fw-semibold mb-3 text-secondary">الصورة الشخصية</label>
                            
                            <input type="file" id="profile_picture" name="profile_picture" class="d-none"
                                   x-ref="photo"
                                   x-on:change="
                                        photoName = $refs.photo.files[0].name;
                                        const reader = new FileReader();
                                        reader.onload = (e) => { photoPreview = e.target.result; };
                                        reader.readAsDataURL($refs.photo.files[0]);
                                   " />

                            <div class="position-relative d-inline-block">
                                <div x-show="! photoPreview">
                                    <img src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : 'https://ui-avatars.com/api/?background=0D6EFD&color=fff&name='.urlencode($user->full_name) }}" 
                                         alt="{{ $user->full_name }}" 
                                         class="rounded-circle shadow-sm object-fit-cover border border-3 border-white" 
                                         style="width: 120px; height: 120px;">
                                </div>

                                <div x-show="photoPreview" style="display: none;">
                                    <span class="d-block rounded-circle shadow-sm border border-3 border-white"
                                          style="width: 120px; height: 120px; background-size: cover; background-repeat: no-repeat; background-position: center;"
                                          x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                                    </span>
                                </div>

                                <button type="button" class="btn btn-sm btn-light shadow-sm position-absolute bottom-0 end-0 rounded-circle" 
                                        x-on:click.prevent="$refs.photo.click()" title="تغيير الصورة">
                                    <i class="fas fa-camera text-primary"></i>
                                </button>
                            </div>

                            @error('profile_picture')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="text-light my-4">

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="full_name" class="form-label fw-semibold small">الاسم الكامل</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="far fa-user"></i></span>
                                    <input id="full_name" name="full_name" type="text" class="form-control bg-light border-0 shadow-none" 
                                           value="{{ old('full_name', $user->full_name) }}" required autofocus autocomplete="name" />
                                </div>
                                @error('full_name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold small">البريد الإلكتروني</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="far fa-envelope"></i></span>
                                    <input id="email" name="email" type="email" class="form-control bg-light border-0 shadow-none" 
                                           value="{{ old('email', $user->email) }}" required autocomplete="username" />
                                </div>
                                @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror

                                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                    <div class="mt-2 bg-warning bg-opacity-10 p-2 rounded">
                                        <p class="mb-0 small text-dark">
                                            بريدك غير مفعل. 
                                            <button form="send-verification" class="btn btn-link p-0 small text-primary fw-bold text-decoration-none">
                                                أعد إرسال رمز التفعيل
                                            </button>
                                        </p>
                                        @if (session('status') === 'verification-link-sent')
                                            <p class="text-success small fw-bold mt-1 mb-0">تم إرسال رابط التفعيل الجديد!</p>
                                        @endif
                                    </div>
                                @endif
                            </div>

                            @if($user->role === 'instructor')
                                <div class="col-12 mt-4">
                                    <div class="p-3 rounded-3 border bg-light bg-opacity-50">
                                        <h6 class="fw-bold mb-3 text-primary"><i class="fas fa-graduation-cap me-2"></i> بيانات المحاضر</h6>
                                        
                                        <div class="mb-3">
                                            <label for="bio" class="form-label fw-semibold small">النبذة التعريفية</label>
                                            <textarea id="bio" name="bio" class="form-control border-0 shadow-none" rows="3" 
                                                      placeholder="اكتب نبذة مختصرة عن خبراتك...">{{ old('bio', $user->instructor?->bio) }}</textarea>
                                            @error('bio')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="certificates" class="form-label fw-semibold small">الشهادات</label>
                                                <input id="certificates" name="certificates" type="text" class="form-control border-0 shadow-none" 
                                                       value="{{ old('certificates', $user->instructor?->certificates) }}" />
                                                @error('certificates')
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="cv" class="form-label fw-semibold small">السيرة الذاتية (PDF/Image)</label>
                                                <div class="d-flex align-items-center gap-2">
                                                    <input type="file" id="cv" name="cv" class="form-control border-0 shadow-none" />
                                                    @if($user->instructor?->cv)
                                                        <a href="{{ asset('storage/' . $user->instructor->cv) }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                                @error('cv')
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="col-12 mt-4">
                                <label for="current_password" class="form-label fw-semibold small text-danger">كلمة المرور الحالية (لتأكيد التغييرات)</label>
                                <input id="current_password" name="current_password" type="password" class="form-control bg-light border-0 shadow-none" 
                                       required placeholder="أدخل كلمة المرور الحالية لحفظ التعديلات" />
                                @error('current_password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3 mt-5">
                            <button type="submit" class="btn btn-primary px-5 py-2 rounded-3 shadow-sm">
                                <i class="fas fa-save me-2"></i> حفظ التغييرات
                            </button>

                            @if (session('status') === 'profile-updated')
                                <div x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)"
                                     class="alert alert-success border-0 m-0 py-2 small">
                                    <i class="fas fa-check-circle me-1"></i> تم الحفظ بنجاح
                                </div>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection