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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('rating', 2, 1); // 1.0 - 5.0
            $table->text('comment')->nullable();
            $table->timestamps();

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
        Schema::dropIfExists('reviews');
    }
};
