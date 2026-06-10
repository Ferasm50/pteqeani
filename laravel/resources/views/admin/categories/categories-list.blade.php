@extends('admin.layouts.dashboard')

@section('title', 'إدارة التصنيفات')
@section('page-title', 'إدارة التصنيفات')

@section('content')

{{-- رسائل --}}
@if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
        {{ session('error') }}
    </div>
@endif

<div class="bg-white shadow rounded-lg p-6">

    {{-- Header --}}
    <div class="flex justify-between items-center mb-6">
        <h3 class="text-xl font-bold">قائمة التصنيفات</h3>

        <a href="{{ route('admin.categories.create') }}"
           class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            + إنشاء تصنيف
        </a>
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto">
        <table class="w-full border">
            <thead class="bg-gray-100">
                <tr>
                    <th class="p-3 text-right">#</th>
                    <th class="p-3 text-right">اسم التصنيف</th>
                    <th class="p-3 text-right">الوصف</th>
                    <th class="p-3 text-center">عدد الكورسات</th>
                    <th class="p-3 text-center">الإجراءات</th>
                </tr>
            </thead>

            <tbody>
                @forelse($categories as $category)
                <tr class="border-t">
                    <td class="p-3">{{ $category->id }}</td>
                    <td class="p-3 font-semibold">{{ $category->name }}</td>
                    <td class="p-3 text-gray-600">
                        {{ $category->description ?? '—' }}
                    </td>

                    <td class="p-3 text-center">
                        {{ $category->courses_count }}
                    </td>

                    <td class="p-3 text-center flex justify-center gap-2">

                        {{-- تعديل --}}
                        <a href="{{ route('admin.categories.edit', $category) }}"
                           class="px-3 py-1 bg-blue-500 text-white rounded text-sm">
                            تعديل
                        </a>

                        {{-- حذف --}}
                        <form method="POST"
                              action="{{ route('admin.categories.destroy', $category) }}"
                              onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                            @csrf
                            @method('DELETE')

                            <button
                                class="px-3 py-1 text-sm rounded
                                {{ $category->courses_count > 0
                                    ? 'bg-gray-300 cursor-not-allowed'
                                    : 'bg-red-600 text-white' }}"
                                {{ $category->courses_count > 0 ? 'disabled' : '' }}>
                                حذف
                            </button>
                        </form>

                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="p-6 text-center text-gray-500">
                        لا توجد تصنيفات بعد
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
