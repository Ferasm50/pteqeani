<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RejectCourseRequest;
use App\Models\Course;
use App\Models\CourseVersion;
use Illuminate\Support\Facades\DB;

class AdminCourseController extends Controller
{
    /**
     * عرض جميع الكورسات مع الإحصائيات
     */
    public function index()
    {
        $courses = Course::with(['instructor', 'activeVersion.sections.lessons'])
            ->latest()
            ->paginate(15);

        $stats = [
            'total'    => Course::count(),
            'pending'  => CourseVersion::where('status', CourseVersion::STATUS_PENDING)->count(),
            'approved' => CourseVersion::where('status', CourseVersion::STATUS_APPROVED)->count(),
            'rejected' => CourseVersion::where('status', CourseVersion::STATUS_REJECTED)->count(),
        ];

        return view('admin.courses.index', compact('courses', 'stats'));
    }

    /**
     * عرض طلبات النشر المعلقة فقط
     */
    public function pending()
    {
        $courses = Course::with(['instructor', 'activeVersion.sections.lessons'])
            ->whereHas('activeVersion', function ($q) {
                $q->where('status', CourseVersion::STATUS_PENDING);
            })
            ->latest('updated_at')
            ->paginate(15);

        return view('admin.courses.pending', compact('courses'));
    }

    /**
     * عرض تفاصيل كورس (قراءة فقط — الأدمن لا يعدّل المحتوى)
     */
    public function show(Course $course)
    {
        $course->load([
            'instructor',
            'activeVersion.sections' => fn ($q) => $q->orderBy('folder_order'),
            'activeVersion.sections.lessons',
        ]);

        return view('admin.courses.show', compact('course'));
    }

    /**
     * قبول الكورس (تغيير حالة النسخة إلى approved)
     */
    public function approve(Course $course)
    {
        $version = $course->activeVersion;

        if (! $version || $version->status !== CourseVersion::STATUS_PENDING) {
            return back()->with('error', 'لا يمكن قبول هذا الكورس لأن حالته ليست قيد المراجعة.');
        }

        DB::transaction(function () use ($course, $version) {
            $version->update([
                'status'           => CourseVersion::STATUS_APPROVED,
                'rejection_reason' => null,
            ]);

            $course->update([
                'current_version_id' => $version->id,
                'is_published'       => true,
                'publish_date'       => now(),
            ]);
        });

        return redirect()
            ->route('admin.courses.show', $course)
            ->with('success', 'تم قبول الكورس ونشره بنجاح.');
    }

    /**
     * رفض الكورس مع سبب الرفض
     */
    public function reject(RejectCourseRequest $request, Course $course)
    {
        $version = $course->activeVersion;

        if (! $version || $version->status !== CourseVersion::STATUS_PENDING) {
            return back()->with('error', 'لا يمكن رفض هذا الكورس لأن حالته ليست قيد المراجعة.');
        }

        DB::transaction(function () use ($request, $version) {
            $version->update([
                'status'           => CourseVersion::STATUS_REJECTED,
                'rejection_reason' => $request->validated('rejection_reason'),
            ]);
        });

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'تم رفض الكورس وإخطار المدرب.');
    }

    /**
     * تعطيل / تفعيل الكورس مؤقتاً
     */
    public function toggleStatus(Course $course)
    {
        $course->update([
            'is_active' => ! $course->is_active,
        ]);

        $status = $course->is_active ? 'تم تفعيل' : 'تم تعطيل';

        return back()->with('success', "$status الكورس بنجاح.");
    }
}
