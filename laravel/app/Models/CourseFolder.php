<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseFolder extends Model
{
    use HasFactory;

    /**
     * الحقول القابلة للتعبئة الجماعية
     */
    protected $fillable = [
        'course_id',
        'title',
        'description',
        'folder_order',
    ];

    /* =======================
     | العلاقات (Relationships)
     ======================= */

    /**
     * المجلد ينتمي إلى كورس
     */
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * المجلد يحتوي على عدة دروس
     */
    public function lessons()
    {
        return $this->hasMany(Lesson::class, 'folder_id')
                    ->orderBy('lesson_order');
    }
}
