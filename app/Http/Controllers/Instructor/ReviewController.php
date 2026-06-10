<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    /**
     * عرض تقييمات الكورسات التابعة للمدرب الحالي
     */
    public function index(Request $request)
    {
        $instructorId = auth()->id();

        // Query builder للتقييمات التابعة للمدرب فقط
        $query = Review::with(['course.currentVersion', 'student:id,full_name,profile_picture'])
            ->whereHas('course', function ($q) use ($instructorId) {
                $q->where('instructor_id', $instructorId);
            });

        // 1. حساب الإحصائيات (بدون فلاتر المستخدم)
        $statsQuery = clone $query;
        $totalReviews = $statsQuery->count();
        $avgRating = $totalReviews > 0 ? round($statsQuery->avg('rating'), 1) : 0;
        
        $starDistribution = [];
        if ($totalReviews > 0) {
            for ($i = 5; $i >= 1; $i--) {
                $count = (clone $statsQuery)->where('rating', $i)->count();
                $starDistribution[$i] = [
                    'count' => $count,
                    'percent' => round(($count / $totalReviews) * 100)
                ];
            }
        }

        // 2. الفلترة حسب النجوم
        if ($request->filled('rating') && in_array($request->rating, ['1', '2', '3', '4', '5'])) {
            $query->where('rating', $request->rating);
        }

        // 3. الترتيب
        $sort = $request->input('sort', 'latest');
        match ($sort) {
            'highest' => $query->orderByDesc('rating')->orderByDesc('created_at'),
            'lowest'  => $query->orderBy('rating')->orderByDesc('created_at'),
            default   => $query->orderByDesc('created_at'), // latest
        };

        // 4. جلب البيانات مع الترقيم
        $reviews = $query->paginate(12)->withQueryString();

        return view('instructor.reviews.index', compact(
            'reviews',
            'totalReviews',
            'avgRating',
            'starDistribution'
        ));
    }
}
