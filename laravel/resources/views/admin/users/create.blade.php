@extends('admin.layouts.dashboard')

@section('title', 'إنشاء مستخدم جديد')
@section('page-title', 'إنشاء مستخدم جديد')

@section('content')

<div class="max-w-3xl mx-auto bg-white rounded-lg shadow p-6">

    <h3 class="text-xl font-bold mb-6 text-gray-800">
        إضافة مستخدم جديد
    </h3>

    {{-- Errors --}}
    @if ($errors->any())
        <div class="mb-4 bg-red-100 text-red-700 p-4 rounded">
            <ul class="list-disc pr-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.store') }}">
        @csrf

        {{-- الاسم --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">الاسم الكامل</label>
            <input type="text" name="full_name"
                   value="{{ old('full_name') }}"
                   class="w-full border rounded px-3 py-2 focus:outline-none focus:ring focus:ring-blue-300"
                   required>
        </div>

        {{-- البريد --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">البريد الإلكتروني</label>
            <input type="email" name="email"
                   value="{{ old('email') }}"
                   class="w-full border rounded px-3 py-2"
                   required>
        </div>

        {{-- كلمة المرور --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">كلمة المرور</label>
            <input type="password" name="password"
                   class="w-full border rounded px-3 py-2"
                   required>
        </div>

        {{-- الدور --}}
        <div class="mb-4">
            <label class="block mb-1 font-medium">الدور</label>
            <select name="role"
                    class="w-full border rounded px-3 py-2">
                <option value="student">طالب</option>
                <option value="instructor">مدرب</option>
                <option value="admin">أدمن</option>
            </select>
        </div>

        {{-- الحالة --}}
        <div class="mb-6">
            <label class="block mb-1 font-medium">الحالة</label>
            <select name="status"
                    class="w-full border rounded px-3 py-2">
                <option value="active">نشط</option>
                <option value="inactive">معطل</option>
            </select>
        </div>

        {{-- Buttons --}}
        <div class="flex justify-between">
            <a href="{{ route('admin.users.index') }}"
               class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300">
                رجوع
            </a>

            <button class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                حفظ المستخدم
            </button>
        </div>

    </form>
</div>

@endsection
