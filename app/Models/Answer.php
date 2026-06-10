<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    use HasFactory;

    protected $fillable = [
        'exercise_id',
        'student_id',
        'selected_option_id',
        'earned_points',
        'answer_time',
    ];

    /**
     * العلاقة بالتمرين
     */
    public function exercise()
    {
        return $this->belongsTo(Exercise::class);
    }

    /**
     * العلاقة بالطالب
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * العلاقة بالخيار الذي اختاره الطالب
     */
    public function selectedOption()
    {
        return $this->belongsTo(ExerciseOption::class, 'selected_option_id');
    }
}
