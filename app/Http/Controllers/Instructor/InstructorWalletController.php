<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\CourseSale;
use App\Models\WalletTransaction;
use App\Services\WalletService;

class InstructorWalletController extends Controller
{
    protected WalletService $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    /**
     * صفحة محفظة المدرب
     */
    public function index()
    {
        $user = auth()->user();
        $instructor = $user->instructor;

        if (!$instructor) {
            abort(404);
        }

        $balance = $this->walletService->getOrCreateBalance($instructor);

        // إحصائيات
        $salesCount = CourseSale::where('instructor_id', $user->id)->count();

        // المبيعات
        $sales = CourseSale::where('instructor_id', $user->id)
            ->with(['course.currentVersion', 'student'])
            ->latest('sale_date')
            ->paginate(15, ['*'], 'sales_page');

        // سجل العمليات
        $transactions = WalletTransaction::where('instructor_id', $instructor->id)
            ->latest()
            ->paginate(15, ['*'], 'transactions_page');

        // التحويلات
        $payouts = $instructor->payoutRecords()
            ->with('admin')
            ->latest()
            ->paginate(15, ['*'], 'payouts_page');

        return view('instructor.wallet.index', compact(
            'balance',
            'salesCount',
            'sales',
            'transactions',
            'payouts'
        ));
    }
}
