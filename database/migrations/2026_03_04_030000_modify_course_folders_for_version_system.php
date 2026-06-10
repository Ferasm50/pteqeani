<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * تغيير ارتباط المجلدات من course_id إلى course_version_id
     */
    public function up(): void
    {
        Schema::table('course_folders', function (Blueprint $table) {
            // حذف الـ foreign key والعمود القديم
            $table->dropForeign(['course_id']);
            $table->dropColumn('course_id');
        });

        Schema::table('course_folders', function (Blueprint $table) {
            // إضافة العمود الجديد
            $table->foreignId('course_version_id')
                ->after('id')
                ->constrained('course_versions')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('course_folders', function (Blueprint $table) {
            $table->dropForeign(['course_version_id']);
            $table->dropColumn('course_version_id');
        });

        Schema::table('course_folders', function (Blueprint $table) {
            $table->foreignId('course_id')
                ->after('id')
                ->constrained()
                ->cascadeOnDelete();
        });
    }
};
