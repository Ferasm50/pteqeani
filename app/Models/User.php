<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
    'full_name',
    'email',
    'password',
    'role',
    'status',
    'profile_picture',


    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function instructor()
    {
        return $this->hasOne(\App\Models\Instructor::class);
    }

    public function courses()
    {
        return $this->hasMany(\App\Models\Course::class, 'instructor_id');
    }

    /**
     * تقييمات جميع كورسات المدرب
     */
    public function reviews()
    {
        return $this->hasManyThrough(
            Review::class,
            Course::class,
            'instructor_id', // Foreign key on courses table
            'course_id',     // Foreign key on reviews table
            'id',            // Local key on users table
            'id'             // Local key on courses table
        );
    }

    /**
     * تسجيلات الطلاب في جميع كورسات المدرب
     */
    public function enrollments()
    {
        return $this->hasManyThrough(
            Enrollment::class,
            Course::class,
            'instructor_id',
            'course_id',
            'id',
            'id'
        );
    }
}

