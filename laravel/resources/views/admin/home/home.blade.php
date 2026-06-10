
@extends('admin.layouts.dashboard')

@section('title', 'لوحة تحكم الأدمن')
@section('page-title', 'الرئيسية')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">

    {{-- المستخدمين --}}
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-gray-500 text-sm">إجمالي المستخدمين</h3>
                <p class="text-3xl font-bold">{{ $stats['users'] ?? 0 }}</p>
            </div>
            <i class="fas fa-users text-4xl text-blue-500"></i>
        </div>
    </div>

    {{-- الطلاب --}}
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-gray-500 text-sm">الطلاب</h3>
                <p class="text-3xl font-bold">{{ $stats['students'] ?? 0 }}</p>
            </div>
            <i class="fas fa-user-graduate text-4xl text-green-500"></i>
        </div>
    </div>

    {{-- المدربين --}}
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-gray-500 text-sm">المدربين</h3>
                <p class="text-3xl font-bold">{{ $stats['instructors'] ?? 0 }}</p>
            </div>
            <i class="fas fa-chalkboard-teacher text-4xl text-purple-500"></i>
        </div>
    </div>

    {{-- الكورسات --}}
    <div class="bg-white p-6 rounded-lg shadow">
        <div class="flex items-center justify-between">
            <div>
                <h3 class="text-gray-500 text-sm">الكورسات</h3>
                <p class="text-3xl font-bold">{{ $stats['courses'] ?? 0 }}</p>
            </div>
            <i class="fas fa-book text-4xl text-orange-500"></i>
        </div>
    </div>

</div>

{{-- رسالة ترحيب --}}
<div class="bg-white p-6 rounded-lg shadow">
    <h2 class="text-xl font-bold mb-2">مرحبًا بك 👋</h2>
    <p class="text-gray-600">
        من هنا يمكنك إدارة المستخدمين، الكورسات، المدربين، ومتابعة أداء المنصة.
    </p>
</div>

@endsection
