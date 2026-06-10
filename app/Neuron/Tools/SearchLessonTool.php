<?php

declare(strict_types=1);

namespace App\Neuron\Tools;

use App\Models\Lesson;
use NeuronAI\Tools\Tool;
use NeuronAI\Tools\ToolProperty;
use NeuronAI\Tools\PropertyType;
use Throwable;

/**
 * يبحث في الدروس داخل الكورسات
 */
class SearchLessonTool extends Tool
{
    public function __construct()
    {
        parent::__construct(
            name: 'search_lesson',
            description: 'يبحث عن درس معين داخل الكورسات المتاحة. استخدمه عندما يبحث الطالب عن موضوع درس محدد أو محتوى معين.',
        );
    }

    protected function properties(): array
    {
        return [
            ToolProperty::make(
                name: 'query',
                type: PropertyType::STRING,
                description: 'اسم الدرس أو الموضوع الذي يبحث عنه الطالب، مثل: flexbox، routing، promises، OOP',
                required: true,
            ),
        ];
    }

    public function __invoke(string $query): string
    {
        try {
            $lessons = Lesson::query()
                ->where('status', 'published')
                ->where(function ($q) use ($query) {
                    $q->where('title', 'LIKE', "%{$query}%")
                      ->orWhere('description', 'LIKE', "%{$query}%");
                })
                ->with(['folder.version.course.currentVersion'])
                ->select(['id', 'folder_id', 'title', 'description', 'duration', 'is_free'])
                ->limit(10)
                ->get();

            if ($lessons->isEmpty()) {
                return "⚠️ لم أجد دروساً تتعلق بـ **\"{$query}\"** في المنصة حالياً.\n\nيمكنك تصفح جميع الكورسات من صفحة [الكورسات](/courses).";
            }

            $result = "📖 **وجدت الدروس التالية المتعلقة بـ \"{$query}\":**\n\n";

            foreach ($lessons as $index => $lesson) {
                $num        = $index + 1;
                $courseVersion = $lesson->folder?->version;
                $courseName = $courseVersion?->title ?? 'كورس غير محدد';
                $isFree     = $lesson->is_free ? '🔓 مجاني' : '🔒 للمشتركين';
                $duration   = $lesson->duration ? "{$lesson->duration} دقيقة" : 'غير محدد';

                $result .= "{$num}️⃣ **{$lesson->title}**\n";
                $result .= "   - 📚 الكورس: {$courseName}\n";
                $result .= "   - ⏱️ المدة: {$duration}\n";
                $result .= "   - 🔑 الوصول: {$isFree}\n\n";
            }

            return $result;

        } catch (Throwable $e) {
            return "حدث خطأ أثناء البحث في البيانات. يرجى المحاولة مرة أخرى لاحقاً.";
        }
    }
}
