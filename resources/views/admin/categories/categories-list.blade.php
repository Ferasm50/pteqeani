@extends('admin.layouts.dashboard')

@section('title', 'إدارة التصنيفات')
@section('page-title', 'إدارة التصنيفات')

@section('content')

{{-- رسائل --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4">

    {{-- Header --}}
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="fw-bold mb-0">قائمة التصنيفات</h5>

        <a href="{{ route('admin.categories.create') }}"
           class="btn btn-primary rounded-3">
            <i class="fas fa-plus ms-1"></i> إنشاء تصنيف
        </a>
    </div>

    {{-- Table --}}
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="py-3 px-4 text-center" style="width: 60px;">#</th>
                    <th class="py-3 px-4" style="width: 100px;">الصورة</th>
                    <th class="py-3 px-4">اسم التصنيف</th>
                    <th class="py-3 px-4">الوصف</th>
                    <th class="py-3 px-4 text-center">عدد الكورسات</th>
                    <th class="py-3 px-4 text-center">الإجراءات</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $category)
                <tr>
                    <td class="text-center text-muted">{{ $loop->iteration }}</td>
                    
                    <td class="text-center">
                        @if($category->image_path)
                            <img src="{{ Storage::url($category->image_path) }}" 
                                 alt="{{ $category->name }}" 
                                 class="rounded-3 shadow-sm object-fit-cover"
                                 style="width: 50px; height: 50px;">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light rounded-3 text-secondary"
                                 style="width: 50px; height: 50px;">
                                <i class="fas fa-image"></i>
                            </div>
                        @endif
                    </td>

                    <td class="fw-bold">{{ $category->name }}</td>
                    
                    <td class="text-muted small">
                        {{ \Illuminate\Support\Str::limit($category->description ?? '—', 50) }}
                    </td>

                    <td class="text-center">
                        <span class="badge bg-info bg-opacity-10 text-info rounded-pill px-3">
                            {{ $category->courses_count }}
                        </span>
                    </td>

                    <td class="text-center">
                        <div class="d-flex justify-content-center gap-2">
                            {{-- تعديل --}}
                            <a href="{{ route('admin.categories.edit', $category) }}"
                               class="btn btn-sm btn-outline-primary"
                               title="تعديل">
                                <i class="fas fa-edit"></i>
                            </a>

                            {{-- حذف --}}
                            <form method="POST"
                                  action="{{ route('admin.categories.destroy', $category) }}"
                                  onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                @csrf
                                @method('DELETE')

                                <button
                                    class="btn btn-sm btn-outline-danger"
                                    title="حذف"
                                    {{ $category->courses_count > 0 ? 'disabled' : '' }}>
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-5 text-center text-muted">
                        <div class="d-flex flex-column align-items-center">
                            <i class="fas fa-inbox fs-1 mb-3 opacity-25"></i>
                            <p class="mb-0">لا توجد تصنيفات بعد</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
