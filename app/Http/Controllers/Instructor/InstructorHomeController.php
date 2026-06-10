<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\CourseSale;
use App\Models\CourseVersion;
use App\Models\Enrollment;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class InstructorHomeController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $instructor = $user->instructor;
        $instructorId = $instructor->id;
        $now = Carbon::now();

        // ─── 1. KPI Stats ───
        $coursesQuery = $instructor->courses();
        $totalCourses = $coursesQuery->count();
        $publishedCourses = $coursesQuery->clone()->where('is_published', true)->where('is_active', true)->count();
        $pendingCourses = $instructor->courses()->whereHas('versions', fn($q) => $q->where('status', CourseVersion::STATUS_PENDING))->count();

        $courseIds = $instructor->courses()->pluck('courses.id');

        $totalStudents = Enrollment::whereIn('course_id', $courseIds)->distinct('student_id')->count('student_id');

        $totalLessons = DB::table('lessons')
            ->join('course_folders', 'lessons.folder_id', '=', 'course_folders.id')
            ->join('course_versions', 'course_folders.course_version_id', '=', 'course_versions.id')
            ->whereIn('course_versions.course_id', $courseIds)
            ->count();

        $totalEarnings = CourseSale::where('instructor_id', $instructorId)->sum('instructor_share') ?? 0;
        $monthlyEarnings = CourseSale::where('instructor_id', $instructorId)
            ->whereMonth('sale_date', $now->month)
            ->whereYear('sale_date', $now->year)
            ->sum('instructor_share') ?? 0;

        $totalSalesCount = CourseSale::where('instructor_id', $instructorId)->count();

        // Balance info
        $balance = $instructor->balance;
        $availableBalance = $balance?->available_balance ?? 0;

        // Average rating
        $avgRating = Review::whereIn('course_id', $courseIds)->avg('rating') ?? 0;
        $totalReviews = Review::whereIn('course_id', $courseIds)->count();

        $stats = [
            'total_courses'    => $totalCourses,
            'published_courses'=> $publishedCourses,
            'pending_courses'  => $pendingCourses,
            'total_lessons'    => $totalLessons,
            'total_students'   => $totalStudents,
            'total_earnings'   => $totalEarnings,
            'monthly_earnings' => $monthlyEarnings,
            'total_sales'      => $totalSalesCount,
            'available_balance'=> $availableBalance,
            'avg_rating'       => round($avgRating, 1),
            'total_reviews'    => $totalReviews,
        ];

        // ─── 2. Charts (Last 30 Days) ───
        $last30Days = collect();
        for ($i = 29; $i >= 0; $i--) {
            $last30Days->push(Carbon::today()->subDays($i)->format('Y-m-d'));
        }

        $dailySales = CourseSale::where('instructor_id', $instructorId)
            ->where('sale_date', '>=', Carbon::today()->subDays(30))
            ->select(DB::raw('DATE(sale_date) as date'), DB::raw('count(*) as count'), DB::raw('sum(instructor_share) as earnings'))
            ->groupBy('date')
            ->get()
            ->keyBy('date');

        $chartLabels = $last30Days->map(fn($date) => Carbon::parse($date)->format('M d'))->toArray();
        $chartEarningsData = $last30Days->map(fn($date) => $dailySales->has($date) ? (float) $dailySales[$date]->earnings : 0)->toArray();
        $chartSalesData = $last30Days->map(fn($date) => $dailySales->has($date) ? (int) $dailySales[$date]->count : 0)->toArray();

        // ─── 3. Top Courses ───
        $topCourses = CourseSale::where('instructor_id', $instructorId)
            ->select('course_id', DB::raw('count(*) as sales_count'), DB::raw('sum(instructor_share) as earnings'))
            ->groupBy('course_id')
            ->orderBy('sales_count', 'desc')
            ->take(5)
            ->with(['course.currentVersion'])
            ->get();

        // ─── 4. Latest Sales ───
        $latestSales = CourseSale::where('instructor_id', $instructorId)
            ->with(['student', 'course.currentVersion'])
            ->orderBy('sale_date', 'desc')
            ->take(5)
            ->get();

        // ─── 5. Latest Reviews ───
        $latestReviews = Review::whereIn('course_id', $courseIds)
            ->with(['course.currentVersion', 'student'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('instructor.home.home', compact(
            'stats',
            'chartLabels',
            'chartEarningsData',
            'chartSalesData',
            'topCourses',
            'latestSales',
            'latestReviews',
            'user'
        ));
    }
}
