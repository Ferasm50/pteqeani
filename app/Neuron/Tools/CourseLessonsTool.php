<?php

declare(strict_types=1);

namespace App\Neuron\Tools;

use App\Models\CourseVersion;
use App\Models\CourseFolder;
use NeuronAI\Tools\Tool;
use NeuronAI\Tools\ToolProperty;
use NeuronAI\Tools\PropertyType;
use Throwable;

/**
 * يعرض جميع الدروس الموجودة داخل كورس معين
 */
class CourseLessonsTool extends Tool
{
    public function __construct()
    {
        parent::__construct(
            name: 'get_course_lessons',
            description: 'يعرض جميع الدروس الموجودة داخل كورس معين. استخدم هذه الأداة عندما يسأل الطالب: "ما هي دروس كورس X؟" أو "ماذا يحتوي كورس X؟"',
        );
    }

    protected function properties(): array
    {
        return [
            ToolProperty::make(
                name: 'course_name',
                type: PropertyType::STRING,
                description: 'اسم الكورس الذي يريد الطالب معرفة دروسه، مثل: Laravel، Python، HTML',
                required: true,
            ),
        ];
    }

    public function __invoke(string $course_name): string
    {
        try {
            // Find the approved course version matching the name
            $version = CourseVersion::query()
                ->where('status', CourseVersion::STATUS_APPROVED)
                ->where('title', 'LIKE', "%{$course_name}%")
                ->with(['folders.lessons'])
                ->first();

            if (!$version) {
                return "⚠️ لم أجد كورساً يحمل اسم **\"{$course_name}\"** في المنصة حالياً.\n\nيمكنك تصفح جميع الكورسات المتاحة من صفحة [الكورسات](/courses).";
            }

            $courseId = $version->course_id;
            $result = "📚 **دروس كورس: [{$version->title}](/courses/{$courseId})**\n\n";

            if ($version->folders->isEmpty()) {
                return $result . "لم يتم إضافة دروس لهذا الكورس بعد.";
            }

            $lessonNumber = 1;
            foreach ($version->folders->sortBy('folder_order') as $folder) {
                $result .= "📂 **{$folder->title}**\n";

                $lessons = $folder->lessons->sortBy('lesson_order');
                if ($lessons->isEmpty()) {
                    $result .= "   - (لا توجد دروس في هذا المجلد بعد)\n";
                }

                foreach ($lessons as $lesson) {
                    $isFree   = $lesson->is_free ? '🔓' : '🔒';
                    $duration = $lesson->duration ? " ({$lesson->duration} د)" : '';
                    $result .= "   {$lessonNumber}. {$isFree} {$lesson->title}{$duration}\n";
                    $lessonNumber++;
                }

                $result .= "\n";
            }

            $result .= "🔓 = مجاني | 🔒 = للمشتركين";

            return $result;

        } catch (Throwable $e) {
            return "حدث خطأ أثناء البحث في البيانات. يرجى المحاولة مرة أخرى لاحقاً.";
        }
    }
}
