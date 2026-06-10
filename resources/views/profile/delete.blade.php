@php
    // الحفاظ على منطق توزيع القوالب كما هو دون أي تغيير
    $layout = 'layouts.app';
    if(auth()->user()->role === 'admin') {
        $layout = 'admin.layouts.dashboard';
    } elseif(auth()->user()->role === 'instructor') {
        $layout = 'instructor.layouts.dashboard';
    }
@endphp

@extends($layout)

@section('title', 'إعدادات الأمان - حذف الحساب')
@section('page-title', 'حذف الحساب')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                
                {{-- تنبيهات الأخطاء العامة --}}
                @if($errors->has('userDeletion'))
                    <div class="alert alert-danger border-0 shadow-sm d-flex align-items-center mb-4 animate__animated animate__fadeIn" role="alert">
                        <i class="fas fa-exclamation-triangle me-3 fs-4"></i>
                        <div>
                            <strong class="d-block">عذراً، حدث خطأ!</strong>
                            <span>{{ $errors->first('userDeletion') }}</span>
                        </div>
                    </div>
                @endif

                {{-- بطاقة حذف الحساب الرئيسية --}}
                <div class="main-card border-0 shadow-lg rounded-5 overflow-hidden bg-white">
                    <div class="card-header-danger p-5 text-center position-relative text-white">
                        <div class="icon-box-danger shadow-sm mb-3">
                            <i class="fas fa-user-slash"></i>
                        </div>
                        <h3 class="fw-bold mb-1">منطقة العمليات الحساسة</h3>
                        <p class="opacity-75 mb-0">يرجى توخي الحذر، هذه الإجراءات لا يمكن التراجع عنها</p>
                    </div>

                    <div class="card-body p-4 p-md-5">
                        <section>
                            <header class="mb-4 text-end" dir="rtl">
                                <h5 class="fw-bold text-dark mb-3">إغلاق الحساب نهائياً</h5>
                                <div class="alert alert-warning border-0 rounded-4 py-3 d-flex align-items-center mb-4" style="background-color: #fff5eb; color: #945700;">
                                    <i class="fas fa-info-circle me-3 fs-4"></i>
                                    <span class="small lh-base">
                                        بمجرد حذف حسابك، سيتم مسح كافة البيانات والموارد المرتبطة به فوراً وبشكل دائم. يرجى التأكد من تحميل أي بيانات هامة قبل المباشرة.
                                    </span>
                                </div>
                            </header>

                            <div class="d-grid shadow-sm rounded-4">
                                <button type="button" class="btn btn-danger py-3 fw-bold rounded-4 shadow-sm transition-all" data-bs-toggle="modal" data-bs-target="#confirmUserDeletionModal">
                                    <i class="fas fa-trash-alt me-2"></i> {{ __('بدء إجراءات حذف الحساب') }}
                                </button>
                            </div>

                            {{-- النافذة المنبثقة للتأكيد --}}
                            <div class="modal fade" id="confirmUserDeletionModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form method="post" action="{{ route('profile.destroy') }}" class="modal-content border-0 shadow-lg rounded-5 overflow-hidden">
                                        @csrf
                                        @method('delete')

                                        <div class="modal-header border-0 pt-4 px-4 text-end" dir="rtl">
                                            <h5 class="modal-title fw-bold text-danger">
                                                <i class="fas fa-exclamation-circle me-1"></i> {{ __('تأكيد الهوية للحذف') }}
                                            </h5>
                                            <button type="button" class="btn-close ms-0 me-auto shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>

                                        <div class="modal-body px-4 py-2 text-end" dir="rtl">
                                            <p class="text-muted mb-4 small">
                                                {{ __('لأغراض أمنية، يرجى إدخال كلمة المرور الحالية لتأكيد رغبتك في حذف الحساب نهائياً من النظام.') }}
                                            </p>

                                            <div class="password-field mt-3">
                                                <label for="password" class="form-label fw-bold small text-dark mb-2">{{ __('كلمة المرور الحالية') }}</label>
                                                <div class="input-group border rounded-3 overflow-hidden shadow-sm">
                                                    <span class="input-group-text bg-light border-0"><i class="fas fa-lock text-muted"></i></span>
                                                    <input
                                                        id="password"
                                                        name="password"
                                                        type="password"
                                                        class="form-control border-0 bg-light py-2 shadow-none @if($errors->userDeletion->has('password')) is-invalid @endif"
                                                        placeholder="{{ __('أدخل كلمة المرور هنا') }}"
                                                        required
                                                    />
                                                </div>
                                                @if($errors->userDeletion->has('password'))
                                                    <div class="text-danger small mt-2 fw-bold animate__animated animate__headShake">
                                                        <i class="fas fa-times-circle me-1"></i> {{ $errors->userDeletion->first('password') }}
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="modal-footer border-0 pb-4 px-4 d-flex justify-content-start gap-2">
                                            <button type="button" class="btn btn-light px-4 rounded-3 fw-semibold text-muted" data-bs-dismiss="modal">
                                                {{ __('تراجع') }}
                                            </button>
                                            <button type="submit" class="btn btn-danger px-4 rounded-3 fw-bold shadow-sm border-0" style="background: linear-gradient(135deg, #f56565 0%, #c53030 100%);">
                                                {{ __('تأكيد الحذف النهائي') }}
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        </section>
                    </div>
                </div>

                <div class="text-center mt-4 text-muted">
                    <p class="small"><i class="fas fa-shield-alt me-1"></i> نحن نهتم بخصوصيتك حتى في لحظات المغادرة.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- الحفاظ على منطق السكربت لفتح المودال عند الخطأ --}}
    @if($errors->userDeletion->isNotEmpty())
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var myModal = new bootstrap.Modal(document.getElementById('confirmUserDeletionModal'));
            myModal.show();
        });
    </script>
    @endif

    <style>
        /* التنسيقات العصرية الحديثة */
        :root {
            --danger-gradient: linear-gradient(135deg, #f56565 0%, #c53030 100%);
        }

        .card-header-danger {
            background: var(--danger-gradient);
            border-bottom: 0;
        }

        .icon-box-danger {
            width: 70px;
            height: 70px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
            font-size: 2rem;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .transition-all { transition: all 0.3s ease; }
        .transition-all:hover { transform: translateY(-2px); opacity: 0.9; }

        .form-control:focus {
            background-color: #fff !important;
            border-color: #f56565 !important;
            box-shadow: 0 0 0 3px rgba(245, 101, 101, 0.1) !important;
        }

        [dir="rtl"] .modal-header .btn-close { margin-right: auto; margin-left: 0; }
        
        .rounded-5 { border-radius: 2rem !important; }
        .rounded-4 { border-radius: 1.2rem !important; }
    </style>
@endsection