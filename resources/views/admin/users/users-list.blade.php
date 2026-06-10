@extends('admin.layouts.dashboard')

@section('title', 'إدارة المستخدمين')
@section('page-title', 'إدارة المستخدمين')

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h4 fw-bold mb-1">المستخدمين</h2>
        <p class="text-muted small mb-0">إدارة حسابات المستخدمين والتحكم في صلاحياتهم</p>
    </div>

    <a href="{{ route('admin.users.create') }}"
       class="btn btn-primary shadow-sm rounded-3">
        <i class="fas fa-plus me-2"></i> مستخدم جديد
    </a>
</div>

{{-- Filters --}}
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">بحث</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-search text-muted"></i></span>
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="الاسم أو البريد الإلكتروني..."
                           class="form-control border-start-0 shadow-none">
                </div>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">الدور</label>
                <select name="role" class="form-select shadow-none">
                    <option value="">الكل</option>
                    <option value="student" @selected(request('role')=='student')>طالب</option>
                    <option value="instructor" @selected(request('role')=='instructor')>مدرب</option>
                    <option value="admin" @selected(request('role')=='admin')>أدمن</option>
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-bold text-muted">الحالة</label>
                <select name="status" class="form-select shadow-none">
                    <option value="">الكل</option>
                    <option value="active" @selected(request('status')=='active')>نشط</option>
                    <option value="inactive" @selected(request('status')=='inactive')>معطل</option>
                    <option value="pending" @selected(request('status')=='pending')>قيد الانتظار</option>
                </select>
            </div>

            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-dark w-100 shadow-sm">
                    تطبيق
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Users Table --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="py-3 px-4 text-center" style="width: 80px;">#</th>
                    <th class="py-3 px-4" style="width: 250px;">المستخدم</th>
                    <th class="py-3 px-4">الدور</th>
                    <th class="py-3 px-4">الحالة</th>
                    <th class="py-3 px-4">تاريخ الانضمام</th>
                    <th class="py-3 px-4 text-center">الإجراءات</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                <tr>
                    <td class="text-center text-muted">{{ $loop->iteration }}</td>

                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ $user->profile_picture ? asset('storage/' . $user->profile_picture) : 'https://ui-avatars.com/api/?background=random&name='.urlencode($user->full_name) }}"
                                 alt="{{ $user->full_name }}"
                                 class="rounded-circle object-fit-cover shadow-sm"
                                 style="width: 45px; height: 45px;">
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">{{ $user->full_name }}</h6>
                                <small class="text-muted">{{ $user->email }}</small>
                            </div>
                        </div>
                    </td>

                    <td>
                        @php
                            $roleClass = match($user->role) {
                                'admin' => 'bg-danger bg-opacity-10 text-danger',
                                'instructor' => 'bg-primary bg-opacity-10 text-primary',
                                default => 'bg-secondary bg-opacity-10 text-secondary',
                            };
                            $roleLabel = match($user->role) {
                                'admin' => 'مدير النظام',
                                'instructor' => 'مدرب',
                                default => 'طالب',
                            };
                        @endphp
                        <span class="badge {{ $roleClass }} px-3 py-2 rounded-pill fw-normal">
                            {{ $roleLabel }}
                        </span>
                    </td>

                    <td>
                        @if($user->status === 'active')
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-normal">
                                <i class="fas fa-check-circle me-1"></i> نشط
                            </span>
                        @elseif($user->status === 'pending')
                            <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2 fw-normal">
                                <i class="fas fa-hourglass-half me-1"></i> قيد الانتظار
                            </span>
                        @else
                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2 fw-normal">
                                <i class="fas fa-times-circle me-1"></i> معطل
                            </span>
                        @endif
                    </td>

                    <td class="text-muted small">
                        {{ $user->created_at->format('Y-m-d') }}
                    </td>

                    <td>
                        <div class="d-flex justify-content-center gap-2">
                            {{-- تعديل --}}
                            <a href="{{ route('admin.users.edit', $user) }}"
                               class="btn btn-sm btn-light text-primary shadow-sm"
                               data-bs-toggle="tooltip"
                               title="تعديل">
                                <i class="fas fa-edit"></i>
                            </a>

                            {{-- تفعيل / تعطيل --}}
                            <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-sm {{ $user->status === 'active' ? 'btn-light text-warning' : 'btn-light text-success' }} shadow-sm"
                                        title="{{ $user->status === 'active' ? 'تعطيل الحساب' : ($user->status === 'pending' ? 'موافقة وتفعيل' : 'تفعيل الحساب') }}">
                                    <i class="fas {{ $user->status === 'active' ? 'fa-ban' : 'fa-check' }}"></i>
                                </button>
                            </form>

                            {{-- حذف --}}
                            <form method="POST"
                                  action="{{ route('admin.users.destroy', $user) }}"
                                  onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-light text-danger shadow-sm"
                                        title="حذف نهائي">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <div class="d-flex flex-column align-items-center">
                            <i class="fas fa-users-slash fs-1 mb-3 opacity-25"></i>
                            <p class="mb-0">لا يوجد مستخدمين مطابقين للبحث</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $users->withQueryString()->links() }}
        </div>
    @endif
</div>

@endsection

@push('styles')
<style>
    .avatar-upload {
        position: relative;
        max-width: 205px;
        margin: 10px auto;
    }
</style>
@endpush
