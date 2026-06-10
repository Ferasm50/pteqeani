<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseVersion extends Model
{
    use HasFactory;

    /* =======================
     | Status Constants
     ======================= */

    const STATUS_DRAFT    = 'draft';
    const STATUS_PENDING  = 'pending_review';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    /**
     * الحقول القابلة للتعبئة الجماعية
     */
    protected $fillable = [
        'course_id',
        'version_number',
        'status',
        'title',
        'description',
        'price',
        'thumbnail',
        'rejection_reason',
    ];

    /**
     * تحويل نوع البيانات تلقائياً
     */
    protected $casts = [
        'price' => 'decimal:2',
    ];

    /* =======================
     | Lifecycle Helpers
     ======================= */

    /**
     * هل النسخة مقفلة؟ (لا يمكن تعديلها)
     * تُقفل عند: pending_review أو approved
     */
    public function isLocked(): bool
    {
        return in_array($this->status, [
            self::STATUS_PENDING,
            self::STATUS_APPROVED,
        ]);
    }

    /**
     * هل النسخة قابلة للتعديل؟
     */
    public function isEditable(): bool
    {
        return ! $this->isLocked();
    }

    /**
     * Badge label للحالة
     */
    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT    => 'مسودة',
            self::STATUS_PENDING  => 'قيد المراجعة',
            self::STATUS_APPROVED => 'منشور',
            self::STATUS_REJECTED => 'مرفوض',
            default               => $this->status,
        };
    }

    /**
     * CSS class للـ Badge
     */
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT    => 'bg-secondary',
            self::STATUS_PENDING  => 'bg-warning text-dark',
            self::STATUS_APPROVED => 'bg-success',
            self::STATUS_REJECTED => 'bg-danger',
            default               => 'bg-secondary',
        };
    }

    /* =======================
     | العلاقات (Relationships)
     ======================= */

    /**
     * النسخة تنتمي إلى كورس
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * النسخة تحتوي على مجلدات (sections)
     */
    public function sections()
    {
        return $this->hasMany(CourseFolder::class)
                    ->orderBy('folder_order');
    }

    /**
     * alias: folders = sections
     */
    public function folders()
    {
        return $this->sections();
    }
}
