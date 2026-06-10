<section class="bg-white p-4 rounded-4 shadow-sm border border-light">
    <header class="mb-4 border-bottom pb-3">
        <h2 class="h5 fw-bold text-dark mb-1">
            <i class="fas fa-user-edit me-2 text-primary"></i> {{ __('بيانات الملف الشخصي') }}
        </h2>

        <p class="text-muted small mb-0">
            {{ __("قم بتحديث معلومات حسابك الشخصي وعنوان بريدك الإلكتروني بكل سهولة.") }}
        </p>
    </header>

    {{-- نموذج إرسال التحقق - لا يتم تعديله وظيفياً --}}
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-4">
        @csrf
        @method('patch')

        {{-- حقل الاسم --}}
        <div class="mb-3">
            <x-input-label for="name" class="form-label fw-semibold" :value="__('الاسم الكامل')" />
            <x-text-input id="name" name="name" type="text" 
                class="form-control rounded-3 border-light bg-light focus-ring" 
                :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2 small text-danger" :messages="$errors->get('name')" />
        </div>

        {{-- حقل البريد الإلكتروني --}}
        <div class="mb-4">
            <x-input-label for="email" class="form-label fw-semibold" :value="__('البريد الإلكتروني')" />
            <x-text-input id="email" name="email" type="email" 
                class="form-control rounded-3 border-light bg-light" 
                :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2 small text-danger" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="alert alert-warning mt-3 border-0 rounded-3 p-2">
                    <p class="text-sm mb-0 text-dark d-flex align-items-center">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        {{ __('عنوان بريدك الإلكتروني غير موثق.') }}

                        <button form="send-verification" class="btn btn-link btn-sm text-decoration-underline p-0 ms-2 fw-bold shadow-none">
                            {{ __('اضغط هنا لإعادة إرسال رابط التحقق.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 mb-0 font-medium text-sm text-success fw-bold">
                            <i class="fas fa-check-double me-1"></i>
                            {{ __('تم إرسال رابط تحقق جديد إلى عنوان بريدك الإلكتروني.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        {{-- أزرار التحكم --}}
        <div class="d-flex align-items-center gap-3 border-top pt-4">
            <x-primary-button class="btn btn-primary px-4 py-2 rounded-3 shadow-sm border-0">
                <i class="fas fa-save me-1"></i> {{ __('حفظ التغييرات') }}
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <div 
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 3000)"
                    class="text-success small fw-bold d-flex align-items-center"
                >
                    <i class="fas fa-check-circle me-1 text-success fs-5"></i>
                    {{ __('تم الحفظ بنجاح.') }}
                </div>
            @endif
        </div>
    </form>
</section>

<style>
    /* لمسة إضافية للحقول */
    .form-control:focus {
        background-color: #fff !important;
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1) !important;
    }
    label { font-size: 0.9rem !important; }
</style>