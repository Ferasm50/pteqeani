<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CourseController extends Controller
{
    /**
     * عرض كورسات المدرب
     */
    public function index()
    {
        $courses = Course::where('instructor_id', auth()->id())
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
     * حفظ كورس جديد (مسودة)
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

        // رفع صورة الكورس
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('courses', 'public');
        }

        // قيم تُضبط من السيرفر فقط
        $validated['instructor_id'] = auth()->id();
        $validated['status']        = 'draft'; // مسودة
        $validated['publish_date']  = null;

        Course::create($validated);

        return redirect()
            ->route('instructor.courses.index')
            ->with('success', 'تم إنشاء الكورس كمسودة، يمكنك الآن إضافة الدروس.');
    }

    /**
     * صفحة تعديل كورس
     */
    public function edit(Course $course)
    {
        // تحقق يدوي (بدون Policy)
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $categories = Category::all();
        return view('instructor.courses.edit', compact('course', 'categories'));
    }

    /**
     * تحديث الكورس
     */
    public function update(Request $request, Course $course)
    {
        // تحقق يدوي
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        // منع التعديل إذا بانتظار المراجعة
        if ($course->status === 'pending') {
            return back()->withErrors('لا يمكن تعديل الكورس أثناء المراجعة.');
        }

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
            'thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('thumbnail')) {
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }

            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('courses', 'public');
        }

        // لا نسمح بتغيير الحالة أو تاريخ النشر
        $course->update($validated);

        return redirect()
            ->route('instructor.courses.index')
            ->with('success', 'تم تحديث الكورس بنجاح.');
    }

    /**
     * حذف كورس
     */
    public function destroy(Course $course)
    {
        // تحقق يدوي
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        // (جاهز لاحقًا) منع الحذف إذا كان منشور
        if (in_array($course->status, ['pending', 'approved'])) {
            return back()->withErrors('لا يمكن حذف كورس قيد المراجعة أو منشور.');
        }

        if ($course->thumbnail) {
            Storage::disk('public')->delete($course->thumbnail);
        }

        $course->delete();

        return back()->with('success', 'تم حذف الكورس.');
    }
}
