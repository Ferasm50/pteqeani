<?php

namespace App\Policies;

use App\Models\Course;
use App\Models\CourseVersion;
use App\Models\User;

class CoursePolicy
{
    /**
     * تعديل بيانات الكورس
     *
     * - المدرب هو المالك
     * - النسخة الحالية ليست pending_review
     * - إذا approved → سيتم إنشاء نسخة جديدة تلقائياً في Controller
     */
    public function update(User $user, Course $course): bool
    {
        if ($user->id !== $course->instructor_id) {
            return false;
        }

        // نستخدم activeVersion (الأحدث) لمعرفة هل الكورس قيد المراجعة
        $latest = $course->activeVersion;
        if (! $latest) {
            return false;
        }

        // ممنوع التعديل أثناء المراجعة (لا يوجد نسخة pending)
        if ($course->hasPendingVersion()) {
            return false;
        }

        // draft, rejected, approved → مسموح (approved ستُنشأ نسخة جديدة تلقائياً)
        return true;
    }

    /**
     * حذف الكورس
     * يُسمح فقط إذا المدرب هو المالك والنسخة ليست pending
     */
    public function delete(User $user, Course $course): bool
    {
        if ($user->id !== $course->instructor_id) {
            return false;
        }

        // ممنوع الحذف إذا كان هناك نسخة pending
        return ! $course->hasPendingVersion();
    }

    /**
     * إدارة المحتوى (مجلدات + دروس)
     *
     * - المدرب هو المالك
     * - النسخة الحالية ليست pending_review
     * - إذا approved → يجب إنشاء نسخة جديدة أولاً (يتم في Controller)
     */
    public function manageContent(User $user, Course $course): bool
    {
        if ($user->id !== $course->instructor_id) {
            return false;
        }

        // ممنوع إدارة المحتوى أثناء المراجعة
        if ($course->hasPendingVersion()) {
            return false;
        }

        return true;
    }

    /**
     * طلب النشر
     * يُسمح فقط إذا: المدرب هو المالك + النسخة الحالية draft أو rejected
     */
    public function requestPublish(User $user, Course $course): bool
    {
        if ($user->id !== $course->instructor_id) {
            return false;
        }

        // التحقق من وجود نسخة draft أو rejected (بغض النظر عن current_version_id)
        $hasEditable = CourseVersion::where('course_id', $course->id)
            ->whereIn('status', [
                CourseVersion::STATUS_DRAFT,
                CourseVersion::STATUS_REJECTED,
            ])
            ->exists();

        return $hasEditable;
    }
}
