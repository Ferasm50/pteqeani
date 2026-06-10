@extends('admin.layouts.dashboard')

@section('title', 'إدارة المستخدمين')
@section('page-title', 'إدارة المستخدمين')

@section('content')

{{-- العنوان + زر إنشاء --}}
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold">المستخدمين</h2>
        <p class="text-gray-600 text-sm">إدارة حسابات المستخدمين</p>
    </div>

    <a href="{{ route('admin.users.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        <i class="fas fa-plus ml-1"></i> مستخدم جديد
    </a>
</div>

{{-- البحث والفلترة --}}
<form method="GET" class="bg-white p-4 rounded-lg shadow mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">

    <input type="text"
           name="search"
           value="{{ request('search') }}"
           placeholder="بحث بالاسم أو البريد"
           class="border rounded px-3 py-2">

    <select name="role" class="border rounded px-3 py-2">
        <option value="">كل الأدوار</option>
        <option value="student" @selected(request('role')=='student')>طالب</option>
        <option value="instructor" @selected(request('role')=='instructor')>مدرب</option>
        <option value="admin" @selected(request('role')=='admin')>أدمن</option>
    </select>

    <select name="status" class="border rounded px-3 py-2">
        <option value="">كل الحالات</option>
        <option value="active" @selected(request('status')=='active')>نشط</option>
        <option value="inactive" @selected(request('status')=='inactive')>معطل</option>
    </select>

    <button class="bg-gray-800 text-white rounded px-4 py-2">
        <i class="fas fa-search ml-1"></i> بحث
    </button>
</form>

{{-- جدول المستخدمين --}}
<div class="bg-white rounded-lg shadow overflow-x-auto">
    <table class="min-w-full text-right">
        <thead class="bg-gray-100">
        <tr>
            <th class="px-6 py-3">الاسم</th>
            <th class="px-6 py-3">البريد</th>
            <th class="px-6 py-3">الدور</th>
            <th class="px-6 py-3">الحالة</th>
            <th class="px-6 py-3">الإجراءات</th>
        </tr>
        </thead>

        <tbody class="divide-y">
        @forelse($users as $user)
            <tr>
                <td class="px-6 py-4">{{ $user->full_name }}</td>
                <td class="px-6 py-4">{{ $user->email }}</td>

                <td class="px-6 py-4">
                    <span class="px-2 py-1 text-sm rounded bg-gray-200">
                        {{ $user->role }}
                    </span>
                </td>

                <td class="px-6 py-4">
                    @if($user->status === 'active')
                        <span class="text-green-600 font-bold">نشط</span>
                    @else
                        <span class="text-red-600 font-bold">معطل</span>
                    @endif
                </td>

                <td class="px-6 py-4 flex gap-2">

                    {{-- تعديل --}}
                    <a href="{{ route('admin.users.edit', $user) }}"
                       class="bg-blue-500 text-white px-3 py-1 rounded text-sm">
                        تعديل
                    </a>

                    {{-- تفعيل / تعطيل --}}
                    <form method="POST" action="{{ route('admin.users.toggle-status', $user) }}">
                        @csrf
                        @method('PATCH')
                        <button class="bg-yellow-500 text-white px-3 py-1 rounded text-sm">
                            {{ $user->status === 'active' ? 'تعطيل' : 'تفعيل' }}
                        </button>
                    </form>

                    {{-- حذف --}}
                    <form method="POST"
                          action="{{ route('admin.users.destroy', $user) }}"
                          onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-600 text-white px-3 py-1 rounded text-sm">
                            حذف
                        </button>
                    </form>

                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center py-6 text-gray-500">
                    لا يوجد مستخدمون
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
<div class="mt-6">
    {{ $users->withQueryString()->links() }}
</div>

@endsection
