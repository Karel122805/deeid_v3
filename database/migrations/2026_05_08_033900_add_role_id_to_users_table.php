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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')
                ->nullable()
                ->after('id')
                ->constrained('roles')
                ->nullOnDelete();

            $table->string('last_name')->nullable()->after('name');
            $table->string('slug')->nullable()->unique()->after('email');
            $table->string('image')->nullable()->after('password');
            $table->boolean('confirmed')->default(true)->after('image');
            $table->string('confirmation_code')->nullable()->after('confirmed');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();

            $table->dropColumn([
                'last_name',
                'slug',
                'image',
                'confirmed',
                'confirmation_code',
            ]);

            $table->dropForeign(['role_id']);
            $table->dropColumn('role_id');
        });
    }
};