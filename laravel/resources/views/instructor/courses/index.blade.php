@extends('instructor.layouts.dashboard')

@section('title', 'كورساتي')
@section('page-title', 'كورساتي')

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">كورساتي</h4>
        <p class="text-muted mb-0">
            إدارة جميع الكورسات الخاصة بك
        </p>
    </div>

    <a href="{{ route('instructor.courses.create') }}" class="btn btn-primary">
        <i class="fas fa-plus-circle ms-1"></i>
        إضافة كورس جديد
    </a>
</div>

{{-- Table Card --}}
<div class="card shadow-sm">
    <div class="card-body p-0">

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>الصورة</th>
                        <th>عنوان الكورس</th>
                        <th>التصنيف</th>
                        <th>السعر</th>
                        <th>الحالة</th>
                        <th>تاريخ الإنشاء</th>
                        <th class="text-end">الإجراءات</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($courses as $course)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            {{-- Thumbnail --}}
                            <td>
                                <img
                                    src="{{ $course->thumbnail 
                                        ? asset('storage/'.$course->thumbnail) 
                                        : 'https://placehold.co/60x40?text=No+Image' }}"
                                    class="rounded"
                                    width="60"
                                    height="40"
                                    style="object-fit: cover;"
                                >
                            </td>

                            {{-- Title --}}
                            <td>
                                <strong>{{ $course->title }}</strong>
                            </td>

                            {{-- Category --}}
                            <td>
                                {{ $course->category->name ?? '-' }}
                            </td>

                            {{-- Price --}}
                            <td>
                                {{ number_format($course->price, 2) }} $
                            </td>

                            {{-- Status --}}
                            <td>
                                @if($course->status === 'draft')
                                    <span class="badge bg-secondary">مسودة</span>
                                @elseif($course->status === 'pending')
                                    <span class="badge bg-warning text-dark">بانتظار المراجعة</span>
                                @elseif($course->status === 'approved')
                                    <span class="badge bg-success">منشور</span>
                                @elseif($course->status === 'rejected')
                                    <span class="badge bg-danger">مرفوض</span>
                                @endif
                            </td>

                            {{-- Created At --}}
                            <td>
                                {{ $course->created_at->format('Y-m-d') }}
                            </td>

                            {{-- Actions --}}
                            <td class="text-end">

                                {{-- Edit --}}
                                <a href="{{ route('instructor.courses.edit', $course) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>

                                {{-- Delete --}}
                                <form action="{{ route('instructor.courses.destroy', $course) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('هل أنت متأكد من حذف الكورس؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>

                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                لا يوجد كورسات حتى الآن
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</div>

@endsection
