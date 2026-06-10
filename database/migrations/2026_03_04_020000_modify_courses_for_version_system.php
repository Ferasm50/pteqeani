<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * تعديل جدول courses ليصبح هوية فقط
     * إزالة أعمدة المحتوى وإضافة current_version_id
     */
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            // إضافة الأعمدة الجديدة أولاً
            $table->foreignId('current_version_id')
                ->nullable()
                ->after('category_id')
                ->constrained('course_versions')
                ->nullOnDelete();

            $table->boolean('is_published')->default(false)->after('publish_date');
        });

        // إزالة الأعمدة التي انتقلت إلى course_versions
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn([
                'title',
                'description',
                'thumbnail',
                'price',
                'status',
                'rejection_reason',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->string('title')->after('category_id');
            $table->text('description')->after('title');
            $table->string('thumbnail')->nullable()->after('description');
            $table->decimal('price', 10, 2)->after('thumbnail');
            $table->string('status', 50)->after('price');
            $table->text('rejection_reason')->nullable()->after('publish_date');
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['current_version_id']);
            $table->dropColumn(['current_version_id', 'is_published']);
        });
    }
};
