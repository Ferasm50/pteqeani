<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * قائمة المستخدمين + بحث + فلترة
     */
    public function index(Request $request)
    {
        $users = User::query()

            ->when($request->search, function ($q) use ($request) {
                $q->where('full_name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            })

            ->when($request->role, fn ($q) =>
                $q->where('role', $request->role)
            )

            ->when($request->status, fn ($q) =>
                $q->where('status', $request->status)
            )

            ->latest()
            ->paginate(10);

        return view('admin.users.users-list', compact('users'));
    }

    /**
     * صفحة إنشاء مستخدم
     */
    public function create()
    {
        return view('admin.users.create');
    }

    /**
     * حفظ مستخدم جديد
     */
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email'     => 'required|email|unique:users',
            'password'  => 'required|min:8',
            'role'      => 'required|in:admin,student,instructor',
        ]);

        User::create([
            'full_name' => $request->full_name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => $request->role,
            'status'    => 'active',
        ]);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'تم إنشاء المستخدم بنجاح');
    }

    /**
     * صفحة التعديل
     */
    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * تحديث المستخدم
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'role'      => 'required|in:admin,student,instructor',
            'status'    => 'required|in:active,inactive',
        ]);

        $user->update($request->only('full_name', 'role', 'status'));

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'تم تحديث المستخدم');
    }

    /**
     * تفعيل / تعطيل
     */
    public function toggleStatus(User $user)
    {
        $user->update([
            'status' => $user->status === 'active' ? 'inactive' : 'active',
        ]);

        return back()->with('success', 'تم تغيير حالة المستخدم');
    }

    /**
     * حذف نهائي
     */
    public function destroy(User $user)
    {
        $user->delete();

        return back()->with('success', 'تم حذف المستخدم');
    }
}
