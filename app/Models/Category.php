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
        'image_path',
        'image', // ✅ تمت الإضافة
    ];

    /**
     * العلاقة: التصنيف يحتوي على عدة كورسات
     */
    public function courses()
    {
        return $this->hasMany(Course::class);
    }

    /**
     * العلاقة: إجمالي تسجيلات الطلاب في التصنيف عبر كورساته
     */
    public function enrollments()
    {
        return $this->hasManyThrough(Enrollment::class, Course::class);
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
    /**
     * Accessor for the category image URL.
     * Handles fallback to image_path if image is a temp path, and returns full asset URL.
     */
    public function getImageUrlAttribute()
    {
        // 1. Check primary 'image' column
        $path = $this->image;

        // 2. If 'image' is bad (temp path) or empty, fallback to 'image_path'
        if (empty($path) || \Illuminate\Support\Str::contains($path, ['tmp', 'php', 'C:', '\\'])) {
            $path = $this->image_path;
        }

        // 3. If still empty, return null (view shows icon)
        if (empty($path)) {
            return null;
        }

        // 4. If it's already a full URL, return it
        if (\Illuminate\Support\Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        // 5. Clean up 'storage/' prefix duplication if exists
        if (\Illuminate\Support\Str::startsWith($path, 'storage/')) {
            return asset($path);
        }

        // 6. Return standard storage URL
        return asset('storage/' . $path);
    }
}
