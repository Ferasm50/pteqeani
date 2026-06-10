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
        Schema::create('earnings_log', function (Blueprint $table) {
    $table->id();
    $table->foreignId('instructor_id')->constrained()->cascadeOnDelete();
    $table->string('type', 50);
    $table->decimal('amount', 10, 2);
    $table->string('description');
    $table->dateTime('log_date');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('earnings_log');
    }
};
