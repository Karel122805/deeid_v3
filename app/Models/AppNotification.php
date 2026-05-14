<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AppNotification extends Model
{
    protected $fillable = [
        'user_id',
        'actor_id',
        'type',
        'title',
        'message',
        'url',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    /**
     * Usuario que recibe la notificación.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Usuario que causó la acción.
     * Ejemplo: quien comentó, respondió, reaccionó, se inscribió, etc.
     */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    /**
     * Saber si la notificación ya fue leída.
     */
    public function isRead(): bool
    {
        return ! is_null($this->read_at);
    }

    /**
     * Saber si la notificación todavía no fue leída.
     */
    public function isUnread(): bool
    {
        return is_null($this->read_at);
    }

    /**
     * Marcar como leída.
     */
    public function markAsRead(): void
    {
        if (is_null($this->read_at)) {
            $this->update([
                'read_at' => now(),
            ]);
        }
    }

    /**
     * Marcar como no leída.
     */
    public function markAsUnread(): void
    {
        $this->update([
            'read_at' => null,
        ]);
    }
}