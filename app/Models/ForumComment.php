<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ForumComment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'forum_id',
        'user_id',
        'parent_id',
        'content',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }

    public function forum(): BelongsTo
    {
        return $this->belongsTo(Forum::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ForumComment::class, 'parent_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(ForumComment::class, 'parent_id')
            ->with([
                'user.role',
                'reactions',
            ])
            ->latest();
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(ForumCommentReaction::class, 'forum_comment_id');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(ForumCommentReaction::class, 'forum_comment_id')
            ->where('type', 'like');
    }

    public function dislikes(): HasMany
    {
        return $this->hasMany(ForumCommentReaction::class, 'forum_comment_id')
            ->where('type', 'dislike');
    }
}