<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * عرض قائمة التصنيفات
     */
    public function index()
    {
        $categories = Category::withCount('courses')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.categories.categories-list', compact('categories'));
    }

    /**
     * صفحة إنشاء تصنيف
     */
    public function create()
    {
        return view('admin.categories.create');
    }

    /**
     * حفظ تصنيف جديد
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255', 'unique:categories,name'],
            'description' => ['nullable', 'string'],
        ]);

        Category::create($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'تم إنشاء التصنيف بنجاح');
    }

    /**
     * صفحة تعديل تصنيف
     */
    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * تحديث بيانات تصنيف
     */
    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'unique:categories,name,' . $category->id
            ],
            'description' => ['nullable', 'string'],
        ]);

        $category->update($validated);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'تم تحديث التصنيف بنجاح');
    }

    /**
     * حذف تصنيف
     * ممنوع الحذف إذا كان مرتبط بكورسات
     */
    public function destroy(Category $category)
    {
        if ($category->courses()->count() > 0) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'لا يمكن حذف تصنيف يحتوي على كورسات');
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'تم حذف التصنيف بنجاح');
    }
}
