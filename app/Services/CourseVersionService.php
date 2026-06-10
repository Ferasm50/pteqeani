<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseVersion;
use App\Models\CourseFolder;
use App\Models\Lesson;
use Illuminate\Support\Facades\DB;

class CourseVersionService
{
    /**
     * إنشاء نسخة جديدة (draft) من النسخة الحالية المعتمدة
     *
     * تنسخ:
     * - بيانات النسخة (title, description, price, thumbnail)
     * - جميع المجلدات (sections)
     * - جميع الدروس (lessons) داخل كل مجلد
     *
     * @return CourseVersion النسخة الجديدة
     */
    public function cloneFromCurrent(Course $course): CourseVersion
    {
        return DB::transaction(function () use ($course) {
            $current = $course->currentVersion;

            if (! $current) {
                abort(404, 'لا توجد نسخة حالية لهذا الكورس.');
            }

            // منع وجود أكثر من draft
            $existingDraft = CourseVersion::where('course_id', $course->id)
                ->where('status', CourseVersion::STATUS_DRAFT)
                ->first();

            if ($existingDraft) {
                // يوجد draft بالفعل → نرجعه بدل إنشاء واحد جديد
                return $existingDraft;
            }

            // حساب رقم النسخة الجديدة
            $nextVersionNumber = CourseVersion::where('course_id', $course->id)
                ->max('version_number') + 1;

            // 1. نسخ بيانات النسخة
            $newVersion = CourseVersion::create([
                'course_id'      => $course->id,
                'version_number' => $nextVersionNumber,
                'status'         => CourseVersion::STATUS_DRAFT,
                'title'          => $current->title,
                'description'    => $current->description,
                'price'          => $current->price,
                'thumbnail'      => $current->thumbnail,
            ]);

            // 2. نسخ المجلدات والدروس
            foreach ($current->sections()->with('lessons')->get() as $section) {
                $newSection = CourseFolder::create([
                    'course_version_id' => $newVersion->id,
                    'title'             => $section->title,
                    'description'       => $section->description,
                    'folder_order'      => $section->folder_order,
                ]);

                foreach ($section->lessons as $lesson) {
                    Lesson::create([
                        'folder_id'    => $newSection->id,
                        'lesson_uuid'  => $lesson->lesson_uuid,
                        'title'        => $lesson->title,
                        'description'  => $lesson->description,
                        'content'      => $lesson->content,
                        'video_path'   => $lesson->video_path,
                        'status'       => $lesson->status,
                        'lesson_order' => $lesson->lesson_order,
                        'duration'     => $lesson->duration,
                        'is_free'      => $lesson->is_free,
                    ]);
                }
            }

            // لم نعد نقوم بتحديث current_version_id هنا للمسودة
            // يجب أن تظل current_version_id تشير للنسخة المعتمدة دائماً

            return $newVersion;
        });
    }

    /**
     * الحصول على النسخة القابلة للتعديل
     *
     * الأولوية:
     * 1. نسخة draft موجودة (لم تُرسل بعد)
     * 2. نسخة rejected موجودة (مرفوضة — يمكن التعديل عليها)
     * 3. إذا كانت النسخة الحالية approved → ننشئ نسخة جديدة
     * 4. إذا كانت pending_review → null (ممنوع التعديل)
     */
    public function getEditableVersion(Course $course): ?CourseVersion
    {
        // 1. هل توجد نسخة draft؟
        $draft = CourseVersion::where('course_id', $course->id)
            ->where('status', CourseVersion::STATUS_DRAFT)
            ->latest('version_number')
            ->first();

        if ($draft) {
            return $draft;
        }

        // 2. هل توجد نسخة rejected؟
        $rejected = CourseVersion::where('course_id', $course->id)
            ->where('status', CourseVersion::STATUS_REJECTED)
            ->latest('version_number')
            ->first();

        if ($rejected) {
            return $rejected;
        }

        // 3. هل توجد نسخة pending؟ → ممنوع التعديل
        $pending = CourseVersion::where('course_id', $course->id)
            ->where('status', CourseVersion::STATUS_PENDING)
            ->exists();

        if ($pending) {
            return null;
        }

        // 4. النسخة الحالية approved → ننشئ نسخة جديدة
        if ($course->currentVersion && $course->currentVersion->status === CourseVersion::STATUS_APPROVED) {
            return $this->cloneFromCurrent($course);
        }

        return null;
    }
}
