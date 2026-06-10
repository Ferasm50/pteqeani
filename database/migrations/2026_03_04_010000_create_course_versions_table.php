<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * إنشاء جدول course_versions
     * كل نسخة تحتوي على المحتوى الكامل (عنوان، وصف، سعر، حالة)
     */
    public function up(): void
    {
        Schema::create('course_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->integer('version_number')->default(1);
            $table->enum('status', ['draft', 'pending_review', 'approved', 'rejected'])->default('draft');
            $table->string('title');
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->string('thumbnail')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            // فهرس مركب لمنع التكرار
            $table->unique(['course_id', 'version_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_versions');
    }
};
