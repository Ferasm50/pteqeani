<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseSale;
use App\Models\Enrollment;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminTransactionController extends Controller
{
    /**
     * عرض جميع المعاملات المالية
     */
    public function index(Request $request)
    {
        $query = Transaction::with(['student', 'course.currentVersion'])
            ->whereIn('status', [
                Transaction::STATUS_PENDING_REVIEW,
                Transaction::STATUS_APPROVED,
                Transaction::STATUS_REJECTED,
            ]);

        // فلترة حسب الحالة
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $transactions = $query->latest()->paginate(15);

        $stats = [
            'pending'  => Transaction::where('status', Transaction::STATUS_PENDING_REVIEW)->count(),
            'approved' => Transaction::where('status', Transaction::STATUS_APPROVED)->count(),
            'rejected' => Transaction::where('status', Transaction::STATUS_REJECTED)->count(),
        ];

        return view('admin.transactions.index', compact('transactions', 'stats'));
    }

    /**
     * قبول المعاملة وإنشاء course_sale + enrollment + تحديث المحفظة
     */
    public function approve(Transaction $transaction)
    {
        if ($transaction->status !== Transaction::STATUS_PENDING_REVIEW) {
            return back()->with('error', 'لا يمكن قبول هذه المعاملة في حالتها الحالية.');
        }

        try {
            DB::transaction(function () use ($transaction) {
                // قفل المعاملة لمنع الضغط المزدوج
                $transaction = Transaction::where('id', $transaction->id)
                    ->lockForUpdate()
                    ->first();

                // تحقق مزدوج بعد القفل
                if ($transaction->status !== Transaction::STATUS_PENDING_REVIEW) {
                    throw new \RuntimeException('المعاملة تم معالجتها بالفعل.');
                }

                // تحديث حالة المعاملة
                $transaction->update(['status' => Transaction::STATUS_APPROVED]);

                // حساب الأرباح
                $instructorShare = round($transaction->amount * 0.70, 2);
                $platformShare   = round($transaction->amount * 0.30, 2);

                // إنشاء سجل course_sale
                $sale = CourseSale::firstOrCreate(
                    ['transaction_id' => $transaction->id],
                    [
                        'course_id'        => $transaction->course_id,
                        'student_id'       => $transaction->student_id,
                        'instructor_id'    => $transaction->course->instructor_id,
                        'sale_date'        => Carbon::now(),
                        'amount'           => $transaction->amount,
                        'instructor_share' => $instructorShare,
                        'platform_share'   => $platformShare,
                    ]
                );

                // إنشاء سجل enrollment (إتاحة الكورس للطالب)
                Enrollment::firstOrCreate(
                    [
                        'course_id'  => $transaction->course_id,
                        'student_id' => $transaction->student_id,
                    ],
                    [
                        'enroll_date' => Carbon::now(),
                    ]
                );

                // تسجيل العملية في محفظة المدرب
                app(\App\Services\WalletService::class)->recordSale($sale);
            });

            return back()->with('success', 'تم قبول المعاملة وتفعيل الكورس للطالب بنجاح.');
        } catch (\RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * رفض المعاملة
     */
    public function reject(Transaction $transaction)
    {
        if ($transaction->status !== Transaction::STATUS_PENDING_REVIEW) {
            return back()->with('error', 'لا يمكن رفض هذه المعاملة في حالتها الحالية.');
        }

        $transaction->update(['status' => Transaction::STATUS_REJECTED]);

        return back()->with('success', 'تم رفض المعاملة.');
    }
}
