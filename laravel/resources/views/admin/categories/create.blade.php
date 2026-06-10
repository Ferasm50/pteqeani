@extends('admin.layouts.dashboard')

@section('title', 'إنشاء تصنيف')
@section('page-title', 'إنشاء تصنيف جديد')

@section('content')

<div class="bg-white shadow rounded-lg p-6 max-w-xl">

    <form method="POST" action="{{ route('admin.categories.store') }}">
        @csrf

        {{-- الاسم --}}
        <div class="mb-4">
            <label class="block mb-1 font-semibold">اسم التصنيف</label>
            <input type="text" name="name"
                   value="{{ old('name') }}"
                   class="w-full border rounded p-2"
                   required>
            @error('name')
                <small class="text-red-600">{{ $message }}</small>
            @enderror
        </div>

        {{-- الوصف --}}
        <div class="mb-4">
            <label class="block mb-1 font-semibold">الوصف</label>
            <textarea name="description"
                      class="w-full border rounded p-2"
                      rows="3">{{ old('description') }}</textarea>
        </div>

        {{-- أزرار --}}
        <div class="flex gap-3">
            <button class="px-4 py-2 bg-blue-600 text-white rounded">
                حفظ
            </button>

            <a href="{{ route('admin.categories.index') }}"
               class="px-4 py-2 bg-gray-300 rounded">
                إلغاء
            </a>
        </div>
    </form>

</div>
@endsection
