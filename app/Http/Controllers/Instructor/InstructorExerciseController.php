<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Exercise;
use App\Models\ExerciseOption;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InstructorExerciseController extends Controller
{
    /**
     * عرض تمارين الدرس
     */
    public function index($lesson_uuid)
    {
        $lesson = Lesson::where('lesson_uuid', $lesson_uuid)->latest()->firstOrFail();
        
        $exercises = Exercise::where('lesson_uuid', $lesson_uuid)
            ->withCount('options')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('instructor.exercises.index', compact('lesson', 'exercises'));
    }

    /**
     * صفحة إضافة تمرين جديد للدرس
     */
    public function create($lesson_uuid)
    {
        $lesson = Lesson::where('lesson_uuid', $lesson_uuid)->latest()->firstOrFail();
        return view('instructor.exercises.create', compact('lesson'));
    }

    /**
     * حفظ تمرين جديد وخياراته
     */
    public function store(Request $request, $lesson_uuid)
    {
        $lesson = Lesson::where('lesson_uuid', $lesson_uuid)->latest()->firstOrFail();

        $validated = $request->validate([
            'question_text' => 'required|string|max:1000',
            'difficulty' => 'required|in:easy,medium,hard',
            'time_limit' => 'nullable|integer|min:0',
            'points' => 'required|integer|min:1',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string|max:255',
            'correct_option' => 'required|integer', // Index of the correct option
        ]);

        DB::transaction(function () use ($validated, $lesson_uuid) {
            $exercise = Exercise::create([
                'lesson_uuid' => $lesson_uuid,
                'question_text' => $validated['question_text'],
                'difficulty' => $validated['difficulty'],
                'time_limit' => $validated['time_limit'] ?? 0,
                'points' => $validated['points'],
                'is_active' => true,
            ]);

            foreach ($validated['options'] as $index => $optionText) {
                ExerciseOption::create([
                    'exercise_id' => $exercise->id,
                    'option_text' => $optionText,
                    'is_correct' => ($index == $validated['correct_option']),
                ]);
            }
        });

        return redirect()->route('instructor.exercises.index', $lesson_uuid)
                         ->with('success', 'تمت إضافة التمرين بنجاح.');
    }

    /**
     * صفحة تعديل التمرين الحالي
     */
    public function edit(Exercise $exercise)
    {
        $exercise->load('options', 'lesson');
        return view('instructor.exercises.edit', compact('exercise'));
    }

    /**
     * تحديث التمرين وخياراته
     */
    public function update(Request $request, Exercise $exercise)
    {
        $validated = $request->validate([
            'question_text' => 'required|string|max:1000',
            'difficulty' => 'required|in:easy,medium,hard',
            'time_limit' => 'nullable|integer|min:0',
            'points' => 'required|integer|min:1',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string|max:255',
            'correct_option' => 'required|integer', // Index of the correct option
        ]);

        DB::transaction(function () use ($validated, $exercise) {
            $exercise->update([
                'question_text' => $validated['question_text'],
                'difficulty' => $validated['difficulty'],
                'time_limit' => $validated['time_limit'] ?? 0,
                'points' => $validated['points'],
            ]);

            // لحذف الخيارات القديمة وإضافة الجديدة (أبسط للتعامل مع الفروقات بالعدد)
            $exercise->options()->delete();

            foreach ($validated['options'] as $index => $optionText) {
                ExerciseOption::create([
                    'exercise_id' => $exercise->id,
                    'option_text' => $optionText,
                    'is_correct' => ($index == $validated['correct_option']),
                ]);
            }
        });

        return redirect()->route('instructor.exercises.index', $exercise->lesson_uuid)
                         ->with('success', 'تم تحديث التمرين بنجاح.');
    }

    /**
     * التبديل بين تعطيل وتفعيل التمرين
     */
    public function toggleStatus(Exercise $exercise)
    {
        $exercise->update(['is_active' => !$exercise->is_active]);
        $statusStr = $exercise->is_active ? 'تفعيل' : 'تعطيل';

        return back()->with('success', "تم {$statusStr} التمرين بنجاح.");
    }

    /**
     * حذف التمرين وخياراته
     */
    public function destroy(Exercise $exercise)
    {
        $lesson_uuid = $exercise->lesson_uuid;
        $exercise->delete(); 

        return redirect()->route('instructor.exercises.index', $lesson_uuid)
                         ->with('success', 'تم حذف التمرين بنجاح.');
    }
}
