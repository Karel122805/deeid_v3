<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Notifications\ResetPasswordNotification;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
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

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'confirmed' => 'boolean',
        ];
    }

    /**
     * Enviar notificación personalizada para restablecer contraseña.
     */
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

    /**
     * Notificaciones que recibe el usuario.
     */
    public function appNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class, 'user_id')
            ->latest();
    }

    /**
     * Notificaciones no leídas del usuario.
     */
    public function unreadAppNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class, 'user_id')
            ->whereNull('read_at')
            ->latest();
    }

    /**
     * Notificaciones leídas del usuario.
     */
    public function readAppNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class, 'user_id')
            ->whereNotNull('read_at')
            ->latest();
    }

    /**
     * Notificaciones causadas por este usuario.
     * Ejemplo: comentó, reaccionó, se inscribió, creó foro.
     */
    public function triggeredAppNotifications(): HasMany
    {
        return $this->hasMany(AppNotification::class, 'actor_id')
            ->latest();
    }

    /**
     * Cantidad de notificaciones no leídas.
     */
    public function unreadNotificationsCount(): int
    {
        return $this->unreadAppNotifications()->count();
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