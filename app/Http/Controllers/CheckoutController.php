<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseVersion;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class CheckoutController extends Controller
{
    /**
     * عرض صفحة ما قبل الطلب (Checkout)
     */
    public function checkout(Course $course)
    {
        // التحقق أن الكورس منشور
        abort_if(!$course->is_published || !$course->is_active, 404);

        // التحقق من أن الكورس يملك نسخة معتمدة
        $course->load(['currentVersion', 'instructor', 'category']);
        abort_if(!$course->currentVersion || $course->currentVersion->status !== CourseVersion::STATUS_APPROVED, 404);

        // منع شراء الكورس مرتين
        $existingTransaction = Transaction::where('student_id', auth()->id())
            ->where('course_id', $course->id)
            ->whereIn('status', [
                Transaction::STATUS_PENDING_REVIEW,
                Transaction::STATUS_APPROVED,
            ])
            ->first();

        if ($existingTransaction) {
            return redirect()->route('courses.show', $course->id)
                ->with('error', 'لقد قمت بشراء هذا الكورس بالفعل أو الطلب قيد المراجعة.');
        }

        return view('platform.checkout.index', compact('course'));
    }

    /**
     * إنشاء الطلب (المعاملة) والتحويل لصفحة الدفع
     */
    public function storeTransaction(Request $request, Course $course)
    {
        $request->validate([
            'payment_method' => 'required|string|in:bank_transfer,wallet',
        ]);

        // التحقق من عدم وجود معاملة سابقة (pending_review أو approved)
        $existingTransaction = Transaction::where('student_id', auth()->id())
            ->where('course_id', $course->id)
            ->whereIn('status', [
                Transaction::STATUS_PENDING_REVIEW,
                Transaction::STATUS_APPROVED,
            ])
            ->first();

        if ($existingTransaction) {
            return redirect()->route('courses.show', $course->id)
                ->with('error', 'لقد قمت بشراء هذا الكورس بالفعل أو الطلب قيد المراجعة.');
        }

        $version = $course->currentVersion;
        abort_if(!$version || $version->status !== CourseVersion::STATUS_APPROVED, 404);

        $transaction = Transaction::create([
            'student_id'      => auth()->id(),
            'course_id'       => $course->id,
            'transfer_number' => '',
            'payment_method'  => $request->payment_method,
            'amount'          => $version->price,
            'status'          => Transaction::STATUS_PENDING_PAYMENT,
            'payment_date'    => Carbon::now(),
        ]);

        return redirect()->route('checkout.payment', $transaction->id);
    }

    /**
     * عرض صفحة رفع وصل الدفع
     */
    public function payment(Transaction $transaction)
    {
        // حماية: المعاملة يجب أن تكون للمستخدم الحالي، وبحالة مناسبة
        abort_if(
            $transaction->student_id !== auth()->id() ||
            !in_array($transaction->status, [
                Transaction::STATUS_PENDING_PAYMENT,
                Transaction::STATUS_PENDING_REVIEW,
            ]),
            403
        );

        $transaction->load(['course.currentVersion', 'course.instructor']);

        return view('platform.checkout.payment', compact('transaction'));
    }

    /**
     * حفظ وصل الدفع وتحويل الحالة لمرحلة المراجعة
     */
    public function submitPayment(Request $request, Transaction $transaction)
    {
        abort_if(
            $transaction->student_id !== auth()->id() ||
            !in_array($transaction->status, [
                Transaction::STATUS_PENDING_PAYMENT,
                Transaction::STATUS_PENDING_REVIEW,
            ]),
            403
        );

        $request->validate([
            'transfer_number' => 'required|string|max:255',
            'payment_method'  => 'required|string|in:bank_transfer,wallet',
            'amount'          => 'required|numeric|min:0',
            'payment_date'    => 'required|date',
            'transfer_image'  => 'required|file|mimes:jpeg,png,jpg,pdf|max:5120',
            'notes'           => 'nullable|string|max:1000',
        ]);

        // حذف الصورة القديمة إن وُجدت
        if ($transaction->transfer_image && Storage::disk('public')->exists($transaction->transfer_image)) {
            Storage::disk('public')->delete($transaction->transfer_image);
        }

        $path = $request->file('transfer_image')->store('payments', 'public');

        $transaction->update([
            'transfer_number' => $request->transfer_number,
            'payment_method'  => $request->payment_method,
            'amount'          => $request->amount,
            'payment_date'    => $request->payment_date,
            'transfer_image'  => $path,
            'notes'           => $request->notes,
            'status'          => Transaction::STATUS_PENDING_REVIEW,
        ]);

        return redirect()->route('checkout.confirmation', $transaction->id);
    }

    /**
     * عرض صفحة التأكيد النهائية
     */
    public function confirmation(Transaction $transaction)
    {
        abort_if($transaction->student_id !== auth()->id(), 403);

        $transaction->load(['course.currentVersion', 'course.instructor']);

        return view('platform.checkout.confirmation', compact('transaction'));
    }
}
