<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // حالات الدفع (الطلب)
    public const STATUS_PENDING_PAYMENT = 'pending_payment';
    public const STATUS_PENDING_REVIEW  = 'pending_review';
    public const STATUS_APPROVED        = 'approved';
    public const STATUS_REJECTED        = 'rejected';

    protected $fillable = [
        'student_id',
        'course_id',
        'transfer_number',
        'transfer_image',
        'payment_method',
        'amount',
        'status',
        'payment_date',
        'notes',
    ];

    protected $casts = [
        'payment_date' => 'datetime',
        'amount'       => 'decimal:2',
    ];

    /* =======================
     | العلاقات
     ======================= */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function courseSale()
    {
        return $this->hasOne(CourseSale::class);
    }

    /* =======================
     | Helpers
     ======================= */

    public function canEdit(): bool
    {
        return $this->status === self::STATUS_PENDING_REVIEW;
    }

    public function statusLabel(): string
    {
        return match($this->status) {
            self::STATUS_PENDING_PAYMENT => 'في انتظار الدفع',
            self::STATUS_PENDING_REVIEW  => 'قيد المراجعة',
            self::STATUS_APPROVED        => 'مقبول',
            self::STATUS_REJECTED        => 'مرفوض',
            default                      => $this->status,
        };
    }

    public function statusBadgeClass(): string
    {
        return match($this->status) {
            self::STATUS_PENDING_PAYMENT => 'bg-secondary',
            self::STATUS_PENDING_REVIEW  => 'bg-warning text-dark',
            self::STATUS_APPROVED        => 'bg-success',
            self::STATUS_REJECTED        => 'bg-danger',
            default                      => 'bg-secondary',
        };
    }
}
