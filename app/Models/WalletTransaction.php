<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WalletTransaction extends Model
{
    use HasFactory;

    const TYPE_SALE       = 'sale';
    const TYPE_WITHDRAW   = 'withdraw';
    const TYPE_ADJUSTMENT = 'adjustment';

    protected $fillable = [
        'instructor_id',
        'type',
        'amount',
        'balance_before',
        'balance_after',
        'reference_id',
        'reference_type',
        'description',
    ];

    protected $casts = [
        'amount'         => 'decimal:2',
        'balance_before' => 'decimal:2',
        'balance_after'  => 'decimal:2',
    ];

    /* =======================
     | العلاقات
     ======================= */

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }

    /**
     * المرجع (CourseSale أو PayoutRecord) — Polymorphic
     */
    public function reference()
    {
        return $this->morphTo();
    }

    /* =======================
     | Helpers
     ======================= */

    public function typeLabel(): string
    {
        return match ($this->type) {
            self::TYPE_SALE       => 'بيع',
            self::TYPE_WITHDRAW   => 'سحب',
            self::TYPE_ADJUSTMENT => 'تعديل',
            default               => $this->type,
        };
    }

    public function typeBadgeClass(): string
    {
        return match ($this->type) {
            self::TYPE_SALE       => 'bg-success',
            self::TYPE_WITHDRAW   => 'bg-danger',
            self::TYPE_ADJUSTMENT => 'bg-info',
            default               => 'bg-secondary',
        };
    }
}
