<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Course;
use App\Models\CourseVersion;
use App\Models\CourseFolder;
use App\Models\Category;
use App\Models\User;
use Carbon\Carbon;

class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Get all categories and instructors
        $categories = Category::all();
        $instructors = User::where('role', 'instructor')->get();

        if ($categories->isEmpty() || $instructors->isEmpty()) {
            return;
        }

        $coursesData = [
            [
                'title' => 'احترف تطوير الويب الشامل باستخدام Laravel و Vue.js',
                'description' => 'دورة متكاملة تبدأ معك من الصفر وصولاً إلى بناء تطبيقات ويب احترافية متكاملة.',
                'price' => 200,
            ],
            [
                'title' => 'أساسيات الأمن السيبراني واكتشاف الثغرات',
                'description' => 'تعلم كيف تحمي الأنظمة وكيف تكتشف الثغرات الأمنية بالطرق الاحترافية.',
                'price' => 150,
            ],
            [
                'title' => 'تطوير تطبيقات أندرويد و iOS باستخدام Flutter',
                'description' => 'ابنِ تطبيقات تعمل على مختلف المنصات بكود برمجي واحد وتصميم جذاب.',
                'price' => 180,
            ],
            [
                'title' => 'مختبرات متقدمة في اختبار الاختراق',
                'description' => 'تطبيقات عملية وواقعية لاختبار اختراق الأنظمة والشبكات وتحديد الثغرات.',
                'price' => 220,
            ],
            [
                'title' => 'هندسة البرمجيات: تصميم النظم المعمارية',
                'description' => 'مفاهيم متقدمة في هندسة البرمجيات وتصميم الأنظمة القابلة للتوسع وبناء هيكل قوي.',
                'price' => 250,
            ],
        ];

        foreach ($coursesData as $courseData) {
            $category = $categories->random();
            $instructor = $instructors->random();

            // 1. Create the base Course
            $course = Course::create([
                'instructor_id' => $instructor->id,
                'category_id' => $category->id,
                'is_published' => true,
                'is_active' => true,
                'publish_date' => Carbon::now(),
            ]);

            // 2. Create the CourseVersion (APPROVED)
            $version = CourseVersion::create([
                'course_id' => $course->id,
                'version_number' => 1,
                'status' => CourseVersion::STATUS_APPROVED,
                'title' => $courseData['title'],
                'description' => $courseData['description'],
                'price' => $courseData['price'],
                'thumbnail' => 'demos/course_thumb_' . $course->id . '.png',
            ]);

            // 3. Update Course with current_version_id
            $course->update([
                'current_version_id' => $version->id,
            ]);

            // 4. Create 2 Folders per Course
            $folders = [
                ['title' => 'مقدمة للأساسيات', 'description' => 'شرح المفاهيم الأساسية للمادة العلمية بطريقة مبسطة.'],
                ['title' => 'المشاريع التطبيقية', 'description' => 'تطبيق عملي خطوة بخطوة على ما تم شرحه لبناء المهارات العملية.'],
            ];

            foreach ($folders as $index => $folderData) {
                CourseFolder::create([
                    'course_version_id' => $version->id,
                    'title' => $folderData['title'],
                    'description' => $folderData['description'],
                    'folder_order' => $index + 1,
                ]);
            }
        }
    }
}
