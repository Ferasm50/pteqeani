<?php

declare(strict_types=1);

namespace App\Neuron\Tools;

use App\Models\User;
use App\Models\CourseVersion;
use NeuronAI\Tools\Tool;
use NeuronAI\Tools\ToolProperty;
use NeuronAI\Tools\PropertyType;
use Throwable;
use Illuminate\Support\Facades\DB;

/**
 * يعرض معلومات المدربين وكورساتهم
 */
class InstructorCoursesTool extends Tool
{
    public function __construct()
    {
        parent::__construct(
            name: 'get_instructor_courses',
            description: 'يعرض معلومات المدرب وجميع كورساته المتاحة. استخدم هذه الأداة عندما يسأل الطالب عن مدرب معين أو عن كورسات مدرب ما.',
        );
    }

    protected function properties(): array
    {
        return [
            ToolProperty::make(
                name: 'instructor_name',
                type: PropertyType::STRING,
                description: 'اسم المدرب أو جزء من اسمه الذي يبحث عنه الطالب',
                required: true,
            ),
        ];
    }

    public function __invoke(string $instructor_name): string
    {
        try {
            // Find instructors matching the name
            $instructors = User::query()
                ->where('role', 'instructor')
                ->where('full_name', 'LIKE', "%{$instructor_name}%")
                ->with(['courses.currentVersion'])
                ->limit(3)
                ->get();

            if ($instructors->isEmpty()) {
                // Try to list all instructors if not found
                $allInstructors = User::query()
                    ->where('role', 'instructor')
                    ->select(['id', 'full_name'])
                    ->limit(10)
                    ->get();

                if ($allInstructors->isEmpty()) {
                    return "⚠️ لم أجد مدربين في المنصة حالياً.";
                }

                $list = "⚠️ لم أجد مدرباً باسم **\"{$instructor_name}\"**.\n\n";
                $list .= "👨‍🏫 **المدربون المتاحون في المنصة:**\n";
                foreach ($allInstructors as $i => $inst) {
                    $list .= ($i + 1) . ". {$inst->full_name}\n";
                }
                return $list;
            }

            $result = "";

            foreach ($instructors as $instructor) {
                $result .= "👨‍🏫 **المدرب: {$instructor->full_name}**\n\n";

                // Get instructor bio via relationship
                $bio = $instructor->instructor?->bio;
                if ($bio) {
                    $result .= "📋 **نبذة:** {$bio}\n\n";
                }

                // Get published courses
                $publishedCourses = $instructor->courses()
                    ->where('is_published', true)
                    ->where('is_active', true)
                    ->whereNotNull('current_version_id')
                    ->with('currentVersion')
                    ->get();

                if ($publishedCourses->isEmpty()) {
                    $result .= "⚠️ لا توجد كورسات منشورة لهذا المدرب حالياً.\n\n";
                    continue;
                }

                $result .= "🎓 **كورسات المدرب:**\n\n";
                foreach ($publishedCourses as $i => $course) {
                    $version = $course->currentVersion;
                    if (!$version) continue;

                    $num   = $i + 1;
                    $price = ($version->price > 0)
                        ? number_format((float) $version->price, 0) . ' ريال'
                        : '🆓 مجاني';

                    $result .= "{$num}️⃣ [**{$version->title}**](/courses/{$course->id})\n";
                    $result .= "   - 💰 السعر: {$price}\n\n";
                }
            }

            return $result;

        } catch (Throwable $e) {
            return "حدث خطأ أثناء البحث في البيانات. يرجى المحاولة مرة أخرى لاحقاً.";
        }
    }
}
