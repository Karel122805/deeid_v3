<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('private_conversations', function (Blueprint $table) {
            $table->string('status')->default('pending')->after('last_message_at');
            $table->foreignId('status_changed_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
            $table->timestamp('status_changed_at')->nullable()->after('status_changed_by');
        });
    }

    public function down(): void
    {
        Schema::table('private_conversations', function (Blueprint $table) {
            $table->dropForeign(['status_changed_by']);
            $table->dropColumn([
                'status',
                'status_changed_by',
                'status_changed_at',
            ]);
        });
    }
};