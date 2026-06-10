<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    /**
     * الحقول القابلة للتعبئة الجماعية
     */
    protected $fillable = [
        'folder_id',
        'title',
        'description',
        'content',
        'video_path',   // ✅ تمت الإضافة
        'status',
        'lesson_order',
        'duration',
    ];

    /**
     * القيم الافتراضية
     */
    protected $attributes = [
        'status' => 'draft',
    ];

    /* =======================
     | العلاقات (Relationships)
     ======================= */

    /**
     * الدرس ينتمي إلى مجلد
     */
    public function folder()
    {
        return $this->belongsTo(CourseFolder::class, 'folder_id');
    }

    /**
     * الوصول للكورس مباشرة (اختياري)
     */
    public function course()
    {
        return $this->hasOneThrough(
            Course::class,
            CourseFolder::class,
            'id',        // FK في course_folders
            'id',        // PK في courses
            'folder_id', // FK في lessons
            'course_id'  // FK في course_folders
        );
    }

    /* =======================
     | Accessors (مفيد جداً)
     ======================= */

    /**
     * رابط الفيديو الكامل
     */
    public function getVideoUrlAttribute()
    {
        return $this->video_path
            ? asset('storage/' . $this->video_path)
            : null;
    }

    /* =======================
     | Scopes
     ======================= */

    /**
     * الدروس المنشورة فقط
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}
