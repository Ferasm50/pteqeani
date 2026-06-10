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
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            // Instructor Fields
            'bio' => 'nullable|string',
            'cv' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
            'certificates' => 'nullable|string',
        ]);

        $data = [
            'full_name' => $request->full_name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => $request->role,
            'status'    => 'active',
        ];

        if ($request->hasFile('profile_picture')) {
            $data['profile_picture'] = $request->file('profile_picture')->store('profile_pictures', 'public');
        }

        $user = User::create($data);

        // إذا كان الدور "مدرب"، ننشئ سجل في جدول Instructors
        if ($request->role === 'instructor') {
            $instructorData = [
                'user_id' => $user->id,
                'bio' => $request->bio,
                'certificates' => $request->certificates,
                'is_completed' => false, // Will be considered complete if critical fields are present? Let's keep it false for now or check.
            ];

            if ($request->hasFile('cv')) {
                $instructorData['cv'] = $request->file('cv')->store('instructors/cv', 'public');
            }

            \App\Models\Instructor::create($instructorData);
        }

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
            'status'    => 'required|in:active,inactive,pending',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            // Instructor Fields
            'bio' => 'nullable|string',
            'cv' => 'nullable|file|mimes:pdf,jpg,jpeg,png',
            'certificates' => 'nullable|string',
        ]);

        $data = $request->only('full_name', 'role', 'status');

        if ($request->hasFile('profile_picture')) {
            // حذف الصورة القديمة إذا وجدت
            if ($user->profile_picture && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->profile_picture)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($user->profile_picture);
            }
            $data['profile_picture'] = $request->file('profile_picture')->store('profile_pictures', 'public');
        }

        $user->update($data);

        // التعامل مع بيانات المدرب
        if ($request->role === 'instructor') {
            // التأكد من وجود سجل Instructor
            $instructor = $user->instructor ?? \App\Models\Instructor::create(['user_id' => $user->id]);

            $instructorData = [
                'bio' => $request->bio,
                'certificates' => $request->certificates,
                // 'is_completed' => true // Maybe? Or let them finish.
            ];

            if ($request->hasFile('cv')) {
                 if ($instructor->cv && \Illuminate\Support\Facades\Storage::disk('public')->exists($instructor->cv)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($instructor->cv);
                }
                $instructorData['cv'] = $request->file('cv')->store('instructors/cv', 'public');
            }

            $instructor->update($instructorData);
        }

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
        if ($user->profile_picture && \Illuminate\Support\Facades\Storage::disk('public')->exists($user->profile_picture)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($user->profile_picture);
        }

        $user->delete();

        return back()->with('success', 'تم حذف المستخدم');
    }
}
