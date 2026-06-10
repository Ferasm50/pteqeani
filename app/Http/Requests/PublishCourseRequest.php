<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PublishCourseRequest extends FormRequest
{
    /**
     * تحديد صلاحية المستخدم لتنفيذ هذا الطلب
     */
    public function authorize(): bool
    {
        // التحقق من أن الكورس يخص المدرب الحالي
        $course = $this->route('course');
        return $course && $course->instructor_id === auth()->id();
    }

    /**
     * قواعد التحقق من صحة البيانات
     */
    public function rules(): array
    {
        return [
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:20'],
            'price'       => ['required', 'numeric', 'min:0', 'max:99999'],
            'thumbnail'   => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'],
        ];
    }

    /**
     * رسائل الخطأ المُخصَّصة
     */
    public function messages(): array
    {
        return [
            'title.required'       => 'عنوان الكورس مطلوب.',
            'title.max'            => 'عنوان الكورس يجب ألا يتجاوز 255 حرفاً.',
            'description.required' => 'وصف الكورس مطلوب.',
            'description.min'      => 'وصف الكورس يجب أن يكون 20 حرفاً على الأقل.',
            'price.required'       => 'سعر الكورس مطلوب.',
            'price.numeric'        => 'السعر يجب أن يكون رقماً.',
            'price.min'            => 'السعر يجب أن يكون 0 أو أكثر.',
            'price.max'            => 'السعر يجب ألا يتجاوز 99,999.',
            'thumbnail.image'      => 'الصورة يجب أن تكون ملف صورة.',
            'thumbnail.mimes'      => 'الصورة يجب أن تكون من نوع: jpg, jpeg, png.',
            'thumbnail.max'        => 'حجم الصورة يجب ألا يتجاوز 5 ميغابايت.',
        ];
    }
}
