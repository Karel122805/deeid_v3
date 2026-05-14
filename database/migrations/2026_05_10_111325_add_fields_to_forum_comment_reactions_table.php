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
        Schema::table('forum_comment_reactions', function (Blueprint $table) {
            if (!Schema::hasColumn('forum_comment_reactions', 'forum_comment_id')) {
                $table->foreignId('forum_comment_id')
                    ->after('id')
                    ->constrained('forum_comments')
                    ->cascadeOnDelete();
            }

            if (!Schema::hasColumn('forum_comment_reactions', 'user_id')) {
                $table->foreignId('user_id')
                    ->after('forum_comment_id')
                    ->constrained('users')
                    ->cascadeOnDelete();
            }

            if (!Schema::hasColumn('forum_comment_reactions', 'reaction')) {
                $table->enum('reaction', ['like', 'dislike'])
                    ->after('user_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('forum_comment_reactions', function (Blueprint $table) {
            if (Schema::hasColumn('forum_comment_reactions', 'reaction')) {
                $table->dropColumn('reaction');
            }

            if (Schema::hasColumn('forum_comment_reactions', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }

            if (Schema::hasColumn('forum_comment_reactions', 'forum_comment_id')) {
                $table->dropConstrainedForeignId('forum_comment_id');
            }
        });
    }
};