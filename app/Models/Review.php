<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'student_id',
        'rating',
        'comment',
        'is_hidden',
    ];

    protected $casts = [
        'rating' => 'decimal:1',
    ];

    /* =====================
     | العلاقات
     ===================== */

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /* =====================
     | Helpers
     ===================== */

    /**
     * الحصول على النجوم كمصفوفة (لعرض ⭐⭐⭐)
     */
    public function getStarsFilledAttribute(): int
    {
        return (int) round($this->rating);
    }
}
