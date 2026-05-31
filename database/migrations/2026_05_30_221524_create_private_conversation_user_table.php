<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('private_conversation_user', function (Blueprint $table) {
            $table->id();

            $table->foreignId('private_conversation_id')
                ->constrained('private_conversations')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->timestamp('last_read_at')->nullable();

            $table->timestamps();

            $table->unique(['private_conversation_id', 'user_id'], 'conversation_user_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('private_conversation_user');
    }
};