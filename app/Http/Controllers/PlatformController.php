<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\CourseVersion;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;

class PlatformController extends Controller
{
    /* =====================================================
     | الصفحة الرئيسية
     ===================================================== */
    public function home()
    {
        // إحصائيات حقيقية من DB
        $stats = [
            'courses'     => Course::where('is_published', true)->where('is_active', true)->count(),
            'instructors' => User::where('role', 'instructor')->count(),
            'lessons'     => \App\Models\Lesson::count(),
            'students'    => User::where('role', 'student')->count(),
        ];

        // الكورسات المميزة (أحدث 6 كورسات منشورة)
        $featuredCourses = Course::with([
                'currentVersion.sections.lessons',
                'instructor',
                'category',
            ])
            ->where('is_published', true)
            ->where('is_active', true)
            ->whereHas('currentVersion', fn($q) => $q->where('status', CourseVersion::STATUS_APPROVED))
            ->latest()
            ->take(6)
            ->get();

        // الكورسات الأكثر طلباً (يُرتب بعدد الإصدارات / أقدم كورس)
        $popularCourses = Course::with([
                'currentVersion.sections.lessons',
                'instructor',
                'category',
            ])
            ->where('is_published', true)
            ->where('is_active', true)
            ->whereHas('currentVersion', fn($q) => $q->where('status', CourseVersion::STATUS_APPROVED))
            ->oldest()
            ->take(6)
            ->get();

        // التصنيفات مع عدد الكورسات
        $categories = Category::withCount([
                'courses' => fn($q) => $q->where('is_published', true)->where('is_active', true),
            ])
            ->having('courses_count', '>', 0)
            ->orderByDesc('courses_count')
            ->take(8)
            ->get();

        // أفضل المدربين (المدربون الذين لديهم كورسات منشورة)
        $instructors = User::where('role', 'instructor')
            ->withCount([
                'courses' => fn($q) => $q->where('is_published', true)->where('is_active', true),
            ])
            ->having('courses_count', '>', 0)
            ->orderByDesc('courses_count')
            ->take(6)
            ->get();

        // خريطة معاملات الطالب - آخر معاملة (تجاهل pending_payment)
        $studentTransactions = [];
        if (auth()->check() && auth()->user()->role === 'student') {
            $userId = auth()->id();
            $studentTransactions = Transaction::where('student_id', $userId)
                ->whereIn('status', ['approved', 'pending_review', 'rejected'])
                ->whereIn('id', function ($sub) use ($userId) {
                    $sub->selectRaw('MAX(id)')
                        ->from('transactions')
                        ->where('student_id', $userId)
                        ->whereIn('status', ['approved', 'pending_review', 'rejected'])
                        ->groupBy('course_id');
                })
                ->pluck('status', 'course_id')
                ->toArray();
        }

        return view('platform.home', compact(
            'stats',
            'featuredCourses',
            'popularCourses',
            'categories',
            'instructors',
            'studentTransactions'
        ));
    }

    /* =====================================================
     | صفحة التصنيفات
     ===================================================== */
    public function categories(Request $request)
    {
        $query = Category::withCount([
            'courses' => fn($q) => $q->published(),
            'enrollments'
        ]);

        // بحث بالاسم
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        // الفلترة
        $filter = $request->input('filter', 'all');
        match ($filter) {
            'most_courses'  => $query->orderByDesc('courses_count'),
            'most_popular'  => $query->orderByDesc('enrollments_count'),
            'newest'        => $query->latest(),
            default         => $query->orderByDesc('courses_count'),
        };

        $categories = $query->paginate(12)->withQueryString();

        if ($request->ajax()) {
            $html = view('platform.partials._categories_grid', compact('categories'))->render();
            return response()->json(['html' => $html]);
        }

        return view('platform.categories', compact('categories'));
    }

