<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentTransactionController extends Controller
{
    /**
     * عرض جميع معاملات الطالب
     */
    public function index()
    {
        $transactions = Transaction::where('student_id', auth()->id())
            ->whereIn('status', ['approved', 'pending_review', 'rejected'])
            ->with(['course.currentVersion'])
            ->latest()
            ->paginate(10);

        return view('platform.student.transactions.index', compact('transactions'));
    }

    /**
     * عرض تفاصيل معاملة محددة
     */
    public function show(Transaction $transaction)
    {
        abort_if($transaction->student_id !== auth()->id(), 403);
        $transaction->load(['course.currentVersion', 'course.instructor']);

        return view('platform.student.transactions.show', compact('transaction'));
    }

    /**
     * نموذج تعديل معاملة (pending_review فقط)
     */
    public function edit(Transaction $transaction)
    {
        abort_if($transaction->student_id !== auth()->id(), 403);
        abort_if($transaction->status !== Transaction::STATUS_PENDING_REVIEW, 403);
        $transaction->load(['course.currentVersion']);

        return view('platform.student.transactions.edit', compact('transaction'));
    }

    /**
     * حفظ تعديلات المعاملة
     */
    public function update(Request $request, Transaction $transaction)
    {
        abort_if($transaction->student_id !== auth()->id(), 403);
        abort_if($transaction->status !== Transaction::STATUS_PENDING_REVIEW, 403);

        $request->validate([
            'transfer_number' => 'required|string|max:255',
            'payment_method'  => 'required|string|in:bank_transfer,wallet',
            'payment_date'    => 'required|date',
            'transfer_image'  => 'nullable|file|mimes:jpeg,png,jpg,pdf|max:5120',
            'notes'           => 'nullable|string|max:1000',
        ]);

        $data = [
            'transfer_number' => $request->transfer_number,
            'payment_method'  => $request->payment_method,
            'payment_date'    => $request->payment_date,
            'notes'           => $request->notes,
            'status'          => Transaction::STATUS_PENDING_REVIEW,
        ];

        if ($request->hasFile('transfer_image')) {
            // حذف الصورة القديمة
            if ($transaction->transfer_image && Storage::disk('public')->exists($transaction->transfer_image)) {
                Storage::disk('public')->delete($transaction->transfer_image);
            }
            $data['transfer_image'] = $request->file('transfer_image')->store('payments', 'public');
        }

        $transaction->update($data);

        return redirect()->route('student.transactions.index')
            ->with('success', 'تم تحديث المعاملة بنجاح وهي قيد المراجعة.');
    }

    /**
     * حذف معاملة (pending_review فقط)
     */
    public function destroy(Transaction $transaction)
    {
        abort_if($transaction->student_id !== auth()->id(), 403);
        abort_if($transaction->status !== Transaction::STATUS_PENDING_REVIEW, 403);

        // حذف الصورة المرفقة
        if ($transaction->transfer_image && Storage::disk('public')->exists($transaction->transfer_image)) {
            Storage::disk('public')->delete($transaction->transfer_image);
        }

        $transaction->delete();

        return redirect()->route('student.transactions.index')
            ->with('success', 'تم حذف المعاملة بنجاح.');
    }
}
