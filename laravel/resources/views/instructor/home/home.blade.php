<div>
    <!-- We must ship. - Taylor Otwell -->
</div>
@extends('instructor.layouts.dashboard')

@section('title', 'الرئيسية')

@section('page-title', 'لوحة تحكم المدرب')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">

    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500 text-sm mb-2">كورساتي</h3>
        <p class="text-3xl font-bold text-blue-600">{{ $stats['courses'] }}</p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500 text-sm mb-2">الدروس</h3>
        <p class="text-3xl font-bold text-green-600">{{ $stats['lessons'] }}</p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500 text-sm mb-2">الطلاب</h3>
        <p class="text-3xl font-bold text-purple-600">{{ $stats['students'] }}</p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow">
        <h3 class="text-gray-500 text-sm mb-2">الأرباح</h3>
        <p class="text-3xl font-bold text-orange-600">
            {{ number_format($stats['earnings']) }} $
        </p>
    </div>

</div>

@endsection
