<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('instructor_balance', function (Blueprint $table) {
            $table->decimal('available_balance', 10, 2)->default(0)->after('pending_amount');
            $table->decimal('withdrawn_amount', 10, 2)->default(0)->after('available_balance');
        });
    }

    public function down(): void
    {
        Schema::table('instructor_balance', function (Blueprint $table) {
            $table->dropColumn(['available_balance', 'withdrawn_amount']);
        });
    }
};
