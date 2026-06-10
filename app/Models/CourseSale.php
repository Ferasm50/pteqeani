<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseSale extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'student_id',
        'transaction_id',
        'instructor_id',
        'sale_date',
        'amount',
        'instructor_share',
        'platform_share',
    ];

    protected $casts = [
        'sale_date'        => 'datetime',
        'amount'           => 'decimal:2',
        'instructor_share' => 'decimal:2',
        'platform_share'   => 'decimal:2',
    ];

    /* =======================
     | العلاقات
     ======================= */

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function instructor()
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
