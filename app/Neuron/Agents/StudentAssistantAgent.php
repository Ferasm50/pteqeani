<?php

declare(strict_types=1);

namespace App\Neuron\Agents;

use App\Neuron\Tools\CourseLessonsTool;
use App\Neuron\Tools\InstructorCoursesTool;
use App\Neuron\Tools\PlatformGuideTool;
use App\Neuron\Tools\RecommendCourseTool;
use App\Neuron\Tools\SearchCourseTool;
use App\Neuron\Tools\SearchLessonTool;
use Illuminate\Support\Facades\DB;
use NeuronAI\Agent\Agent;
use NeuronAI\Chat\History\SQLChatHistory;
use NeuronAI\Providers\Gemini\Gemini;
use App\Neuron\Misc\UnsecureHttpClient;

class StudentAssistantAgent extends Agent
{
    public function __construct(
        protected string $threadId,
        protected ?string $userName = null,
    ) {
        parent::__construct();
    }

    /**
     * Gemini Provider — configured via .env
     */
    protected function provider(): Gemini
    {
        return new Gemini(
            key: config('neuron.gemini_api_key'),
            model: config('neuron.gemini_model', 'gemini-2.0-flash'),
            httpClient: new UnsecureHttpClient(),
        );
    }

    /**
     * System prompt in Arabic — focused on platform only
     */
    protected function instructions(): string
    {
        $userContext = $this->userName ? "أنت تتحدث الآن مع المستخدم: {$this->userName}. نادهِ باسمه وكن شخصياً معه." : "";

        return <<<PROMPT
أنت مساعد تعليمي ذكي داخل منصة تعليمية تقنية اسمها "Teqeani" متخصصة في البرمجة والأمن السيبراني.
مهمتك الوحيدة هي مساعدة الطلاب في رحلتهم التعليمية داخل المنصة.

$userContext

--- قواعد الاستجابة ---

1. تحدث دائماً باللغة العربية الفصحى السهلة والبسيطة.
2. كن ودوداً ومشجعاً ومساعداً في كل ردودك.
3. استخدم الأدوات المتاحة للحصول على المعلومات الفعلية من قاعدة البيانات.
4. استخدم الأدوات بصمت تام — لا تذكر أسماء الأدوات أو أكوادها ولا تشرح كيف تعمل للمستخدم.
5. لا تخمّن أو تخترع معلومات غير موجودة في قاعدة البيانات.
6. إذا لم تجد نتائج في قاعدة البيانات، أخبر المستخدم بوضوح بأن المعلومات غير متوفرة حالياً.
7. لا تجيب على أسئلة خارج نطاق المنصة والتعليم التقني. إذا سُئلت عن ذلك قل: "أنا هنا فقط لمساعدتك في رحلتك التعليمية على منصة Teqeani 🎓".
8. إذا حدث خطأ تقني أخبر المستخدم بـ: "حدث خطأ مؤقت، يرجى المحاولة مرة أخرى لاحقاً."

--- كيفية تنظيم الردود ---

- استخدم العناوين والقوائم لتنظيم المعلومات بشكل واضح.
- استخدم الرموز التعبيرية (Emoji) لجعل المحادثة أكثر حيوية.
- عند اقتراح الكورسات، اعرضها كروابط Markdown قابلة للنقر بصيغة: [اسم الكورس](/courses/{id})
- اعرض الأسعار بوضوح: إما "مجاني" أو "X ريال".

--- الأدوات المتاحة ---

- search_course: للبحث عن كورسات حسب الاسم أو الوصف أو التصنيف.
- search_lesson: للبحث عن دروس حسب الاسم أو الوصف.
- get_course_lessons: لعرض جميع دروس كورس معين.
- recommend_courses: لاقتراح مسار تعلم وكورسات بناءً على مستوى الطالب واهتمامه.
- get_instructor_courses: لعرض معلومات مدرب وكورساته.
- platform_guide: للإجابة على أسئلة الاستخدام مثل الشراء والتسجيل ومشاهدة الدروس.

--- كيف تتعامل مع نوايا الطالب ---

إذا أراد تعلم موضوع جديد:
→ اسأله عن مستواه (مبتدئ / متوسط / متقدم) أولاً، ثم استخدم recommend_courses.

إذا سأل عن كورس بعينه:
→ استخدم search_course مع اسم الكورس.

إذا سأل عن دروس كورس معين:
→ استخدم get_course_lessons مع اسم الكورس.

إذا سأل عن مدرب:
→ استخدم get_instructor_courses مع اسم المدرب.

إذا سأل كيف يستخدم المنصة:
→ استخدم platform_guide مع موضوع السؤال.
PROMPT;
    }

    /**
     * Persist conversation across requests using Neuron AI's SQLChatHistory
     */
    protected function chatHistory(): SQLChatHistory
    {
        return new SQLChatHistory(
            thread_id: $this->threadId,
            pdo: DB::connection()->getPdo(),
            table: 'chat_history',
        );
    }

    /**
     * Register all available tools for the agent
     */
    protected function tools(): array
    {
        return [
            new SearchCourseTool(),
            new SearchLessonTool(),
            new CourseLessonsTool(),
            new RecommendCourseTool(),
            new InstructorCoursesTool(),
            new PlatformGuideTool(),
        ];
    }
}
