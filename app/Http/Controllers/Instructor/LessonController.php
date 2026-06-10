<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseFolder;
use App\Models\CourseVersion;
use App\Models\Lesson;
use App\Services\CourseVersionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
    protected CourseVersionService $versionService;

    public function __construct(CourseVersionService $versionService)
    {
        $this->versionService = $versionService;
    }

    /* 
     | PAGE: إدارة محتوى الكورسات
      */

    public function manage()
    {
        $courses = Course::with([
                'currentVersion', // النسخة المعتمدة
            ])
            ->where('instructor_id', auth()->id())
            ->get();

        // جلب نسخة العمل لكل كورس (draft / rejected / approved)
        $courses->each(function ($course) {
            $working = $course->getWorkingVersion();
            if ($working) {
                $working->load([
                    'sections' => fn ($q) => $q->orderBy('folder_order'),
                    'sections.lessons' => fn ($q) => $q->orderBy('lesson_order'),
                ]);
            }
            $course->setRelation('workingVersion', $working);
        });

        return view('instructor.lessons.manage', compact('courses'));
    }

    public function byCourse(Course $course)
    {
        abort_if($course->instructor_id !== auth()->id(), 403);

        // نجلب نسخة العمل (draft/rejected إن وجدت وإلا approved)
        $working = $course->getWorkingVersion();

        if ($working) {
            $working->load([
                'sections' => fn ($q) => $q->orderBy('folder_order'),
                'sections.lessons' => fn ($q) => $q->withCount('exercises')->orderBy('lesson_order'),
            ]);
            // نضع النسخة كعلاقة لجلبها في JSON
            $course->setRelation('activeVersion', $working);
        }

        return response()->json($course);
    }

    /* =
     | FOLDERS
      */

    public function storeFolder(Request $request)
    {
        $data = $request->validate([
            'course_version_id' => 'required|exists:course_versions,id',
            'title'             => 'required|string|max:255',
            'description'       => 'nullable|string',
            'folder_order'      => 'required|integer|min:1',
        ]);

        $version = CourseVersion::with('course')->findOrFail($data['course_version_id']);
        $course  = $version->course;

        $this->authorize('manageContent', $course);

        // إذا النسخة approved → أنشئ نسخة جديدة أولاً
        if ($version->status === CourseVersion::STATUS_APPROVED) {
            $newVersion = $this->versionService->cloneFromCurrent($course);
            $data['course_version_id'] = $newVersion->id;
        }

        CourseFolder::create($data);

        return response()->json([
            'success' => true,
            'message' => 'تم إنشاء المجلد بنجاح',
        ]);
    }

    public function updateFolder(Request $request, CourseFolder $folder)
    {
        $folder->load('version.course');
        $course  = $folder->version->course;
        $version = $folder->version;

        $this->authorize('manageContent', $course);

        // إذا النسخة approved → ممنوع التعديل المباشر
        if ($version->status === CourseVersion::STATUS_APPROVED) {
            $newVersion = $this->versionService->cloneFromCurrent($course);
            // البحث عن المجلد المقابل في النسخة الجديدة (بنفس folder_order)
            $newFolder = CourseFolder::where('course_version_id', $newVersion->id)
                ->where('folder_order', $folder->folder_order)
                ->first();

            if ($newFolder) {
                $folder = $newFolder;
            }
        }

        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'folder_order' => 'required|integer|min:1',
        ]);

        $folder->update($data);

        return response()->json([
            'success' => true,
            'message' => 'تم تحديث المجلد بنجاح',
        ]);
    }

    public function destroyFolder(CourseFolder $folder)
    {
        $folder->load('version.course');
        $course  = $folder->version->course;
        $version = $folder->version;

        $this->authorize('manageContent', $course);

        // إذا approved → ممنوع الحذف المباشر
        if ($version->status === CourseVersion::STATUS_APPROVED) {
            $newVersion = $this->versionService->cloneFromCurrent($course);
            $newFolder = CourseFolder::where('course_version_id', $newVersion->id)
                ->where('folder_order', $folder->folder_order)
                ->first();

            if ($newFolder) {
                $folder = $newFolder;
            }
        }

        foreach ($folder->lessons as $lesson) {
            if ($lesson->video_path) {
                Storage::disk('public')->delete($lesson->video_path);
            }
        }

        $folder->delete();

        return response()->json([
            'success' => true,
            'message' => 'تم حذف المجلد بنجاح',
        ]);
    }

    /* =====================================================
     | LESSONS
     ===================================================== */

    public function store(Request $request)
    {
        $data = $request->validate([
            'folder_id'    => 'required|exists:course_folders,id',
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'duration'     => 'required|integer|min:1',
            'lesson_order' => 'required|integer|min:1',
            'is_free'      => 'boolean',
            'video'        => 'required|file|mimes:mp4,mov,avi,webm|max:10240',
        ]);

        $folder = CourseFolder::with('version.course')->findOrFail($data['folder_id']);
        $course  = $folder->version->course;
        $version = $folder->version;

        $this->authorize('manageContent', $course);

        // إذا approved → أنشئ نسخة جديدة
        if ($version->status === CourseVersion::STATUS_APPROVED) {
            $newVersion = $this->versionService->cloneFromCurrent($course);
            $newFolder = CourseFolder::where('course_version_id', $newVersion->id)
                ->where('folder_order', $folder->folder_order)
                ->first();

            if ($newFolder) {
                $data['folder_id'] = $newFolder->id;
            }
        }

        if (!$request->hasFile('video')) {
            return response()->json([
                'success' => false,
                'message' => 'لم يتم استلام ملف الفيديو',
            ], 422);
        }

        Storage::disk('public')->makeDirectory('lessons/videos');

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
            'folder_id'    => $data['folder_id'],
            'title'        => $data['title'],
            'description'  => $data['description'] ?? null,
            'video_path'   => $videoPath,
            'duration'     => $data['duration'],
            'lesson_order' => $data['lesson_order'],
            'is_free'      => $request->boolean('is_free'),
            'status'       => 'draft',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'تم إضافة الدرس بنجاح',
        ]);
    }

    public function update(Request $request, Lesson $lesson)
    {
        $lesson->load('folder.version.course');
        $course  = $lesson->folder->version->course;
        $version = $lesson->folder->version;

        $this->authorize('manageContent', $course);

        // إذا approved → أنشئ نسخة جديدة
        if ($version->status === CourseVersion::STATUS_APPROVED) {
            $newVersion = $this->versionService->cloneFromCurrent($course);
            // البحث عن الدرس المقابل
            $newLesson = Lesson::whereHas('folder', function ($q) use ($newVersion) {
                    $q->where('course_version_id', $newVersion->id);
                })
                ->where('lesson_order', $lesson->lesson_order)
                ->whereHas('folder', function ($q) use ($lesson) {
                    $q->where('folder_order', $lesson->folder->folder_order);
                })
                ->first();

            if ($newLesson) {
                $lesson = $newLesson;
            }
        }

        $data = $request->validate([
            'title'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'duration'     => 'required|integer|min:1',
            'lesson_order' => 'required|integer|min:1',
            'is_free'      => 'boolean',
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
        $lesson->load('folder.version.course');
        $course  = $lesson->folder->version->course;
        $version = $lesson->folder->version;

        $this->authorize('manageContent', $course);

        // إذا approved → أنشئ نسخة جديدة
        if ($version->status === CourseVersion::STATUS_APPROVED) {
            $newVersion = $this->versionService->cloneFromCurrent($course);
            $newLesson = Lesson::whereHas('folder', function ($q) use ($newVersion) {
                    $q->where('course_version_id', $newVersion->id);
                })
                ->where('lesson_order', $lesson->lesson_order)
                ->whereHas('folder', function ($q) use ($lesson) {
                    $q->where('folder_order', $lesson->folder->folder_order);
                })
                ->first();

            if ($newLesson) {
                $lesson = $newLesson;
            }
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
