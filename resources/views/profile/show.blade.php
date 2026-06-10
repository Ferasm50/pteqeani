@php
    // الحفاظ على منطق توزيع القوالب كما هو دون تغيير
    $layout = 'platform.layouts.app';
    if(auth()->user()->role === 'admin') {
        $layout = 'admin.layouts.dashboard';
    } elseif(auth()->user()->role === 'instructor') {
        $layout = 'instructor.layouts.dashboard';
    }
@endphp

@extends($layout)

@section('title', 'الملف الشخصي')
@section('page-title', 'إعدادات الملف الشخصي')

@section('content')
    <div class="container py-5">
        
        <div class="card border-0 shadow-sm mb-5 rounded-4 overflow-hidden">
            <div class="card-header bg-white border-0 pt-4 px-4">
                <h5 class="fw-bold text-dark mb-0"><i class="fas fa-user-circle me-2 text-primary"></i> {{ __('بيانات الحساب الشخصي') }}</h5>
            </div>
            <div class="card-body p-4 p-md-5">
                <div class="row align-items-center mb-5 pb-4 border-bottom">
                    <div class="col-auto">
                        <div class="position-relative">
                            <img src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : 'https://ui-avatars.com/api/?background=random&name='.urlencode($user->full_name) }}" 
                                 alt="{{ $user->full_name }}" 
                                 class="rounded-circle shadow-sm object-fit-cover border border-4 border-white" 
                                 style="width: 120px; height: 120px;">
                            <span class="position-absolute bottom-0 end-0 bg-success border border-2 border-white rounded-circle p-2" title="نشط"></span>
                        </div>
                    </div>
                    <div class="col ms-md-3">
                        <h2 class="fw-bold mb-1 text-dark">{{ $user->full_name }}</h2>
                        <p class="text-muted mb-0 fs-5"><i class="far fa-envelope me-2"></i>{{ $user->email }}</p>
                        <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-3 py-2 mt-2">
                            <i class="fas fa-user-tag me-1 small"></i> 
                            {{ $user->role === 'admin' ? 'مدير النظام' : ($user->role === 'instructor' ? 'مدرب معتمد' : 'مستخدم') }}
                        </span>
                    </div>
                </div>
                
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <label class="form-label fw-bold text-muted small text-uppercase mb-1">{{ __('الاسم الكامل') }}</label>
                            <p class="fs-6 mb-0 fw-semibold text-dark">{{ $user->full_name }}</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <label class="form-label fw-bold text-muted small text-uppercase mb-1">{{ __('البريد الإلكتروني') }}</label>
                            <p class="fs-6 mb-0 fw-semibold text-dark">{{ $user->email }}</p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-3 h-100">
                             <label class="form-label fw-bold text-muted small text-uppercase mb-1">{{ __('نوع الحساب') }}</label>
                             <p class="fs-6 mb-0 fw-semibold text-dark text-capitalize">
                                 {{ $user->role === 'instructor' ? 'مدرب' : ($user->role === 'admin' ? 'مسؤول' : 'طالب') }}
                             </p>
                        </div>
                    </div>
                </div>

                @if($user->role === 'instructor' && $user->instructor)
                    <div class="mt-5 pt-4 border-top border-light">
                        <h5 class="fw-bold mb-4 text-dark"><i class="fas fa-chalkboard-teacher me-2 text-primary"></i> {{ __('تفاصيل المدرب') }}</h5>
                        
                        <div class="row g-4 text-end">
                            <div class="col-12">
                                <label class="form-label fw-bold text-muted small">{{ __('النبذة الشخصية') }}</label>
                                <div class="p-3 bg-light rounded-3">
                                    <p class="mb-0 text-dark lh-base">{{ $user->instructor->bio ?: 'لا توجد نبذة شخصية حالياً.' }}</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold text-muted small">{{ __('الشهادات الأكاديمية') }}</label>
                                <div class="p-3 bg-light rounded-3">
                                    <p class="mb-0 text-dark">{{ $user->instructor->certificates ?: 'لم يتم إضافة شهادات.' }}</p>
                                </div>
                            </div>
                            @if($user->instructor->cv)
                            <div class="col-md-6 text-md-start">
                                <label class="form-label fw-bold text-muted small d-block">{{ __('السيرة الذاتية') }}</label>
                                <a href="{{ asset('storage/' . $user->instructor->cv) }}" target="_blank" class="btn btn-outline-primary rounded-3 px-4 shadow-sm">
                                    <i class="fas fa-file-pdf me-2"></i> {{ __('عرض السيرة الذاتية') }}
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <div class="row g-4 justify-content-center text-end">
            <div class="col-md-4">
                <a href="{{ route('profile.edit') }}" class="card text-decoration-none h-100 border-0 shadow-sm action-card transition-all rounded-4">
                    <div class="card-body p-4">
                        <div class="action-icon bg-primary bg-opacity-10 text-primary mb-3">
                            <i class="fas fa-user-edit fs-4"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">{{ __('تعديل الملف الشخصي') }}</h5>
                        <p class="text-muted small mb-0">{{ __('قم بتحديث بياناتك الأساسية وصورة حسابك.') }}</p>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('profile.password') }}" class="card text-decoration-none h-100 border-0 shadow-sm action-card transition-all rounded-4">
                    <div class="card-body p-4">
                        <div class="action-icon bg-warning bg-opacity-10 text-warning mb-3">
                            <i class="fas fa-shield-alt fs-4"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">{{ __('تغيير كلمة المرور') }}</h5>
                        <p class="text-muted small mb-0">{{ __('عزز أمان حسابك بتحديث كلمة السر بانتظام.') }}</p>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('profile.delete') }}" class="card text-decoration-none h-100 border-0 shadow-sm action-card transition-all rounded-4 border-hover-danger">
                    <div class="card-body p-4">
                        <div class="action-icon bg-danger bg-opacity-10 text-danger mb-3">
                            <i class="fas fa-user-slash fs-4"></i>
                        </div>
                        <h5 class="fw-bold text-danger mb-2">{{ __('حذف الحساب') }}</h5>
                        <p class="text-muted small mb-0">{{ __('إزالة حسابك وبياناتك من النظام نهائياً.') }}</p>
                    </div>
                </a>
            </div>
        </div>

    </div>

    <style>
        .action-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 1rem 2rem rgba(0,0,0,.1)!important;
            border: 1px solid #0d6efd33 !important;
        }
        .border-hover-danger:hover {
            border: 1px solid #dc354533 !important;
        }
        .action-icon {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
        }
        .transition-all {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        /* لتناسب المحتوى العربي */
        .container {
            direction: rtl;
            text-align: right;
        }
    </style>
@endsection