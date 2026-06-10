<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    /**
     * الحقول القابلة للتعبئة الجماعية
     */
    protected $fillable = [
        'instructor_id',
        'category_id',
        'title',
        'description',
        'thumbnail',
        'price',
        'status',
        'publish_date',
    ];

    /**
     * تحويل نوع البيانات تلقائياً
     */
    protected $casts = [
        'price'        => 'decimal:2',
        'publish_date' => 'datetime',
    ];

    /* =======================
     | العلاقات (Relationships)
     ======================= */

    /**
     * الكورس ينتمي إلى مدرب
     */
    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    /**
     * الكورس ينتمي إلى تصنيف
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * ✅ الكورس يحتوي على مجلدات
     */
    public function folders()
    {
        return $this->hasMany(CourseFolder::class);
    }

    /* =======================
     | Scopes (اختياري)
     ======================= */

    /**
     * الكورسات المنشورة فقط
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * كورسات المدرب الحالي
     */
    public function scopeForInstructor($query, $instructorId)
    {
        return $query->where('instructor_id', $instructorId);
    }
}
