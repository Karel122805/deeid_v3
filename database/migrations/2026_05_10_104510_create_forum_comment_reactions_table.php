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
        Schema::create('forum_comment_reactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('forum_comment_id')
                ->constrained('forum_comments')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->enum('reaction', ['like', 'dislike']);

            $table->timestamps();

            $table->unique(['forum_comment_id', 'user_id'], 'forum_comment_user_unique');

            $table->index(['forum_comment_id', 'reaction']);
            $table->index(['user_id', 'reaction']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forum_comment_reactions');
    }
};