    /* =====================================================
     | صفحة الكورسات (مع بحث وفلترة)
     ===================================================== */
    public function courses(Request $request)
    {
        $query = Course::with([
                'currentVersion.sections.lessons',
                'instructor',
                'category',
            ])
            ->withCount(['reviews', 'students', 'lessons'])
            ->where('is_published', true)
            ->where('is_active', true)
            ->whereHas('currentVersion', fn($q) => $q->where('status', CourseVersion::STATUS_APPROVED));

        // فلترة حسب التصنيف
        if ($request->filled('category')) {
            $query->whereHas('category', fn($q) => $q->where('id', $request->category));
        }


        // فلترة حسب الترتيب
        if ($request->filled('sort')) {
            match ($request->sort) {
                'newest' => $query->latest(),
                'oldest' => $query->oldest(),
                'price_asc'  => $query->join('course_versions as cv_sort', 'courses.current_version_id', '=', 'cv_sort.id')
                                      ->orderBy('cv_sort.price')
                                      ->select('courses.*'),
                'price_desc' => $query->join('course_versions as cv_sort', 'courses.current_version_id', '=', 'cv_sort.id')
                                      ->orderByDesc('cv_sort.price')
                                      ->select('courses.*'),
                default => $query->latest(),
            };
        } else {
            $query->latest();
        }

        // بحث بالعنوان
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('currentVersion', fn($q) => $q->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%"));
        }

        $courses    = $query->paginate(12)->withQueryString();
        $categories = Category::orderBy('name')->get();

        // خريطة معاملات الطالب (course_id => status) - آخر معاملة لكل كورس
        $studentTransactions = [];
        if (auth()->check() && auth()->user()->role === 'student') {
            $userId = auth()->id();
            $studentTransactions = Transaction::where('student_id', $userId)
                ->whereIn('id', function ($sub) use ($userId) {
                    $sub->selectRaw('MAX(id)')
                        ->from('transactions')
                        ->where('student_id', $userId)
                        ->groupBy('course_id');
                })
                ->pluck('status', 'course_id')
                ->toArray();
        }

        if ($request->ajax()) {
            $html = view('platform.partials._courses_grid', compact('courses', 'studentTransactions'))->render();
            return response()->json(['html' => $html]);
        }

        return view('platform.courses', compact('courses', 'categories', 'studentTransactions'));
    }

    /* =====================================================
     | عرض تفاصيل الكورس
     ===================================================== */
    public function showCourse(Course $course)
    {
        abort_if(!$course->is_published || !$course->is_active, 404);

        $course->load([
            'currentVersion.sections.lessons',
            'instructor',
            'category'
        ]);

        abort_if(!$course->currentVersion || $course->currentVersion->status !== CourseVersion::STATUS_APPROVED, 404);

        // حالة معاملة الطالب - تجاهل pending_payment
        $studentTransaction = null;
        if (auth()->check() && auth()->user()->role === 'student') {
            $studentTransaction = Transaction::where('student_id', auth()->id())
                ->where('course_id', $course->id)
                ->whereIn('status', ['approved', 'pending_review', 'rejected'])
                ->latest()
                ->first();
        }

        return view('platform.courses.show', compact('course', 'studentTransaction'));
    }

    /* =====================================================
     | صفحة المدربين
     ===================================================== */
    public function instructors(Request $request)
    {
        // 1. جلب التصنيفات للفلترة
        $categories = \App\Models\Category::all();

        $query = User::where('role', 'instructor')
            ->whereHas('courses', fn($q) => $q->published()) // نعرض فقط المدربين اللي عندهم كورسات منشورة
            ->withCount([
                'courses' => fn($q) => $q->published(),
                'enrollments',
                'reviews'
            ])
            ->withAvg('reviews', 'rating')
            ->with('instructor'); 

        // 2. بحث بالاسم
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('full_name', 'like', "%{$search}%");
        }

        // 3. فلترة بالتصنيف
        if ($request->filled('category_id') && $request->category_id !== 'all') {
            $query->whereHas('courses', function($q) use ($request) {
                $q->where('category_id', $request->category_id)->published();
            });
        }

