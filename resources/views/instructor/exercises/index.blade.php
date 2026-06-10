@extends('instructor.layouts.dashboard')

@section('title', 'تمارين الدرس: ' . $lesson->title)
@section('page-title', 'تمارين الدرس')

@section('content')

{{-- Session Alerts --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">
            <i class="fas fa-tasks text-primary me-2"></i>
            تمارين الدرس: <span class="text-secondary">{{ $lesson->title }}</span>
        </h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ route('instructor.home') }}" class="text-decoration-none">الرئيسية</a></li>
                <li class="breadcrumb-item"><a href="{{ route('instructor.lessons.manage') }}" class="text-decoration-none">إدارة المحتوى</a></li>
                <li class="breadcrumb-item active">تمارين الدرس</li>
            </ol>
        </nav>
    </div>
    <div>
        <a href="{{ route('instructor.lessons.manage') }}" class="btn btn-outline-secondary me-2 shadow-sm">
            <i class="fas fa-arrow-right me-1"></i> رجوع للدروس
        </a>
        <a href="{{ route('instructor.exercises.create', $lesson->lesson_uuid) }}" class="btn btn-primary shadow-sm">
            <i class="fas fa-plus-circle me-1"></i> إضافة تمرين جديد
        </a>
    </div>
</div>

{{-- Exercises Table --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="py-3 px-4 text-center" style="width:60px;">#</th>
                    <th class="py-3 px-4">السؤال</th>
                    <th class="py-3 px-4 text-center">الصعوبة</th>
                    <th class="py-3 px-4 text-center">النقاط</th>
                    <th class="py-3 px-4 text-center">الحالة</th>
                    <th class="py-3 px-4 text-center">الخيارات</th>
                    <th class="py-3 px-4 text-center">العمليات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($exercises as $index => $exercise)
                <tr class="{{ !$exercise->is_active ? 'table-secondary' : '' }}">
                    <td class="text-center text-muted px-4">{{ $index + 1 }}</td>
                    
                    <td class="px-4">
                        <div class="fw-bold text-dark text-truncate" style="max-width:300px;" title="{{ $exercise->question_text }}">
                            {{ Str::limit($exercise->question_text, 50) }}
                        </div>
                    </td>

                    <td class="text-center px-4">
                        @if($exercise->difficulty === 'easy')
                            <span class="badge bg-success bg-opacity-10 text-success px-3 py-2 rounded-pill">سهل</span>
                        @elseif($exercise->difficulty === 'medium')
                            <span class="badge bg-warning bg-opacity-10 text-warning px-3 py-2 rounded-pill">متوسط</span>
                        @else
                            <span class="badge bg-danger bg-opacity-10 text-danger px-3 py-2 rounded-pill">صعب</span>
                        @endif
                    </td>

                    <td class="text-center px-4">
                        <span class="fw-bold text-dark">{{ $exercise->points }}</span>
                    </td>

                    <td class="text-center px-4">
                        @if($exercise->is_active)
                            <span class="badge bg-success px-3 py-2 rounded-pill"><i class="fas fa-check-circle me-1"></i> نشط</span>
                        @else
                            <span class="badge bg-secondary px-3 py-2 rounded-pill"><i class="fas fa-ban me-1"></i> معطّل</span>
                        @endif
                    </td>

                    <td class="text-center px-4">
                        <span class="badge bg-info bg-opacity-10 text-info px-3 py-2 rounded-pill">
                            {{ $exercise->options_count }} خيارات
                        </span>
                    </td>

                    <td class="text-center px-4">
                        <div class="d-flex justify-content-center gap-2">
                            {{-- أزرار التحكم --}}
                            
                            {{-- التعديل --}}
                            <a href="{{ route('instructor.exercises.edit', $exercise->id) }}" class="btn btn-sm btn-outline-primary" title="تعديل">
                                <i class="fas fa-edit"></i>
                            </a>

                            {{-- التفعيل / التعطيل --}}
                            <form action="{{ route('instructor.exercises.toggle', $exercise->id) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من تغيير حالة هذا التمرين؟')">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $exercise->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}" 
                                        title="{{ $exercise->is_active ? 'تعطيل التمرين' : 'تفعيل التمرين' }}">
                                    <i class="fas fa-{{ $exercise->is_active ? 'pause' : 'play' }}"></i>
                                </button>
                            </form>

                            {{-- الحذف --}}
                            <form action="{{ route('instructor.exercises.destroy', $exercise->id) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من حذف هذا التمرين نهائياً؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="حذف">
                                    <i class="fas fa-trash-alt"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5 text-muted">
                        <div class="d-flex flex-column align-items-center">
                            <i class="fas fa-clipboard-list fs-1 mb-3 opacity-25"></i>
                            <p class="mb-0">لا توجد تمارين مضافة لهذا الدرس بعد.</p>
                            <a href="{{ route('instructor.exercises.create', $lesson->lesson_uuid) }}" class="btn btn-primary btn-sm mt-3 shadow-sm">
                                <i class="fas fa-plus me-1"></i> إضافة أول تمرين
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
