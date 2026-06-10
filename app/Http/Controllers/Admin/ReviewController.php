<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;

class ReviewController extends Controller
{
    /**
     * عرض كل التقييمات في المنصة للأدمن
     */
    public function index(Request $request)
    {
        $query = Review::with(['course.currentVersion', 'course.instructor:id,full_name', 'student:id,full_name,profile_picture']);

        // 1. الإحصائيات (بدون فلاتر)
        $totalReviews = Review::count();
        $avgPlatformRating = $totalReviews > 0 ? round(Review::avg('rating'), 1) : 0;
        $reviewsThisMonth = Review::whereMonth('created_at', now()->month)
                                  ->whereYear('created_at', now()->year)
                                  ->count();

        // 2. البحث (اسم الكورس أو اسم الطالب)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('course.currentVersion', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            })->orWhereHas('student', function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%");
            });
        }

        // 3. الفلترة
        $filter = $request->input('filter', 'all');
        match ($filter) {
            'low'  => $query->whereIn('rating', [1, 2]), // تقييمات منخفضة
            'high' => $query->whereIn('rating', [4, 5]), // تقييمات عالية
            default => null, // all (لا تفعل شيء)
        };

        // الترتيب الافتراضي (الأحدث)
        $query->orderByDesc('created_at');

        // جلب البيانات بالترقيم
        $reviews = $query->paginate(15)->withQueryString();

        return view('admin.reviews.index', compact(
            'reviews',
            'totalReviews',
            'avgPlatformRating',
            'reviewsThisMonth'
        ));
    }

    /**
     * حذف التقييم نهائياً (للأدمن)
     */
    public function destroy(Review $review)
    {
        $review->delete();

        return redirect()->back()->with('success', 'تم حذف التقييم بنجاح.');
    }

    /**
     * إخفاء / إظهار التعليق فقط (للأدمن)
     */
    public function toggleVisibility(Review $review)
    {
        $review->update([
            'is_hidden' => !$review->is_hidden
        ]);

        $status = $review->is_hidden ? 'إخفائه' : 'إظهاره';

        return redirect()->back()->with('success', "تم {$status} بنجاح.");
    }
}
