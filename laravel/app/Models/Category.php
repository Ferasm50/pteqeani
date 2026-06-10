<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Exceptions\DeleteRestrictionException;
use App\Models\Course;


class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * العلاقة: التصنيف يحتوي على عدة كورسات
     */
    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    /**
     * منع حذف التصنيف إذا كان يحتوي على كورسات
     */
    protected static function booted()
    {
        static::deleting(function ($category) {
            if ($category->courses()->exists()) {
                throw new DeleteRestrictionException(
                    'لا يمكن حذف هذا التصنيف لأنه يحتوي على كورسات.'
                );
            }
        });
    }
}
