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
        Schema::create('app_notifications', function (Blueprint $table) {
            $table->id();

            // Usuario que recibe la notificación
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            // Usuario que causó la acción
            // Ejemplo: quien comentó, reaccionó, se inscribió, creó foro, etc.
            $table->foreignId('actor_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // Tipo de notificación
            // Ejemplo: course_enrollment, forum_created, forum_comment, forum_reply, comment_reaction
            $table->string('type')->nullable();

            // Título corto de la notificación
            $table->string('title');

            // Mensaje más completo
            $table->text('message')->nullable();

            // Ruta a donde mandará cuando el usuario dé clic
            $table->string('url')->nullable();

            // Si es null, está sin leer
            // Si tiene fecha, ya fue leída
            $table->timestamp('read_at')->nullable();

            $table->timestamps();

            // Índices para que cargue rápido por usuario y estado
            $table->index(['user_id', 'read_at']);
            $table->index(['user_id', 'created_at']);
            $table->index(['type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_notifications');
    }
};