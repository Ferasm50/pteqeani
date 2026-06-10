<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. إضافة lesson_uuid لجدول الدروس وتعبئته
        Schema::table('lessons', function (Blueprint $table) {
            $table->uuid('lesson_uuid')->nullable()->after('id');
        });

        // تعبئة UUID للدروس الموجودة مسبقاً
        DB::table('lessons')->orderBy('id')->chunk(100, function ($lessons) {
            foreach ($lessons as $lesson) {
                DB::table('lessons')->where('id', $lesson->id)->update(['lesson_uuid' => Str::uuid()]);
            }
        });

        // جعل الحقل إلزامي وفريد
        Schema::table('lessons', function (Blueprint $table) {
            $table->uuid('lesson_uuid')->nullable(false)->unique()->change();
        });

        // 2. تحديث جدول التمارين ليعتمد على lesson_uuid بدلاً من lesson_id
        Schema::table('exercises', function (Blueprint $table) {
            // حذف المفتاح الأجنبي والحقل القديم
            $table->dropForeign(['lesson_id']);
            $table->dropColumn('lesson_id');
            
            // إضافة الحقل الجديد
            $table->uuid('lesson_uuid')->after('id');
            $table->boolean('is_active')->default(true)->after('points');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exercises', function (Blueprint $table) {
            $table->dropColumn(['lesson_uuid', 'is_active']);
            $table->foreignId('lesson_id')->nullable()->constrained('lessons')->cascadeOnDelete();
        });

        Schema::table('lessons', function (Blueprint $table) {
            $table->dropUnique(['lesson_uuid']);
            $table->dropColumn('lesson_uuid');
        });
    }
};
