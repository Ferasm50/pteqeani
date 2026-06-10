@php
    $layout = 'platform.layouts.app';
    if(auth()->user()->role === 'admin') {
        $layout = 'admin.layouts.dashboard';
    } elseif(auth()->user()->role === 'instructor') {
        $layout = 'instructor.layouts.dashboard';
    }
@endphp

@extends($layout)

@section('title', 'حذف الحساب')
@section('page-title', 'حذف الحساب')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-danger bg-opacity-10 border-0 pt-4 px-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-white p-2 rounded-3 me-3 text-danger shadow-sm">
                            <i class="fas fa-user-times fs-4"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0 text-danger">حذف الحساب</h4>
                            <p class="text-danger text-opacity-75 small mb-0">إجراء نهائي لا يمكن التراجع عنه.</p>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    <div class="alert alert-warning border-0 rounded-3 d-flex align-items-start" role="alert">
                        <i class="fas fa-exclamation-triangle mt-1 me-3 fs-5"></i>
                        <div>
                            <h6 class="fw-bold">تنبيه هام!</h6>
                            <p class="mb-0 small">
                                بمجرد حذف حسابك، سيتم حذف جميع الموارد والبيانات المرتبطة به بشكل نهائي. 
                                قبل المتابعة، يرجى تحميل أي بيانات أو معلومات ترغب في الاحتفاظ بها.
                            </p>
                        </div>
                    </div>

                    <form method="post" action="{{ route('profile.destroy') }}" class="mt-4">
                        @csrf
                        @method('delete')

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold">كلمة المرور لتأكيد الحذف</label>
                            <input type="password" class="form-control" id="password" name="password" 
                                   placeholder="أدخل كلمة المرور الحالية" required>
                            @error('password', 'userDeletion')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                             <a href="{{ route('profile.show') }}" class="btn btn-light rounded-3 px-4">
                                إلغاء
                            </a>
                            <button type="button" class="btn btn-danger rounded-3 px-4" 
                                    data-bs-toggle="modal" data-bs-target="#confirmDeleteModal"
                                    @if(auth()->user()->role === 'admin') disabled title="لا يمكن حذف حساب المسؤول" @endif>
                                حذف الحساب
                            </button>
                            
                            @if(auth()->user()->role === 'admin')
                                <p class="text-danger small mt-2 mb-0">
                                    <i class="fas fa-lock me-1"></i> لا يمكن حذف حساب المسؤول من خلال هذه الواجهة لأسباب أمنية.
                                </p>
                            @endif
                        </div>

                        <!-- Modal Confirmation -->
                        <div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content rounded-4 border-0 shadow-lg">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title fw-bold text-danger" id="confirmDeleteModalLabel">هل أنت متأكد؟</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        هل أنت متأكد حقاً أنك تريد حذف حسابك؟ هذه العملية لا رجعة فيها.
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">تراجع</button>
                                        <button type="submit" class="btn btn-danger rounded-3 px-4">نعم، احذف حسابي</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection