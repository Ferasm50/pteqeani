<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    /**
     * الحقول القابلة للتعبئة الجماعية
     * Course أصبح هوية فقط - المحتوى في CourseVersion
     */
    protected $fillable = [
        'instructor_id',
        'category_id',
        'current_version_id',
        'is_published',
        'is_active',
        'publish_date',
    ];

    /**
     * تحويل نوع البيانات تلقائياً
     */
    protected $casts = [
        'publish_date'  => 'datetime',
        'is_published'  => 'boolean',
        'is_active'     => 'boolean',
    ];

    /* =======================
     | العلاقات (Relationships)
     ======================= */

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function versions()
    {
        return $this->hasMany(CourseVersion::class);
    }

    public function currentVersion()
    {
        return $this->belongsTo(CourseVersion::class, 'current_version_id');
    }

    /**
     * تقييمات الكورس
     */
    public function reviews()
    {
        return $this->hasMany(Review::class)->latest();
    }

    /**
     * الطلاب المسجلون في الكورس
     */
    public function students()
    {
        return $this->belongsToMany(User::class, 'enrollments', 'course_id', 'student_id')
                    ->withPivot('enroll_date')
                    ->withTimestamps();
    }

    /**
     * جميع الدروس في النسخة الحالية للكورس
     */
    public function lessons()
    {
        return $this->hasManyThrough(
            Lesson::class, 
            CourseFolder::class, 
            'course_version_id', 
            'folder_id', 
            'current_version_id', 
            'id'
        );
    }

    /**
     * متوسط التقييم محسوب أو 0
     */
    public function getAvgRatingAttribute(): float
    {
        return round($this->reviews()->avg('rating') ?? 0, 1);
    }

    /**
     * عدد التقييمات
     */
    public function getReviewsCountAttribute(): int
    {
        return $this->reviews()->count();
    }

    /**
     * النسخة النشطة (الأحدث) — تشمل draft / pending / rejected / approved
     * تُستخدم في الأدمن ولوحة المدرب لعرض الحالة الأخيرة
     */
    public function activeVersion()
    {
        return $this->hasOne(CourseVersion::class)->latestOfMany('version_number');
    }

    /**
     * النسخة التي يعمل عليها المدرب حالياً
     *
     * الأولوية:
     * 1. نسخة draft موجودة
     * 2. نسخة rejected موجودة
     * 3. النسخة المعتمدة (currentVersion)
     */
    public function getWorkingVersion(): ?CourseVersion
    {
        $editable = $this->versions()
            ->whereIn('status', [
                CourseVersion::STATUS_DRAFT,
                CourseVersion::STATUS_REJECTED,
            ])
            ->latest('version_number')
            ->first();

        return $editable ?? $this->currentVersion;
    }

    /**
     * المجلدات عبر النسخة الحالية (اختصار)
     */
    public function folders()
    {
        if ($this->activeVersion) {
            return $this->activeVersion->folders();
        }

        return $this->hasMany(CourseFolder::class, 'course_version_id', 'current_version_id');
    }

    /**
     * هل الكورس مقفل (يمنع التعديل عليه)
     */
    public function isLocked(): bool
    {
        // نتحقق من أحدث نسخة (سواء pending أو draft أو approved)
        // لا نحتاج currentVersion فقط.
        $latest = $this->versions()->latest('version_number')->first();

        if (!$latest) {
            return false;
        }

        return $latest->status === CourseVersion::STATUS_PENDING;
    }

    /* =======================
     | Helpers
     ======================= */

    /**
     * هل يملك الكورس نسخة draft؟
     */
    public function hasDraftVersion(): bool
    {
        return $this->versions()
            ->where('status', CourseVersion::STATUS_DRAFT)
            ->exists();
    }

    /**
     * هل يملك الكورس نسخة pending_review؟
     */
    public function hasPendingVersion(): bool
    {
        return $this->versions()
            ->where('status', CourseVersion::STATUS_PENDING)
            ->exists();
    }

    /**
     * هل يملك الكورس نسخة rejected قابلة للتعديل؟
     */
    public function hasRejectedVersion(): bool
    {
        return $this->versions()
            ->where('status', CourseVersion::STATUS_REJECTED)
            ->exists();
    }

    /* =======================
     | Scopes
     ======================= */

    /**
     * الكورسات المنشورة والنشطة (للطلاب)
     */
    public function scopePublished($query)
    {
        return $query->where('is_published', true)
                     ->where('is_active', true);
    }

    public function scopeForInstructor($query, $instructorId)
    {
        return $query->where('instructor_id', $instructorId);
    }
}
