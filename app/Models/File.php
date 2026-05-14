<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class File extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'lesson_id',
        'course_id',
        'name',
        'original_name',
        'path',
        'mime_type',
        'extension',
        'size',
        'downloads',
        'active',
    ];

    protected function casts(): array
    {
        return [
            'size' => 'integer',
            'downloads' => 'integer',
            'active' => 'boolean',
        ];
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}