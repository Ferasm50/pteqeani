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
       Schema::create('instructor_balance', function (Blueprint $table) {
    $table->id();
    $table->foreignId('instructor_id')
        ->constrained()
        ->cascadeOnDelete()
        ->unique();
    $table->decimal('total_earnings', 10, 2);
    $table->decimal('pending_amount', 10, 2);
    $table->dateTime('last_updated');
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('instructor_balance');
    }
};
