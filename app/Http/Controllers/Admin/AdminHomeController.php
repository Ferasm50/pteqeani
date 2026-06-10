<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Course;
use App\Models\CourseVersion;
use App\Models\CourseSale;
use App\Models\Transaction;
use App\Models\InstructorBalance;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminHomeController extends Controller
{
    public function index()
    {
        $now = Carbon::now();

      
        $stats = [
            'users'              => User::count(),
            'students'           => User::where('role', 'student')->count(),
            'instructors'        => User::where('role', 'instructor')->count(),
            'courses'            => Course::where('is_published', true)->where('is_active', true)->count(),
            'total_earnings'     => CourseSale::sum('platform_share') ?? 0,
            'monthly_earnings'   => CourseSale::whereMonth('sale_date', $now->month)
                                              ->whereYear('sale_date', $now->year)
                                              ->sum('platform_share') ?? 0,
            'total_sales'        => CourseSale::count(),
            'pending_tx'         => Transaction::where('status', Transaction::STATUS_PENDING_REVIEW)->count(),
        ];

        
        $pendingActions = [
            'transactions' => $stats['pending_tx'],
            'instructors'  => User::where('role', 'instructor')->where('status', 'pending')->count(),
            'courses'      => Course::whereHas('versions', function ($q) {
                                  $q->where('status', CourseVersion::STATUS_PENDING);
                              })->count(),
        ];

       
        $systemStatus = [
            'new_users_today' => User::whereDate('created_at', Carbon::today())->count(),
            'active_courses'  => $stats['courses'],
            'sales_today'     => CourseSale::whereDate('sale_date', Carbon::today())->count(),
        ];

        // 4. Charts Data (Last 30 Days)
        $last30Days = collect();
        for ($i = 29; $i >= 0; $i--) {
            $last30Days->push(Carbon::today()->subDays($i)->format('Y-m-d'));
        }

        // Sales and Earnings grouped by date
        $dailySales = CourseSale::where('sale_date', '>=', Carbon::today()->subDays(30))
            ->select(DB::raw('DATE(sale_date) as date'), DB::raw('count(*) as count'), DB::raw('sum(platform_share) as earnings'))
            ->groupBy('date')
            ->get()
            ->keyBy('date');

        $chartLabels = $last30Days->map(fn($date) => Carbon::parse($date)->format('M d'))->toArray();
        $chartEarningsData = $last30Days->map(fn($date) => $dailySales->has($date) ? (float) $dailySales[$date]->earnings : 0)->toArray();
        $chartSalesData = $last30Days->map(fn($date) => $dailySales->has($date) ? (int) $dailySales[$date]->count : 0)->toArray();

        // 5. Top Courses
        $topCourses = CourseSale::select('course_id', DB::raw('count(*) as sales_count'), DB::raw('sum(platform_share) as earnings'))
            ->groupBy('course_id')
            ->orderBy('sales_count', 'desc')
            ->take(5)
            ->with(['course.currentVersion'])
            ->get();

        // 6. Top Instructors
        $topInstructors = InstructorBalance::orderBy('available_balance', 'desc')
            ->take(5)
            ->with(['instructor.user' => function($q) {
                $q->select('id', 'full_name');
            }])
            ->get();

        // 7. Latest Activities
        $latestSales = CourseSale::with(['student', 'course.currentVersion'])
            ->orderBy('sale_date', 'desc')
            ->take(6)
            ->get();

        return view('admin.home.home', compact(
            'stats', 
            'pendingActions', 
            'systemStatus', 
            'chartLabels', 
            'chartEarningsData', 
            'chartSalesData',
            'topCourses',
            'topInstructors',
            'latestSales'
        ));
    }
}
