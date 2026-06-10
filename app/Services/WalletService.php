<?php

namespace App\Services;

use App\Models\CourseSale;
use App\Models\Instructor;
use App\Models\InstructorBalance;
use App\Models\PayoutRecord;
use App\Models\WalletTransaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class WalletService
{
    /**
     * تسجيل عملية بيع في محفظة المدرب
     * يُستدعى عند قبول معاملة (approve)
     *
     * حماية Idempotency: لن يتم تسجيل عملية مكررة لنفس CourseSale
     */
    public function recordSale(CourseSale $sale): void
    {
        DB::transaction(function () use ($sale) {
            // حماية من التكرار — لا تسجل عملية بيع مرتين لنفس الـ CourseSale
            $exists = WalletTransaction::where('reference_type', CourseSale::class)
                ->where('reference_id', $sale->id)
                ->exists();

            if ($exists) {
                return;
            }

            $instructor = Instructor::where('user_id', $sale->instructor_id)->firstOrFail();
            $balance = $this->getOrCreateBalance($instructor);

            // قفل السطر لمنع race conditions
            $balance = InstructorBalance::where('id', $balance->id)->lockForUpdate()->first();

            $balanceBefore = $balance->available_balance;
            $amount = $sale->instructor_share;

            // تحديث الرصيد
            $balance->update([
                'total_earnings'    => $balance->total_earnings + $amount,
                'available_balance' => $balance->available_balance + $amount,
                'last_updated'      => Carbon::now(),
            ]);

            // تسجيل العملية في سجل المحفظة
            WalletTransaction::create([
                'instructor_id'  => $instructor->id,
                'type'           => WalletTransaction::TYPE_SALE,
                'amount'         => $amount,
                'balance_before' => $balanceBefore,
                'balance_after'  => $balanceBefore + $amount,
                'reference_type' => CourseSale::class,
                'reference_id'   => $sale->id,
                'description'    => 'أرباح بيع كورس: ' . ($sale->course->currentVersion->title ?? 'كورس #' . $sale->course_id),
            ]);
        });
    }

    /**
     * تنفيذ عملية تحويل أرباح من الأدمن للمدرب
     *
     * يستخدم lockForUpdate لمنع race conditions
     * يتحقق من كفاية الرصيد
     */
    public function processPayout(Instructor $instructor, float $amount, array $data, int $adminId): PayoutRecord
    {
        return DB::transaction(function () use ($instructor, $amount, $data, $adminId) {
            $balance = $this->getOrCreateBalance($instructor);

            // قفل السطر لمنع race conditions
            $balance = InstructorBalance::where('id', $balance->id)->lockForUpdate()->first();

            // التأكد من كفاية الرصيد
            if ($amount > $balance->available_balance) {
                throw new \InvalidArgumentException('المبلغ المطلوب أكبر من الرصيد المتاح.');
            }

            $balanceBefore = $balance->available_balance;

            // خصم من الرصيد المتاح وإضافة للمسحوبات
            $balance->update([
                'available_balance' => $balance->available_balance - $amount,
                'withdrawn_amount'  => $balance->withdrawn_amount + $amount,
                'last_updated'      => Carbon::now(),
            ]);

            // إنشاء سجل التحويل
            $payout = PayoutRecord::create([
                'instructor_id'   => $instructor->id,
                'amount'          => $amount,
                'transfer_number' => $data['transfer_number'],
                'transfer_image'  => $data['transfer_image'] ?? null,
                'notes'           => $data['notes'] ?? null,
                'created_by'      => $adminId,
            ]);

            // تسجيل العملية في سجل المحفظة
            WalletTransaction::create([
                'instructor_id'  => $instructor->id,
                'type'           => WalletTransaction::TYPE_WITHDRAW,
                'amount'         => $amount,
                'balance_before' => $balanceBefore,
                'balance_after'  => $balanceBefore - $amount,
                'reference_type' => PayoutRecord::class,
                'reference_id'   => $payout->id,
                'description'    => 'تحويل أرباح — رقم التحويل: ' . $data['transfer_number'],
            ]);

            return $payout;
        });
    }

    /**
     * جلب أو إنشاء رصيد المدرب
     */
    public function getOrCreateBalance(Instructor $instructor): InstructorBalance
    {
        return InstructorBalance::firstOrCreate(
            ['instructor_id' => $instructor->id],
            [
                'total_earnings'    => 0,
                'pending_amount'    => 0,
                'available_balance' => 0,
                'withdrawn_amount'  => 0,
                'last_updated'      => Carbon::now(),
            ]
        );
    }
}
