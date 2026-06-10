<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;

class StudentCoursesController extends Controller
{
    /**
     * عرض الكورسات المشتراة (من جدول enrollments)
     */
    public function index()
    {
        $enrollments = Enrollment::where('student_id', auth()->id())
            ->with([
                'course.currentVersion',
                'course.instructor',
            ])
            ->latest('enroll_date')
            ->paginate(12);

        return view('platform.student.courses.index', compact('enrollments'));
    }
}
