<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    use HasFactory;

    protected $fillable = [
        'lesson_uuid',
        'question_text',
        'difficulty',
        'time_limit',
        'points',
        'is_active',
    ];

    /**
     * العلاقة مع الخيارات
     */
    public function options()
    {
        return $this->hasMany(ExerciseOption::class);
    }

    /**
     * العلاقة بالدرس (برمجياً عبر lesson_uuid)
     */
    public function lesson()
    {
        // نظراً لأن العلاقة ليست عبر PK id بل uuid مخصص، نمرر local and foreign keys
        return $this->belongsTo(Lesson::class, 'lesson_uuid', 'lesson_uuid');
    }
}
