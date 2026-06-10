<?php

declare(strict_types=1);

namespace App\Neuron\Tools;

use App\Models\CourseVersion;
use NeuronAI\Tools\Tool;
use NeuronAI\Tools\ToolProperty;
use NeuronAI\Tools\PropertyType;
use Throwable;

/**
 * يبحث في الكورسات المنشورة حسب الاسم أو الوصف أو اسم التصنيف
 */
class SearchCourseTool extends Tool
{
    public function __construct()
    {
        parent::__construct(
            name: 'search_course',
            description: 'يبحث في قاعدة بيانات الكورسات المتاحة في المنصة. استخدم هذه الأداة عندما يسأل الطالب عن كورس معين أو موضوع معين أو تصنيف معين.',
        );
    }

    protected function properties(): array
    {
        return [
            ToolProperty::make(
                name: 'query',
                type: PropertyType::STRING,
                description: 'كلمة البحث، مثل: HTML، JavaScript، Python، أمن سيبراني، تطوير ويب',
                required: true,
            ),
        ];
    }

    public function __invoke(string $query): string
    {
        try {
            $courses = CourseVersion::query()
                ->where('status', CourseVersion::STATUS_APPROVED)
                ->where(function ($q) use ($query) {
                    $q->where('title', 'LIKE', "%{$query}%")
                      ->orWhere('description', 'LIKE', "%{$query}%")
                      ->orWhereHas('course.category', function ($catQ) use ($query) {
                          $catQ->where('name', 'LIKE', "%{$query}%");
                      });
                })
                ->with(['course.category'])
                ->select(['id', 'course_id', 'title', 'description', 'price'])
                ->limit(10)
                ->get();

            if ($courses->isEmpty()) {
                return "⚠️ لم أجد أي كورسات تتعلق بـ **\"{$query}\"** في المنصة حالياً.\n\nيمكنك تصفح جميع الكورسات المتاحة من صفحة [الكورسات](/courses).";
            }

            $result = "🎓 **وجدت الكورسات التالية المتعلقة بـ \"{$query}\":**\n\n";

            foreach ($courses as $index => $version) {
                $num      = $index + 1;
                $price    = ($version->price > 0) ? number_format((float) $version->price, 0) . ' ريال' : '🆓 مجاني';
                $category = $version->course?->category?->name ?? 'عام';
                $courseId = $version->course_id;
                $link     = "/courses/{$courseId}";

                $result .= "{$num}️⃣ [**{$version->title}**]({$link})\n";
                $result .= "   - 🏷️ التصنيف: {$category}\n";
                $result .= "   - 💰 السعر: {$price}\n";

                if ($version->description) {
                    $excerpt = mb_substr(strip_tags($version->description), 0, 120);
                    $result .= "   - 📝 {$excerpt}...\n";
                }

                $result .= "\n";
            }

            return $result;

        } catch (Throwable $e) {
            return "حدث خطأ أثناء البحث في البيانات. يرجى المحاولة مرة أخرى لاحقاً.";
        }
    }
}
