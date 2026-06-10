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
        'lesson_uuid',
        'title',
        'description',
        'content',
        'video_path',
        'status',
        'lesson_order',
        'duration',
        'is_free',
    ];

    /**
     * Boot the model to assign lesson_uuid automatically.
     */
    protected static function booted()
    {
        static::creating(function ($lesson) {
            if (empty($lesson->lesson_uuid)) {
                $lesson->lesson_uuid = (string) \Illuminate\Support\Str::uuid();
            }
        });
    }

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
     * علاقة الدرس بالتمارين (عبر lesson_uuid)
     */
    public function exercises()
    {
        return $this->hasMany(Exercise::class, 'lesson_uuid', 'lesson_uuid');
    }

    /**
     * الوصول للكورس عبر: Lesson → Folder → CourseVersion → Course
     */
    public function course()
    {
        return $this->hasOneThrough(
            Course::class,
            CourseFolder::class,
            'id',                // PK في course_folders
            'id',                // PK في courses
            'folder_id',         // FK في lessons
            'course_version_id'  // FK في course_folders → نستخدمه كـ local key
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