        // 4. الترتيب
        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'highest_rated' => $query->orderByDesc('reviews_avg_rating')->orderByDesc('id'),
            'most_students' => $query->orderByDesc('enrollments_count')->orderByDesc('id'),
            default         => $query->latest(),
        };

        $instructors = $query->paginate(12)->withQueryString();

        // Check if AJAX request for dynamic filtering
        if ($request->ajax()) {
            $html = view('platform.instructors._grid', compact('instructors'))->render();
            return response()->json(['html' => $html]);
        }

        // 5. المدربون المميزون (أعلى تقييم وأكثر طلاب)
        $featuredInstructors = User::where('role', 'instructor')
            ->whereHas('courses', fn($q) => $q->published())
            ->withCount([
                'courses' => fn($q) => $q->published(),
                'enrollments',
                'reviews'
            ])
            ->withAvg('reviews', 'rating')
            ->with('instructor')
            ->orderByRaw('(IFNULL(reviews_avg_rating, 0) * 10) + (enrollments_count * 0.5) + (courses_count * 2) DESC')
            ->take(4)
            ->get();

        return view('platform.instructors.index', compact('instructors', 'categories', 'featuredInstructors'));
    }

    /* =====================================================
     | تفاصيل المدرب
     ===================================================== */
    public function showInstructor(User $instructor)
    {
        abort_if($instructor->role !== 'instructor', 404);

        $instructor->loadCount([
            'courses' => fn($q) => $q->published(),
            'reviews' => fn($q) => $q->where('is_hidden', false)
        ])->load('instructor');

        // 1. حساب إجمالي الطلاب الحقيقي (إجمالي المسجلين في كل كورساته)
        $totalStudents = \App\Models\Enrollment::whereIn('course_id', function($q) use ($instructor) {
            $q->select('id')->from('courses')->where('instructor_id', $instructor->id);
        })->count();

        // 2. حساب متوسط التقييم وتوزيع النجوم باستخدام العلاقة الجديدة
        $allInstructorReviews = $instructor->reviews()
            ->where('is_hidden', false)
            ->get();

        $averageRating = $allInstructorReviews->avg('rating') ?: 0;
        $totalReviewsCount = $instructor->reviews_count;

        $ratingDistribution = [
            5 => ['count' => 0, 'percentage' => 0],
            4 => ['count' => 0, 'percentage' => 0],
            3 => ['count' => 0, 'percentage' => 0],
            2 => ['count' => 0, 'percentage' => 0],
            1 => ['count' => 0, 'percentage' => 0],
        ];
        
        if ($totalReviewsCount > 0) {
            foreach ($allInstructorReviews as $rev) {
                $rating = (int) $rev->rating;
                if (isset($ratingDistribution[$rating])) {
                    $ratingDistribution[$rating]['count']++;
                }
            }
            // تحويل للأرقام المئوية
            foreach ($ratingDistribution as $star => $data) {
                $ratingDistribution[$star]['percentage'] = round(($data['count'] / $totalReviewsCount) * 100);
            }
        }

        // 3. جلب التقييمات للتبويب الخاص بها
        $reviews = \App\Models\Review::with(['student', 'course.currentVersion'])
            ->whereIn('course_id', function($q) use ($instructor) {
                $q->select('id')->from('courses')->where('instructor_id', $instructor->id);
            })
            ->where('is_hidden', false)
            ->latest()
            ->paginate(5, ['*'], 'reviews_page');

        // 4. جلب كورسات المدرب المنشورة
        $courses = Course::with([
                'currentVersion.sections.lessons',
                'category',
                'instructor'
            ])
            ->where('instructor_id', $instructor->id)
            ->published()
            ->whereHas('currentVersion', fn($q) => $q->where('status', CourseVersion::STATUS_APPROVED))
            ->withCount(['reviews', 'students', 'lessons'])
            ->latest()
            ->paginate(6, ['*'], 'courses_page');

        // 5. خريطة معاملات الطالب (لمعرفة حالة الشراء لكل كارد كورس)
        // تعديل: إخفاء المعاملات المرفوضة (rejected) لتبدو وكأنها لم تحدث
        $studentTransactions = [];
        if (auth()->check() && auth()->user()->role === 'student') {
            $userId = auth()->id();
            $instructorCourseIds = Course::where('instructor_id', $instructor->id)->pluck('id');
            
            $studentTransactions = Transaction::where('student_id', $userId)
                ->whereIn('course_id', $instructorCourseIds)
                ->where('status', '!=', 'rejected') // إخفاء المرفوضة
                ->whereIn('id', function ($sub) use ($userId, $instructorCourseIds) {
                    $sub->selectRaw('MAX(id)')
                        ->from('transactions')
                        ->where('student_id', $userId)
                        ->whereIn('course_id', $instructorCourseIds)
                        ->where('status', '!=', 'rejected')
                        ->groupBy('course_id');
                })
                ->pluck('status', 'course_id')
                ->toArray();
        }

        // 6. مدربون آخرون (للقسم المضاف في الأسفل)
        $otherInstructors = User::where('role', 'instructor')
            ->where('id', '!=', $instructor->id)
            ->withCount(['courses' => fn($q) => $q->published()])
            ->with('instructor')
            ->having('courses_count', '>', 0)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('platform.instructors.show', compact(
            'instructor', 
            'courses', 
            'totalStudents', 
            'averageRating', 
            'reviews',
            'studentTransactions',
            'otherInstructors',
            'ratingDistribution'
        ));
    }

    /* =====================================================
     | محرر الأكواد
     ===================================================== */
    public function editor()
    {
        return view('platform.editor.index');
    }
}
