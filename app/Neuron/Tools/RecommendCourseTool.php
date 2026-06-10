<?php

declare(strict_types=1);

namespace App\Neuron\Tools;

use App\Models\CourseVersion;
use NeuronAI\Tools\Tool;
use NeuronAI\Tools\ToolProperty;
use NeuronAI\Tools\PropertyType;
use Throwable;

/**
 * يقترح كورسات حسب الموضوع والمستوى مع مسار تعلم واضح
 */
class RecommendCourseTool extends Tool
{
    public function __construct()
    {
        parent::__construct(
            name: 'recommend_courses',
            description: 'يقترح مسار تعلم وكورسات مناسبة حسب مستوى الطالب (مبتدئ/متوسط/متقدم) وموضوع الاهتمام. استخدم هذه الأداة بعد معرفة مستوى الطالب وموضوع اهتمامه.',
        );
    }

    protected function properties(): array
    {
        return [
            ToolProperty::make(
                name: 'topic',
                type: PropertyType::STRING,
                description: 'موضوع الاهتمام مثل: برمجة ويب، تطوير جوال، أمن سيبراني، بايثون',
                required: true,
            ),
            ToolProperty::make(
                name: 'level',
                type: PropertyType::STRING,
                description: 'مستوى الطالب: beginner أو intermediate أو advanced',
                required: false,
            ),
        ];
    }

    public function __invoke(string $topic, ?string $level = null): string
    {
        try {
            $learningPaths = $this->getLearningPath($topic, $level);

            // Search actual courses in DB
            $courses = CourseVersion::query()
                ->where('status', CourseVersion::STATUS_APPROVED)
                ->where(function ($q) use ($topic, $learningPaths) {
                    $q->where('title', 'LIKE', "%{$topic}%")
                      ->orWhere('description', 'LIKE', "%{$topic}%");

                    foreach ($learningPaths as $pathItem) {
                        $q->orWhere('title', 'LIKE', "%{$pathItem}%");
                    }
                })
                ->with('course.category')
                ->select(['id', 'course_id', 'title', 'description', 'price'])
                ->orderBy('price')
                ->limit(10)
                ->get();

            $levelLabel = match ($level) {
                'beginner'     => 'المبتدئين',
                'intermediate' => 'المستوى المتوسط',
                'advanced'     => 'المتقدمين',
                default        => 'جميع المستويات',
            };

            $result = "🎯 **توصياتي لـ {$levelLabel} في موضوع: {$topic}**\n\n";

            if (!empty($learningPaths)) {
                $result .= "📚 **مسار التعلم المقترح:**\n";
                foreach ($learningPaths as $step => $item) {
                    $result .= ($step + 1) . ". {$item}\n";
                }
                $result .= "\n";
            }

            if ($courses->isEmpty()) {
                $result .= "⚠️ لم أجد كورسات محددة لهذا الموضوع حالياً، لكن يمكنك تصفح [جميع الكورسات](/courses) في المنصة.\n";
                return $result;
            }

            $result .= "🎓 **الكورسات المتاحة في المنصة:**\n\n";

            foreach ($courses as $index => $version) {
                $num   = $index + 1;
                $price = ($version->price > 0)
                    ? number_format((float) $version->price, 0) . ' ريال'
                    : '🆓 مجاني';

                $courseId = $version->course_id;
                $result .= "{$num}️⃣ [**{$version->title}**](/courses/{$courseId}) — {$price}\n";
            }

            return $result;

        } catch (Throwable $e) {
            return "حدث خطأ أثناء البحث في البيانات. يرجى المحاولة مرة أخرى لاحقاً.";
        }
    }

    /**
     * Returns a suggested learning path based on topic and level.
     */
    private function getLearningPath(string $topic, ?string $level): array
    {
        $topic = mb_strtolower($topic);

        // Web development paths
        if (str_contains($topic, 'ويب') || str_contains($topic, 'برمجة') || str_contains($topic, 'web')) {
            return match ($level) {
                'beginner'     => ['HTML', 'CSS', 'JavaScript', 'PHP', 'Laravel'],
                'intermediate' => ['JavaScript المتقدم', 'PHP', 'Laravel', 'MySQL'],
                'advanced'     => ['Laravel المتقدم', 'Docker', 'DevOps', 'Microservices'],
                default        => ['HTML', 'CSS', 'JavaScript', 'PHP', 'Laravel'],
            };
        }

        // Cybersecurity paths
        if (str_contains($topic, 'أمن') || str_contains($topic, 'اختراق') || str_contains($topic, 'security') || str_contains($topic, 'cyber')) {
            return match ($level) {
                'beginner'     => ['مبادئ الشبكات', 'نظام Linux', 'أساسيات الأمن السيبراني', 'Python للأمن'],
                'intermediate' => ['Kali Linux', 'اختبار الاختراق', 'OWASP Top 10', 'Metasploit'],
                'advanced'     => ['اختبار الاختراق المتقدم', 'تحليل الثغرات', 'CTF', 'Red Team'],
                default        => ['أساسيات الأمن السيبراني', 'Linux', 'اختبار الاختراق'],
            };
        }

        // Mobile development paths
        if (str_contains($topic, 'موبايل') || str_contains($topic, 'جوال') || str_contains($topic, 'mobile') || str_contains($topic, 'flutter')) {
            return match ($level) {
                'beginner'     => ['أساسيات البرمجة', 'Dart', 'Flutter الأساسيات', 'تطبيق أول'],
                'intermediate' => ['Flutter المتقدم', 'إدارة الحالة', 'APIs والشبكات', 'قواعد بيانات محلية'],
                'advanced'     => ['Flutter Architecture', 'نشر التطبيقات', 'الأداء والتحسين'],
                default        => ['Dart', 'Flutter'],
            };
        }

        // Python paths
        if (str_contains($topic, 'python') || str_contains($topic, 'بايثون')) {
            return match ($level) {
                'beginner'     => ['أساسيات Python', 'المتغيرات والعمليات', 'الشروط والحلقات', 'الدوال'],
                'intermediate' => ['OOP في Python', 'المكتبات الأساسية', 'Django', 'Flask'],
                'advanced'     => ['Machine Learning', 'Data Science', 'FastAPI المتقدم'],
                default        => ['Python الأساسي', 'Django أو Flask'],
            };
        }

        return [];
    }
}
