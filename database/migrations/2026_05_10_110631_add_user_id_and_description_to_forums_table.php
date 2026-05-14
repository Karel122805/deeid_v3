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
        Schema::table('forums', function (Blueprint $table) {
            if (!Schema::hasColumn('forums', 'course_id')) {
                $table->foreignId('course_id')
                    ->nullable()
                    ->constrained('courses')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('forums', 'lesson_id')) {
                $table->foreignId('lesson_id')
                    ->nullable()
                    ->constrained('lessons')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('forums', 'user_id')) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            }

            if (!Schema::hasColumn('forums', 'title')) {
                $table->string('title')->nullable();
            }

            if (!Schema::hasColumn('forums', 'content')) {
                $table->text('content')->nullable();
            }

            if (!Schema::hasColumn('forums', 'slug')) {
                $table->string('slug')->nullable();
            }

            if (!Schema::hasColumn('forums', 'priority')) {
                $table->unsignedInteger('priority')->default(1);
            }

            if (!Schema::hasColumn('forums', 'active')) {
                $table->boolean('active')->default(true);
            }

            if (!Schema::hasColumn('forums', 'deleted_at')) {
                $table->softDeletes();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('forums', function (Blueprint $table) {
            if (Schema::hasColumn('forums', 'deleted_at')) {
                $table->dropSoftDeletes();
            }

            if (Schema::hasColumn('forums', 'active')) {
                $table->dropColumn('active');
            }

            if (Schema::hasColumn('forums', 'priority')) {
                $table->dropColumn('priority');
            }

            if (Schema::hasColumn('forums', 'slug')) {
                $table->dropColumn('slug');
            }

            if (Schema::hasColumn('forums', 'content')) {
                $table->dropColumn('content');
            }

            if (Schema::hasColumn('forums', 'title')) {
                $table->dropColumn('title');
            }

            if (Schema::hasColumn('forums', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }

            if (Schema::hasColumn('forums', 'lesson_id')) {
                $table->dropConstrainedForeignId('lesson_id');
            }

            if (Schema::hasColumn('forums', 'course_id')) {
                $table->dropConstrainedForeignId('course_id');
            }
        });
    }
};