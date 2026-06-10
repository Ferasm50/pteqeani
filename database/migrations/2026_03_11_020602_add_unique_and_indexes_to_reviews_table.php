<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            // منع التكرار: طالب واحد = تقييم واحد لكل كورس
            $table->unique(['student_id', 'course_id']);

            // indexes للأداء
            $table->index('course_id');
            $table->index('student_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropUnique(['student_id', 'course_id']);
            $table->dropIndex(['course_id']);
            $table->dropIndex(['student_id']);
        });
    }
};
