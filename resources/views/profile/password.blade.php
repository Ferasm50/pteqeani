@php
    $layout = 'platform.layouts.app';
    if(auth()->user()->role === 'admin') {
        $layout = 'admin.layouts.dashboard';
    } elseif(auth()->user()->role === 'instructor') {
        $layout = 'instructor.layouts.dashboard';
    }
@endphp

@extends($layout)

@section('title', 'تغيير كلمة المرور')
@section('page-title', 'تغيير كلمة المرور')

@push('styles')
<style>
    /* الكرت */
    .profile-card {
        background: #fff;
        border-radius: 18px;
        padding: 2.2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,.08);
        border: 1px solid #e5e7eb;
    }

    /* الرأس */
    .card-header {
        text-align: center;
        margin-bottom: 2rem;
        background: transparent;
        border: none;
    }

    .card-header h5 {
        font-weight: 600;
        margin-bottom: .35rem;
        color: #111827;
    }

    .card-header p {
        font-size: .8rem;
        color: #6b7280;
    }

    /* الأيقونة */
    .icon-box {
        width: 62px;
        height: 62px;
        margin: 0 auto 1.2rem;
        border-radius: 50%;
        background: linear-gradient(135deg, #6366f1, #3b82f6);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        box-shadow: 0 10px 25px rgba(99,102,241,.45);
    }

    /* الحقول */
    .form-control {
        height: 56px;
        border-radius: 10px;
        border: 1px solid #e5e7eb;
    }

    .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 2px rgba(99,102,241,.25);
    }

    /* labels */
    .form-floating > label {
        color: #6b7280;
        padding: 1rem .9rem;
    }

    /* RTL */
    [dir="rtl"] .form-floating > label {
        right: 0;
        left: auto;
    }

    /* الفوتر */
    .form-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-top: 1.8rem;
    }

    /* زر */
    .btn-submit {
        background: linear-gradient(135deg, #6366f1, #3b82f6);
        color: #fff;
        border: none;
        border-radius: 999px;
        padding: .6rem 1.8rem;
        font-size: .85rem;
        cursor: pointer;
        transition: all .3s ease;
    }

    .btn-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 12px 30px rgba(59,130,246,.45);
    }

    /* نصوص */
    .small {
        font-size: .75rem;
    }

    .success-text {
        font-size: .75rem;
        color: #16a34a;
    }

    /* موبايل */
    @media (max-width: 576px) {
        .profile-card {
            padding: 1.6rem 1.3rem;
            border-radius: 14px;
        }
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <section class="profile-card">

                <div class="card-header">
                    <div class="icon-box">
                        <i class="fas fa-lock"></i>
                    </div>
                    <h5>{{ __('تغيير كلمة المرور') }}</h5>
                    <p>{{ __('أدخل كلمة مرور قوية لحماية حسابك') }}</p>
                </div>

                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="form-floating mb-3">
                        <input type="password" name="current_password" id="current_password"
                               class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                               placeholder="كلمة المرور الحالية">
                        <label for="current_password">{{ __('كلمة المرور الحالية') }}</label>
                        <x-input-error :messages="$errors->updatePassword->get('current_password')" class="text-danger small mt-1"/>
                    </div>

                    <div class="form-floating mb-3">
                        <input type="password" name="password" id="password"
                               class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                               placeholder="كلمة المرور الجديدة">
                        <label for="password">{{ __('كلمة المرور الجديدة') }}</label>
                        <x-input-error :messages="$errors->updatePassword->get('password')" class="text-danger small mt-1"/>
                    </div>

                    <div class="form-floating mb-4">
                        <input type="password" name="password_confirmation" id="password_confirmation"
                               class="form-control"
                               placeholder="تأكيد كلمة المرور">
                        <label for="password_confirmation">{{ __('تأكيد كلمة المرور الجديدة') }}</label>
                    </div>

                    <div class="form-footer">
                        @if (session('status') === 'password-updated')
                            <span class="success-text">
                                <i class="fas fa-check-circle"></i> {{ __('تم التحديث بنجاح') }}
                            </span>
                        @endif

                        <button class="btn-submit">
                            {{ __('تحديث الآن') }}
                        </button>
                    </div>
                </form>

            </section>
        </div>
    </div>
</div>
@endsection
