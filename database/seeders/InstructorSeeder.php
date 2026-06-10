<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Instructor;
use Illuminate\Support\Facades\Hash;

class InstructorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $instructorsData = [
            [
                'full_name' => 'أحمد عبدالله',
                'email' => 'ahmed.instructor@example.com',
                'password' => Hash::make('password'),
                'role' => 'instructor',
                'status' => 'active',
                'bio' => 'خبير في تطوير تطبيقات الويب بخبرة تزيد عن 10 سنوات، عملت مع العديد من الشركات العالمية في بناء أنظمة معقدة.',
            ],
            [
                'full_name' => 'سارة محمد',
                'email' => 'sara.instructor@example.com',
                'password' => Hash::make('password'),
                'role' => 'instructor',
                'status' => 'active',
                'bio' => 'متخصصة في أمن المعلومات والأمن السيبراني، باحثة في مجال اكتشاف الثغرات وتأمين الشبكات.',
            ],
            [
                'full_name' => 'خالد حسن',
                'email' => 'khaled.instructor@example.com',
                'password' => Hash::make('password'),
                'role' => 'instructor',
                'status' => 'active',
                'bio' => 'مطور تطبيقات جوال ذو خبرة واسعة في Flutter و React Native، شغوف بتعليم البرمجة بأبسط الطرق.',
            ]
        ];

        foreach ($instructorsData as $data) {
            $user = User::create([
                'full_name' => $data['full_name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $data['role'],
                'status' => $data['status'],
            ]);

            Instructor::create([
                'user_id' => $user->id,
                'bio' => $data['bio'],
                'is_completed' => true,
            ]);
        }
    }
}
