<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\ResetPasswordNotification;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'role_id',
        'name',
        'last_name',
        'email',
        'password',
        'slug',
        'image',
        'confirmed',
        'confirmation_code',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'confirmed' => 'boolean',
        ];
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function administrator(): HasOne
    {
        return $this->hasOne(Administrator::class);
    }

    public function teacher(): HasOne
    {
        return $this->hasOne(Teacher::class);
    }

    public function student(): HasOne
    {
        return $this->hasOne(Student::class);
    }

    public function forums(): HasMany
    {
        return $this->hasMany(Forum::class);
    }

    public function forumComments(): HasMany
    {
        return $this->hasMany(ForumComment::class);
    }

    public function activeForums(): HasMany
    {
        return $this->hasMany(Forum::class)
            ->where('active', true)
            ->latest();
    }

    public function activeForumComments(): HasMany
    {
        return $this->hasMany(ForumComment::class)
            ->where('active', true)
            ->latest();
    }

    public function appNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class, 'user_id')
            ->latest();
    }

    public function unreadAppNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class, 'user_id')
            ->whereNull('read_at')
            ->latest();
    }

    public function readAppNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class, 'user_id')
            ->whereNotNull('read_at')
            ->latest();
    }

    public function triggeredAppNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class, 'actor_id')
            ->latest();
    }

    public function unreadNotificationsCount(): int
    {
        return $this->unreadAppNotifications()->count();
    }

    /*
    |--------------------------------------------------------------------------
    | Mensajes privados
    |--------------------------------------------------------------------------
    */

    public function privateConversations(): BelongsToMany
    {
        return $this->belongsToMany(PrivateConversation::class, 'private_conversation_user')
            ->withPivot('last_read_at')
            ->withTimestamps();
    }

    public function sentPrivateMessages(): HasMany
    {
        return $this->hasMany(PrivateMessage::class, 'sender_id');
    }

    public function receivedPrivateMessages(): HasMany
    {
        return $this->hasMany(PrivateMessage::class, 'receiver_id');
    }

    public function blockedUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'private_message_blocks', 'blocker_id', 'blocked_id')
            ->withTimestamps();
    }

    public function blockedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'private_message_blocks', 'blocked_id', 'blocker_id')
            ->withTimestamps();
    }

    public function blocksMade(): HasMany
    {
        return $this->hasMany(PrivateMessageBlock::class, 'blocker_id');
    }

    public function blocksReceived(): HasMany
    {
        return $this->hasMany(PrivateMessageBlock::class, 'blocked_id');
    }

    public function hasBlocked(User $user): bool
    {
        return $this->blockedUsers()
            ->where('users.id', $user->id)
            ->exists();
    }

    public function isBlockedBy(User $user): bool
    {
        return $this->blockedByUsers()
            ->where('users.id', $user->id)
            ->exists();
    }

    public function isAdmin(): bool
    {
        return $this->role?->slug === 'admin';
    }

    public function isTeacher(): bool
    {
        return $this->role?->slug === 'teacher';
    }

    public function isStudent(): bool
    {
        return $this->role?->slug === 'student';
    }

    public function fullName(): string
    {
        return trim($this->name . ' ' . $this->last_name);
    }
}