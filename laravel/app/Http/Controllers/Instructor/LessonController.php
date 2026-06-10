<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseFolder;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
    /* =====================================================
     | PAGE: إدارة محتوى الكورسات
     ===================================================== */

    public function manage()
    {
        $courses = Course::with([
                'folders' => fn ($q) => $q->orderBy('folder_order'),
                'folders.lessons' => fn ($q) => $q->orderBy('lesson_order'),
            ])
            ->where('instructor_id', auth()->id())
            ->get();

        return view('instructor.lessons.manage', compact('courses'));
    }

    public function byCourse(Course $course)
    {
        abort_if($course->instructor_id !== auth()->id(), 403);

        $course->load([
            'folders' => fn ($q) => $q->orderBy('folder_order'),
            'folders.lessons' => fn ($q) => $q->orderBy('lesson_order'),
        ]);

        return response()->json($course);
    }

    /* =====================================================
     | FOLDERS
     ===================================================== */

    public function storeFolder(Request $request)
    {
        $data = $request->validate([
            'course_id'    => 'required|exists:courses,id',
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'folder_order' => 'required|integer|min:1',
        ]);

        $course = Course::findOrFail($data['course_id']);
        abort_if($course->instructor_id !== auth()->id(), 403);

        CourseFolder::create($data);

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء المجلد بنجاح',
        ]);
    }

    /* =====================================================
     | LESSONS
     ===================================================== */

    public function store(Request $request)
    {
        // ✅ ملاحظة مهمة: 10240 = 10MB
        $data = $request->validate([
            'folder_id'    => 'required|exists:course_folders,id',
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'duration'     => 'required|integer|min:1',
            'lesson_order' => 'required|integer|min:1',
            'video'        => 'required|file|mimes:mp4,mov,avi,webm|max:10240',
        ]);

        $folder = CourseFolder::with('course')->findOrFail($data['folder_id']);
        abort_if($folder->course->instructor_id !== auth()->id(), 403);

        // ❗ تأكد أن الفيديو وصل
        if (!$request->hasFile('video')) {
            return response()->json([
                'success' => false,
                'message' => 'لم يتم استلام ملف الفيديو',
            ], 422);
        }

        // ✅ إنشاء المجلد تلقائيًا لو غير موجود
        Storage::disk('public')->makeDirectory('lessons/videos');

        // ✅ رفع الفيديو
        try {
            $videoPath = $request->file('video')
                ->store('lessons/videos', 'public');
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'فشل رفع الفيديو',
                'error'   => $e->getMessage(),
            ], 500);
        }

        Lesson::create([
            'folder_id'    => $folder->id,
            'title'        => $data['title'],
            'description'  => $data['description'] ?? null,
            'video_path'   => $videoPath,
            'duration'     => $data['duration'],
            'lesson_order' => $data['lesson_order'],
            'status'       => 'draft',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة الدرس بنجاح',
        ]);
    }

    public function update(Request $request, Lesson $lesson)
    {
        $lesson->load('folder.course');
        abort_if($lesson->folder->course->instructor_id !== auth()->id(), 403);

        if ($lesson->status === 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن تعديل درس قيد المراجعة',
            ], 403);
        }

        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'duration'     => 'required|integer|min:1',
            'lesson_order' => 'required|integer|min:1',
            'video'        => 'nullable|file|mimes:mp4,mov,avi,webm|max:10240',
        ]);

        if ($request->hasFile('video')) {
            if ($lesson->video_path) {
                Storage::disk('public')->delete($lesson->video_path);
            }

            $data['video_path'] = $request->file('video')
                ->store('lessons/videos', 'public');
        }

        $lesson->update($data);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث الدرس',
        ]);
    }

    public function destroy(Lesson $lesson)
    {
        $lesson->load('folder.course');
        abort_if($lesson->folder->course->instructor_id !== auth()->id(), 403);

        if (in_array($lesson->status, ['pending', 'published'])) {
            return response()->json([
                'success' => false,
                'message' => 'لا يمكن حذف درس منشور أو قيد المراجعة',
            ], 403);
        }

        if ($lesson->video_path) {
            Storage::disk('public')->delete($lesson->video_path);
        }

        $lesson->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف الدرس',
        ]);
    }
}
