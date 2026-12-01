<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TradeCourse extends Model
{
    protected $fillable = [
        'instructor_id',
        'course_name',
        'training_hours',
        'passing_grade',
    ];

    protected function casts(): array
    {
        return [
            'training_hours' => 'integer',
            'passing_grade' => 'decimal:2',
        ];
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }
}
