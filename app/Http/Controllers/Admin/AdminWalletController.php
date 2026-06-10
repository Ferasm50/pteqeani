<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CourseSale;
use App\Models\Instructor;
use App\Models\WalletTransaction;
use App\Services\WalletService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminWalletController extends Controller
{
    protected WalletService $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    /**
     * عرض محفظة المدرب (Admin View)
     */
    public function show(Instructor $instructor)
    {
        $instructor->load(['user', 'balance']);
        $balance = $this->walletService->getOrCreateBalance($instructor);

        $salesCount = CourseSale::where('instructor_id', $instructor->user_id)->count();

        // سجل العمليات
        $transactions = WalletTransaction::where('instructor_id', $instructor->id)
            ->latest()
            ->paginate(15, ['*'], 'transactions_page');

        // المبيعات
        $sales = CourseSale::where('instructor_id', $instructor->user_id)
            ->with(['course.currentVersion'])
            ->latest('sale_date')
            ->paginate(15, ['*'], 'sales_page');

        // التحويلات
        $payouts = $instructor->payoutRecords()
            ->with('admin')
            ->latest()
            ->paginate(15, ['*'], 'payouts_page');

        return view('admin.wallet.show', compact(
            'instructor',
            'balance',
            'salesCount',
            'transactions',
            'sales',
            'payouts'
        ));
    }

    /**
     * فورم تحويل الأرباح
     */
    public function payoutForm(Instructor $instructor)
    {
        $instructor->load(['user', 'balance']);
        $balance = $this->walletService->getOrCreateBalance($instructor);

        return view('admin.wallet.payout', compact('instructor', 'balance'));
    }

    /**
     * تنفيذ التحويل
     */
    public function storePayout(Request $request, Instructor $instructor)
    {
        $request->validate([
            'amount'          => 'required|numeric|min:0.01',
            'transfer_number' => 'required|string|max:255',
            'transfer_image'  => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:5120',
            'notes'           => 'nullable|string|max:1000',
        ]);

        $balance = $this->walletService->getOrCreateBalance($instructor);

        if ($request->amount > $balance->available_balance) {
            return back()->withErrors(['amount' => 'المبلغ المطلوب أكبر من الرصيد المتاح.'])->withInput();
        }

        $data = [
            'transfer_number' => $request->transfer_number,
            'notes'           => $request->notes,
        ];

        if ($request->hasFile('transfer_image')) {
            $data['transfer_image'] = $request->file('transfer_image')->store('payouts', 'public');
        }

        try {
            $this->walletService->processPayout(
                $instructor,
                $request->amount,
                $data,
                auth()->id()
            );

            return redirect()
                ->route('admin.wallet.show', $instructor->id)
                ->with('success', 'تم تحويل الأرباح بنجاح.');
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['amount' => $e->getMessage()])->withInput();
        }
    }

    /**
     * سجل العمليات الشامل (كل المدربين)
     */
    public function transactions(Request $request)
    {
        $query = WalletTransaction::with(['instructor.user'])
            ->latest();

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('instructor_id')) {
            $query->where('instructor_id', $request->instructor_id);
        }

        $walletTransactions = $query->paginate(20);

        $stats = [
            'total_sales'     => WalletTransaction::where('type', 'sale')->sum('amount'),
            'total_withdraws' => WalletTransaction::where('type', 'withdraw')->sum('amount'),
            'total_count'     => WalletTransaction::count(),
        ];

        return view('admin.wallet.transactions', compact('walletTransactions', 'stats'));
    }
}
