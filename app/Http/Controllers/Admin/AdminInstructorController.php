<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\InstructorBalance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminInstructorController extends Controller
{
    /**
     * صفحة جميع المدربين (نشط مرفوض قيد المراجعة)
     */
    public function index(Request $request)
    {
        $query = User::with(['instructor.balance'])->where('role', 'instructor');

        // فلترة بالحالة
        if ($request->has('status') && $request->status !== '') {
            $query->where('status', $request->status);
        }

        // بحث
        if ($request->has('search') && $request->search !== '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // جلب الإحصائيات (الكورسات المنشورة والمبيعات)
        $instructors = $query->paginate(15);

        
        foreach ($instructors as $instructor) {
            $instructor->published_courses_count = Course::where('instructor_id', $instructor->id)
                ->where('is_published', true)
                ->where('is_active', true)
                ->count();
            
            // To get sales, sum sales from the DB
            $instructor->total_sales_count = DB::table('course_sales')
                ->join('courses', 'course_sales.course_id', '=', 'courses.id')
                ->where('courses.instructor_id', $instructor->id)
                ->count();
            
            $instructor->total_earnings = $instructor->instructor?->balance?->total_earnings ?? 0;
        }

        $stats = [
            'total' => User::where('role', 'instructor')->count(),
            'active' => User::where('role', 'instructor')->where('status', 'active')->count(),
            'pending' => User::where('role', 'instructor')->where('status', 'pending')->count(),
            'rejected' => User::where('role', 'instructor')->where('status', 'rejected')->count(),
        ];

        return view('admin.instructors.index', compact('instructors', 'stats'));
    }

    /**
     * صفحة تفاصيل المدرب (Dashboard مصغرة)
     */
    public function show(User $instructor)
    {
        if ($instructor->role !== 'instructor') {
            abort(404, 'المستخدم ليس مدرب');
        }

        $instructor->load(['instructor.balance']);

        // الإحصائيات
        $coursesCount = Course::where('instructor_id', $instructor->id)->count();
        $publishedCoursesCount = Course::where('instructor_id', $instructor->id)
                ->where('is_published', true)
                ->where('is_active', true)
                ->count();

        $salesCount = DB::table('course_sales')
            ->join('courses', 'course_sales.course_id', '=', 'courses.id')
            ->where('courses.instructor_id', $instructor->id)
            ->count();

        // الكورسات
        $courses = Course::with('currentVersion')
            ->where('instructor_id', $instructor->id)
            ->withCount(['versions'])
            ->get();

        // ربط عدد الطلاب لكل كورس
        foreach ($courses as $course) {
            $course->students_count = DB::table('course_sales')
                ->where('course_id', $course->id)
                ->count();
            
            $course->total_earnings = DB::table('course_sales')
                ->where('course_id', $course->id)
                ->sum('instructor_share') ?? 0;
        }

        return view('admin.instructors.show', compact('instructor', 'coursesCount', 'publishedCoursesCount', 'salesCount', 'courses'));
    }

    /**
     * صفحة طلبات تسجيل المدربين المعلقة
     */
    public function pending()
    {
        $pendingInstructors = User::with(['instructor'])
            ->where('role', 'instructor')
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.instructors.pending', compact('pendingInstructors'));
    }

    /**
     * قبول المدرب
     */
    public function approve(User $instructor)
    {
        if ($instructor->role !== 'instructor') {
            return back()->with('error', 'هذا المستخدم ليس مدرباً');
        }

        DB::transaction(function () use ($instructor) {
            $instructor->update(['status' => 'active']);
            
            // Generate instructor balance if it doesn't exist
            if ($instructor->instructor && !$instructor->instructor->balance) {
                InstructorBalance::create([
                    'instructor_id' => $instructor->instructor->id,
                    'total_earnings' => 0,
                    'pending_amount' => 0,
                    'available_balance' => 0,
                    'withdrawn_amount' => 0,
                ]);
            }
        });

        return back()->with('success', 'تم قبول المدرب بنجاح وتفعيل حسابه.');
    }

    /**
     * رفض المدرب
     */
    public function reject(User $instructor)
    {
        if ($instructor->role !== 'instructor') {
            return back()->with('error', 'هذا المستخدم ليس مدرباً');
        }

        $instructor->update(['status' => 'rejected']);

        return back()->with('success', 'تم رفض طلب المدرب.');
    }
}
