<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CourseFolder;
use App\Models\Lesson;
use Illuminate\Support\Str;

class LessonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $folders = CourseFolder::all();

        foreach ($folders as $folder) {
            // 3 lessons per folder
            for ($i = 1; $i <= 3; $i++) {
                Lesson::create([
                    'folder_id' => $folder->id,
                    'lesson_uuid' => (string) Str::uuid(),
                    'title' => 'الدرس ' . $i . ': ' . $folder->title,
                    'description' => 'شرح تفصيلي للدرس رقم ' . $i . ' الخاص بمجلد ' . $folder->title,
                    'content' => 'محتوى نصي للدرس يمثل المادة العلمية...',
                    'video_path' => 'demos/lesson_dummy_' . rand(1, 5) . '.png', // استخدام صورة بدلا من الفيديو كبيانات تجريبية
                    'status' => 'published',
                    'lesson_order' => $i,
                    'duration' => rand(5, 20),
                    'is_free' => ($i === 1) ? true : false, // First lesson is free
                ]);
            }
        }
    }
}
