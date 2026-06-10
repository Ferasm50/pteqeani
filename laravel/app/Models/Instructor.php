<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class Instructor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bio',
        'cv',
        'certificates',
        'is_completed',
    ];



    // علاقة مع المستخدم
    public function user()
    {
        return $this->belongsTo(User::class);
 
    }
 
 
     public function courses()
{
    return $this->hasMany(\App\Models\Course::class);
}


}

