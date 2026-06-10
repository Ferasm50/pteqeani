<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            [
                'name' => 'تطوير الويب (Web Development)',
                'description' => 'دورات شاملة واحترافية في تطوير تطبيقات الويب باستخدام أحدث التقنيات.',
                'image' => 'demos/category_web.png',
            ],
            [
                'name' => 'الأمن السيبراني (Cybersecurity)',
                'description' => 'أساسيات ومفاهيم الأمن السيبراني وحماية الأنظمة والشبكات من الاختراقات.',
                'image' => 'demos/category_cyber.png',
            ],
            [
                'name' => 'تطوير تطبيقات الجوال',
                'description' => 'تعلم بناء تطبيقات هواتف ذكية مميزة لمنصتي أندرويد و iOS.',
                'image' => 'demos/category_mobile.png',
            ],
            [
                'name' => 'مختبرات الاختراق (Penetration Testing)',
                'description' => 'تطبيقات عملية لاختبار اختراق الأنظمة والشبكات وتحديد الثغرات.',
                'image' => 'demos/category_pentesting.png',
            ],
            [
                'name' => 'هندسة البرمجيات (Software Engineering)',
                'description' => 'دورات متقدمة في هندسة البرمجيات، تصميم النظم، بنية النظم، ومهارات التحليل.',
                'image' => 'demos/category_software.png',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
