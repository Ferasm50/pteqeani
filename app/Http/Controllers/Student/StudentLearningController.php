<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Exercise;
use App\Models\Lesson;
use App\Models\Answer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentLearningController extends Controller
{
    /**
     * التحقق من أن الطالب مسجل في الكورس
     */
    private function checkEnrollment(Course $course): bool
    {
        return Enrollment::where('student_id', auth()->id())
            ->where('course_id', $course->id)
            ->exists();
    }

    /* =====================================================
     | صفحة التعلم الموحدة  /course/{course}/learn
     ===================================================== */
    public function learnPage(Course $course, Request $request)
    {
        abort_if(!$this->checkEnrollment($course), 403, 'يجب الاشتراك في الكورس أولاً.');

        $course->load([
            'currentVersion.folders.lessons.exercises.options',
            'instructor',
        ]);

        abort_if(!$course->currentVersion, 404);

        $folders = $course->currentVersion->folders;

        // جلب كل الدروس بالترتيب
        $allLessons = $folders->flatMap(fn($f) => $f->lessons)->values();
        abort_if($allLessons->isEmpty(), 404);

        $requestedLessonId = $request->query('lesson_id');
        $lastWatchedId     = session("last_lesson_{$course->id}");
        $currentLessonId   = $requestedLessonId ?? $lastWatchedId ?? $allLessons->first()->id;

        $lesson = $allLessons->firstWhere('id', (int) $currentLessonId) ?? $allLessons->first();

        // حفظ الدرس الحالي في session
        session(["last_lesson_{$course->id}" => $lesson->id]);

        $currentIndex = $allLessons->search(fn($l) => $l->id === $lesson->id);
        $prevLesson   = $currentIndex > 0 ? $allLessons[$currentIndex - 1] : null;
        $nextLesson   = $currentIndex < $allLessons->count() - 1 ? $allLessons[$currentIndex + 1] : null;

        // حساب الإجمالي لكل التمارين في الكورس
        $exercisesColl = collect();
        foreach ($folders as $f) {
            foreach ($f->lessons as $l) {
                $exercisesColl = $exercisesColl->merge($l->exercises->where('is_active', true));
            }
        }
        $totalExercises = $exercisesColl->count();

        // إجابات الطالب لكل الكورس
        $studentAnswers = Answer::where('student_id', auth()->id())
            ->whereIn('exercise_id', $exercisesColl->pluck('id'))
            ->get()
            ->keyBy('exercise_id');

        $solvedExercises    = $studentAnswers->count();
        $progressPercentage = $totalExercises > 0
            ? round(($solvedExercises / $totalExercises) * 100)
            : 0;

        // تمارين الدرس الحالي (مع خياراتها) - محملة بالفعل من eager loading أعلاه
        $currentExercises = $lesson->exercises->where('is_active', true)->values();

        return view('platform.student.learning.learn', compact(
            'course',
            'folders',
            'lesson',
            'prevLesson',
            'nextLesson',
            'allLessons',
            'totalExercises',
            'solvedExercises',
            'progressPercentage',
            'studentAnswers',
            'currentExercises'
        ));
    }
    /*    | AJAX: بيانات درس  GET /lesson/{lesson}/data */
    public function lessonData(Lesson $lesson)
    {
        $lesson->load(['folder.version.course', 'exercises.options']);
        $course = $lesson->folder?->version?->course;

        abort_if(!$course, 404);
        abort_if(!$this->checkEnrollment($course), 403);

        $course->load(['currentVersion.folders.lessons.exercises']);
        $folders    = $course->currentVersion->folders;
        $allLessons = $folders->flatMap(fn($f) => $f->lessons)->values();

        $currentIndex = $allLessons->search(fn($l) => $l->id === $lesson->id);
        $prevLesson   = $currentIndex > 0 ? $allLessons[$currentIndex - 1] : null;
        $nextLesson   = $currentIndex < $allLessons->count() - 1 ? $allLessons[$currentIndex + 1] : null;

        // إجابات الطالب لهذا الدرس فقط
        $activeExercises = $lesson->exercises->where('is_active', true)->values();
        $studentAnswers  = Answer::where('student_id', auth()->id())
            ->whereIn('exercise_id', $activeExercises->pluck('id'))
            ->get()
            ->keyBy('exercise_id');

        // تمارين مع خياراتها وحالة الإجابة
        $exercises = $activeExercises->map(function ($ex) use ($studentAnswers) {
            $ans = $studentAnswers->get($ex->id);
            return [
                'id'                  => $ex->id,
                'question_text'       => $ex->question_text,
                'points'              => $ex->points,
                'has_answered'        => (bool) $ans,
                'earned_points'       => $ans?->earned_points ?? 0,
                'selected_option_id'  => $ans?->selected_option_id,
                'options'             => $ex->options->map(fn($o) => [
                    'id'          => $o->id,
                    'option_text' => $o->option_text,
                    // نكشف الإجابة الصحيحة فقط بعد الحل
                    'is_correct'  => $ans ? (bool) $o->is_correct : false,
                ])->values(),
            ];
        })->values();

        // حفظ آخر درس مشاهد في session
        session(["last_lesson_{$course->id}" => $lesson->id]);

        return response()->json([
            'lesson_id'         => $lesson->id,
            'title'             => $lesson->title,
            'description'       => $lesson->description ?? '',
            'duration'          => $lesson->duration,
            'video_url'         => $lesson->video_path ? asset('storage/' . $lesson->video_path) : null,
            'folder_title'      => $lesson->folder->title ?? '',
            'prev_lesson_id'    => $prevLesson?->id,
            'prev_lesson_title' => $prevLesson?->title,
            'next_lesson_id'    => $nextLesson?->id,
            'next_lesson_title' => $nextLesson?->title,
            'exercises'         => $exercises,
            'exercises_count'   => $exercises->count(),
            'solved_count'      => $studentAnswers->count(),
        ]);
    }

    /* =====================================================
     | صفحة محتوى الكورس  /course/{course}/content
     ===================================================== */
    public function courseContent(Course $course)
    {
        abort_if(!$this->checkEnrollment($course), 403, 'يجب الاشتراك في الكورس أولاً.');

        $course->load([
            'currentVersion.folders.lessons.exercises',
            'instructor',
        ]);

        abort_if(!$course->currentVersion, 404);

        $folders = $course->currentVersion->folders;

        $totalLessons  = $folders->sum(fn($f) => $f->lessons->count());
        $exercisesColl = collect();
        foreach ($folders as $f) {
            foreach ($f->lessons as $l) {
                $exercisesColl = $exercisesColl->merge($l->exercises->where('is_active', true));
            }
        }
        $totalExercises = $exercisesColl->count();

        $studentAnswers = Answer::where('student_id', auth()->id())
            ->whereIn('exercise_id', $exercisesColl->pluck('id'))
            ->get()
            ->keyBy('exercise_id');

        return view('platform.student.learning.course-content', compact(
            'course',
            'folders',
            'totalLessons',
            'totalExercises',
            'studentAnswers'
        ));
    }

    /* =====================================================
     | صفحة مشاهدة الدرس  /lesson/{lesson}
     ===================================================== */
    public function watchLesson(Lesson $lesson)
    {
        $lesson->load(['folder.version.course', 'exercises']);
        $course = $lesson->folder?->version?->course;

        abort_if(!$course, 404);
        abort_if(!$this->checkEnrollment($course), 403, 'يجب الاشتراك في الكورس أولاً.');

        $course->load(['currentVersion.folders.lessons.exercises', 'instructor']);
        $folders = $course->currentVersion->folders;

        $allLessons   = $folders->flatMap(fn($f) => $f->lessons)->values();
        $currentIndex = $allLessons->search(fn($l) => $l->id === $lesson->id);
        $prevLesson   = $currentIndex > 0 ? $allLessons[$currentIndex - 1] : null;
        $nextLesson   = $currentIndex < $allLessons->count() - 1 ? $allLessons[$currentIndex + 1] : null;

        $exercisesColl = collect();
        foreach ($folders as $f) {
            foreach ($f->lessons as $l) {
                $exercisesColl = $exercisesColl->merge($l->exercises->where('is_active', true));
            }
        }
        $studentAnswers = Answer::where('student_id', auth()->id())
            ->whereIn('exercise_id', $exercisesColl->pluck('id'))
            ->get()
            ->keyBy('exercise_id');

        return view('platform.student.learning.watch-lesson', compact(
            'lesson',
            'course',
            'folders',
            'prevLesson',
            'nextLesson',
            'studentAnswers'
        ));
    }

    /* =====================================================
     | صفحة التمارين  /lesson/{lesson}/exercises
     ===================================================== */
    public function exercises(Lesson $lesson)
    {
        $lesson->load(['folder.version.course', 'exercises.options']);
        $course = $lesson->folder?->version?->course;

        abort_if(!$course, 404);
        abort_if(!$this->checkEnrollment($course), 403, 'يجب الاشتراك في الكورس أولاً.');
        abort_if($lesson->exercises->isEmpty(), 404, 'لا توجد تمارين في هذا الدرس.');

        $exercises = $lesson->exercises->where('is_active', true)->values();

        $studentAnswers = Answer::where('student_id', auth()->id())
            ->whereIn('exercise_id', $exercises->pluck('id'))
            ->get()
            ->keyBy('exercise_id');

        return view('platform.student.learning.exercises', compact(
            'lesson',
            'course',
            'exercises',
            'studentAnswers'
        ));
    }

    /* =====================================================
     | API: تصحيح التمرين (AJAX)  POST /exercise/{exercise}/check
     ===================================================== */
    public function checkAnswer(Request $request, Exercise $exercise)
    {
        $request->validate([
            'option_id'   => 'required|integer',
            'is_training' => 'boolean',
        ]);

        $studentId  = auth()->id();
        $isTraining = $request->boolean('is_training', false);

        $existingAnswer = Answer::where('exercise_id', $exercise->id)
            ->where('student_id', $studentId)
            ->first();

        $exercise->load('options');
        $selectedOption = $exercise->options->firstWhere('id', $request->option_id);
        abort_if(!$selectedOption, 422, 'الخيار غير موجود.');

        $isCorrect     = (bool) $selectedOption->is_correct;
        $correctOption = $exercise->options->firstWhere('is_correct', true);
        $points        = $isCorrect ? $exercise->points : 0;

        if (!$isTraining && !$existingAnswer) {
            $existingAnswer = Answer::create([
                'exercise_id'        => $exercise->id,
                'student_id'         => $studentId,
                'selected_option_id' => $selectedOption->id,
                'earned_points'      => $points,
                'answer_time'        => rand(5, 60),
            ]);
        }

        return response()->json([
            'correct'        => $isCorrect,
            'points'         => $points,
            'correct_option' => $correctOption?->id,
            'is_saved'       => !$isTraining && $existingAnswer,
            'explanation'    => $isCorrect
                ? 'أحسنت! إجابة صحيحة ✅'
                : 'للأسف، الإجابة خاطئة ❌',
        ]);
    }
}
