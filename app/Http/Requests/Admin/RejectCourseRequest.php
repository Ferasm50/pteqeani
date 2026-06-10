<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class RejectCourseRequest extends FormRequest
{
    /**
     * يُسمح فقط للمدير
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    /**
     * قواعد التحقق
     */
    public function rules(): array
    {
        return [
            'rejection_reason' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    /**
     * رسائل خطأ مخصصة
     */
    public function messages(): array
    {
        return [
            'rejection_reason.required' => 'يجب إدخال سبب الرفض.',
            'rejection_reason.min'      => 'سبب الرفض يجب أن يكون 10 أحرف على الأقل.',
            'rejection_reason.max'      => 'سبب الرفض يجب ألا يتجاوز 1000 حرف.',
        ];
    }
}
