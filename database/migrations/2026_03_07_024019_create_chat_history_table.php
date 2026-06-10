<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Neuron AI SQLChatHistory table.
     * Schema matches neuron-core/neuron-ai SQLChatHistory exactly.
     */
    public function up(): void
    {
        Schema::create('chat_history', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('thread_id', 191)->unique(); // 191 = max chars for MySQL utf8mb4 index
            $table->longText('messages');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chat_history');
    }
};
