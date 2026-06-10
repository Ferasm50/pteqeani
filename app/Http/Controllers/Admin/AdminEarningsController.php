<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseSale;
use App\Models\Instructor;
use App\Models\InstructorBalance;
use Illuminate\Http\Request;

class AdminEarningsController extends Controller
{
    /**
     * أرباح المنصة
     */
    public function platform()
    {
        $totalPlatformEarnings = CourseSale::sum('platform_share');
        $totalSales            = CourseSale::count();
        $totalRevenue          = CourseSale::sum('amount');

        // أرباح شهرية (آخر 12 شهر)
        $monthlyEarnings = CourseSale::selectRaw("
                DATE_FORMAT(sale_date, '%Y-%m') as month,
                SUM(platform_share) as platform_total,
                SUM(instructor_share) as instructor_total,
                SUM(amount) as revenue_total,
                COUNT(*) as sales_count
            ")
            ->where('sale_date', '>=', now()->subMonths(12))
            ->groupByRaw("DATE_FORMAT(sale_date, '%Y-%m')")
            ->orderBy('month', 'desc')
            ->get();

        // سجل كل مبيعات الكورسات مع الفلترة
        $salesQuery = CourseSale::with(['course.currentVersion', 'course.category', 'instructor', 'student'])
            ->latest('sale_date');

        if (request()->filled('search')) {
            $search = request('search');
            $salesQuery->where(function ($q) use ($search) {
                // البحث في اسم الكورس
                $q->whereHas('course.currentVersion', function ($q2) use ($search) {
                    $q2->where('title', 'like', "%{$search}%");
                })
                // أو اسم المدرب
                ->orWhereHas('instructor', function ($q2) use ($search) {
                    $q2->where('first_name', 'like', "%{$search}%")
                       ->orWhere('last_name', 'like', "%{$search}%");
                })
                // أو اسم الطالب
                ->orWhereHas('student', function ($q2) use ($search) {
                    $q2->where('first_name', 'like', "%{$search}%")
                       ->orWhere('last_name', 'like', "%{$search}%");
                });
            });
        }

        if (request()->filled('category_id')) {
            $salesQuery->whereHas('course', function ($q) {
                $q->where('category_id', request('category_id'));
            });
        }

        $allSales = $salesQuery->paginate(20)->withQueryString();
        $categories = \App\Models\Category::all();

        return view('admin.earnings.platform', compact(
            'totalPlatformEarnings',
            'totalSales',
            'totalRevenue',
            'monthlyEarnings',
            'allSales',
            'categories'
        ));
    }

    /**
     * أرباح المدربين
     */
    public function instructors()
    {
        $instructors = Instructor::with(['user', 'balance'])
            ->whereHas('user')
            ->get()
            ->map(function ($instructor) {
                $balance = $instructor->balance;
                $salesCount = CourseSale::where('instructor_id', $instructor->user_id)->count();

                return (object) [
                    'id'                => $instructor->id,
                    'name'              => $instructor->user->full_name,
                    'profile_picture'   => $instructor->user->profile_picture,
                    'total_earnings'    => $balance->total_earnings ?? 0,
                    'available_balance' => $balance->available_balance ?? 0,
                    'withdrawn_amount'  => $balance->withdrawn_amount ?? 0,
                    'sales_count'       => $salesCount,
                ];
            });

        return view('admin.earnings.instructors', compact('instructors'));
    }
}
