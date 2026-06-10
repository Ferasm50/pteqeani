<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\PublishCourseRequest;
use App\Models\Course;
use App\Models\CourseVersion;
use App\Models\Category;
use App\Services\CourseVersionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    protected CourseVersionService $versionService;

    public function __construct(CourseVersionService $versionService)
    {
        $this->versionService = $versionService;
    }

    /**
     * عرض كورسات المدرب
     */
    public function index()
    {
        $courses = Course::with([
                'currentVersion',
                'activeVersion',
            ])
            ->where('instructor_id', auth()->id())
            ->latest()
            ->get();

        return view('instructor.courses.index', compact('courses'));
    }

    /**
     * صفحة إنشاء كورس
     */
    public function create()
    {
        $categories = Category::all();
        return view('instructor.courses.create', compact('categories'));
    }

    /**
     * حفظ كورس جديد (هوية + نسخة أولى كمسودة)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $thumbnailPath = null;
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')
                ->store('courses', 'public');
        }

        DB::transaction(function () use ($validated, $thumbnailPath) {
            $course = Course::create([
                'instructor_id' => auth()->id(),
                'category_id'   => $validated['category_id'],
                'publish_date'  => null,
                'is_published'  => false,
                'is_active'     => true,
            ]);

            $version = CourseVersion::create([
                'course_id'      => $course->id,
                'version_number' => 1,
                'status'         => CourseVersion::STATUS_DRAFT,
                'title'          => $validated['title'],
                'description'    => $validated['description'],
                'price'          => $validated['price'],
                'thumbnail'      => $thumbnailPath,
            ]);

            $course->update(['current_version_id' => $version->id]);
        });

        return redirect()
            ->route('instructor.courses.index')
            ->with('success', 'تم إنشاء الكورس كمسودة، يمكنك الآن إضافة الدروس.');
    }

    /**
     * صفحة تعديل كورس
     *
     * لا تنشئ نسخة جديدة هنا — فقط اعرض بيانات النسخة الحالية
     */
    public function edit(Course $course)
    {
        $this->authorize('update', $course);

        $version    = $course->getWorkingVersion();
        $categories = Category::all();

        return view('instructor.courses.edit', compact('course', 'version', 'categories'));
    }

    /**
     * تحديث الكورس (منطق Version System الذكي)
     *
     * - draft / rejected → تحديث مباشر
     * - approved → إنشاء نسخة جديدة عبر Service ثم تحديثها
     * - pending_review → ممنوع (يرفض من Policy)
     */
    public function update(Request $request, Course $course)
    {
        $this->authorize('update', $course);

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $version = $course->activeVersion;

        DB::transaction(function () use ($request, $validated, $course, &$version) {

            // إذا النسخة approved → إنشاء نسخة جديدة
            if ($version->status === CourseVersion::STATUS_APPROVED) {
                $version = $this->versionService->cloneFromCurrent($course);
            }

            // رفع صورة جديدة إن وجدت
            if ($request->hasFile('thumbnail')) {
                // لا نحذف الصورة القديمة من approved (قد تكون مستخدمة)
                $validated['thumbnail'] = $request->file('thumbnail')
                    ->store('courses', 'public');
            }

            // تحديث التصنيف
            $course->update(['category_id' => $validated['category_id']]);

            // تحديث المحتوى على النسخة (draft الجديدة أو الحالية)
            $version->update([
                'title'       => $validated['title'],
                'description' => $validated['description'],
                'price'       => $validated['price'],
                'thumbnail'   => $validated['thumbnail'] ?? $version->thumbnail,
            ]);
        });

        return redirect()
            ->route('instructor.courses.index')
            ->with('success', 'تم تحديث الكورس بنجاح.');
    }

    /**
     * حذف كورس
     */
    public function destroy(Course $course)
    {
        $this->authorize('delete', $course);

        foreach ($course->versions as $version) {
            if ($version->thumbnail) {
                Storage::disk('public')->delete($version->thumbnail);
            }
        }

        $course->delete();

        return back()->with('success', 'تم حذف الكورس.');
    }

    /* =====================================================
     | طلب نشر الكورس
     ===================================================== */

    /**
     * عرض صفحة مراجعة الكورس قبل إرساله للمراجعة
     */
    public function showPublishReview(Course $course)
    {
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        // نجلب النسخة القابلة للنشر (draft أو rejected فقط)
        $version = $course->getWorkingVersion();

        // منع الوصول إذا لم تكن النسخة draft أو rejected
        if (! $version || ! in_array($version->status, [
            CourseVersion::STATUS_DRAFT,
            CourseVersion::STATUS_REJECTED,
        ])) {
            return redirect()
                ->route('instructor.lessons.manage')
                ->with('info', 'لا يمكن إرسال طلب نشر لهذا الكورس لأن حالته: ' . ($version?->statusLabel() ?? 'غير معروفة'));
        }

        $version->load([
            'sections' => fn ($q) => $q->orderBy('folder_order'),
            'sections.lessons' => fn ($q) => $q->orderBy('lesson_order'),
        ]);

        $totalFolders  = $version->sections->count();
        $totalLessons  = $version->sections->sum(fn ($f) => $f->lessons->count());
        $totalDuration = $version->sections->sum(
            fn ($f) => $f->lessons->sum('duration')
        );

        return view('instructor.courses.publish-review', compact(
            'course',
            'version',
            'totalFolders',
            'totalLessons',
            'totalDuration'
        ));
    }

    /**
     * استقبال طلب النشر
     *
     * - draft أو rejected → تغيير الحالة إلى pending_review
     * - مسح rejection_reason
     * - منع وجود أكثر من pending لنفس الكورس
     */
    public function requestPublish(PublishCourseRequest $request, Course $course)
    {
        $this->authorize('requestPublish', $course);

        DB::transaction(function () use ($request, $course) {
            // الحصول على النسخة القابلة للنشر (draft أو rejected)
            $version = CourseVersion::where('course_id', $course->id)
                ->whereIn('status', [
                    CourseVersion::STATUS_DRAFT,
                    CourseVersion::STATUS_REJECTED,
                ])
                ->latest('version_number')
                ->lockForUpdate()
                ->first();

            if (! $version) {
                abort(409, 'لا يمكن تنفيذ الطلب: لا توجد نسخة قابلة للإرسال.');
            }

            // منع وجود أكثر من pending لنفس الكورس
            $existingPending = CourseVersion::where('course_id', $course->id)
                ->where('id', '!=', $version->id)
                ->where('status', CourseVersion::STATUS_PENDING)
                ->exists();

            if ($existingPending) {
                abort(409, 'يوجد بالفعل نسخة قيد المراجعة لهذا الكورس.');
            }

            $data = $request->validated();

            if ($request->hasFile('thumbnail')) {
                if ($version->thumbnail) {
                    Storage::disk('public')->delete($version->thumbnail);
                }
                $data['thumbnail'] = $request->file('thumbnail')
                    ->store('courses', 'public');
            } else {
                unset($data['thumbnail']);
            }

            $data['status']           = CourseVersion::STATUS_PENDING;
            $data['rejection_reason'] = null;

            $version->update($data);
        });

        return redirect()
            ->route('instructor.courses.index')
            ->with('success', 'تم إرسال الكورس للمراجعة بنجاح! سيتم مراجعته قريباً.');
    }

    /* =====================================================
     | إصدارات الكورس
     ===================================================== */

    /**
     * عرض جميع إصدارات الكورس
     */
    public function versions(Course $course)
    {
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $versions = $course->versions()
            ->orderByDesc('version_number')
            ->get();

        $course->load('currentVersion');

        // هل يمكن إنشاء إصدار جديد؟ (لا يوجد draft أو pending)
        $canCreateNewVersion = ! $course->hasDraftVersion() && ! $course->hasPendingVersion();

        return view('instructor.courses.versions', compact('course', 'versions', 'canCreateNewVersion'));
    }
}
