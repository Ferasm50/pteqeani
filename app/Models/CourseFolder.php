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
        'course_version_id',
        'title',
        'description',
        'folder_order',
    ];

    /* =======================
     | العلاقات (Relationships)
     ======================= */

    /**
     * المجلد ينتمي إلى نسخة كورس
     */
    public function version()
    {
        return $this->belongsTo(CourseVersion::class, 'course_version_id');
    }

    /**
     * اختصار للوصول إلى الكورس عبر النسخة
     */
    public function course()
    {
        return $this->hasOneThrough(
            Course::class,
            CourseVersion::class,
            'id',                // PK في course_versions
            'id',                // PK في courses
            'course_version_id', // FK في course_folders
            'course_id'          // FK في course_versions
        );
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
