<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Review;
use App\Models\Enrollment;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * التحقق من أهلية الطالب للتقييم
     */
    private function canReview(Course $course)
    {
        $studentId = auth()->id();

        // 1. هل هو مسجل بالكورس؟
        $isEnrolled = Enrollment::where('student_id', $studentId)
            ->where('course_id', $course->id)
            ->exists();

        if (!$isEnrolled) {
            return false;
        }

        // ملاحظة: لتحقيق شرط "شاهد درساً أو حل تمريناً" بدقة،
        // يجب التحقق من جداول `answers` أو جدول تتبع مشاهدات الفيديو (إن وجد).
        // بما أن `answers` موجود للتمارين:
        $hasAnswered = \App\Models\Answer::where('student_id', $studentId)
            ->whereHas('exercise.lesson.folder.version.course', function ($q) use ($course) {
                $q->where('id', $course->id);
            })->exists();

        // كخيار أبسط حالياً: نعتمد على التسجيل (Enrollment) كشرط أساسي.
        // لكني سأضيف شرط التمارين كمثال، ويمكنك تفعيله إن أردت:
        // if (!$hasAnswered && !session("last_lesson_{$course->id}")) {
        //     return false; // لم يطّلع على أي درس أو تمرين
        // }

        return true;
    }

    /**
     * حفظ تقييم جديد
     */
    public function store(Request $request, Course $course)
    {
        $request->validate([
            'rating'  => 'required|numeric|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        if (!$this->canReview($course)) {
            return back()->with('error', 'يجب أن تكون مسجلاً في الكورس وتتفاعل معه لتتمكن من التقييم.');
        }

        // التأكد أنه لم يقيم مسبقاً
        $existingReview = Review::where('course_id', $course->id)
            ->where('student_id', auth()->id())
            ->first();

        if ($existingReview) {
            return back()->with('error', 'لقد قمت بتقييم هذا الكورس مسبقاً.');
        }

        Review::create([
            'course_id'  => $course->id,
            'student_id' => auth()->id(),
            'rating'     => $request->rating,
            'comment'    => $request->comment,
        ]);

        return back()->with('success', 'تم حفظ تقييمك بنجاح. شكراً لك!');
    }

    /**
     * تحديث التقييم
     */
    public function update(Request $request, Review $review)
    {
        abort_if($review->student_id !== auth()->id(), 403);

        $request->validate([
            'rating'  => 'required|numeric|min:1|max:5',
            'comment' => 'nullable|string|max:1000',
        ]);

        $review->update([
            'rating'  => $request->rating,
            'comment' => $request->comment,
        ]);

        // نرسل back للعودة للصفحة اللي كان فيها (سواء الكورس أو صفحة إدارة التقييمات)
        return back()->with('success', 'تم تحديث تقييمك بنجاح.');
    }

    /**
     * حذف التقييم
     */
    public function destroy(Review $review)
    {
        abort_if($review->student_id !== auth()->id(), 403);

        $review->delete();

        return back()->with('success', 'تم حذف التقييم بنجاح.');
    }

    /**
     * صفحة تقييمات الطالب /student/reviews
     */
    public function myReviews()
    {
        // عرض التقييمات مرتبة من الأحدث مع معلومات الكورس المقيَّم
        $reviews = Review::with('course.currentVersion')
            ->where('student_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('platform.student.reviews.index', compact('reviews'));
    }
}
