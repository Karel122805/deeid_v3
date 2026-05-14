<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Answer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'question_id',
        'answer',
        'is_correct',
        'priority',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'is_correct' => 'boolean',
            'priority' => 'integer',
            'active' => 'boolean',
        ];
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(Result::class);
    }
}