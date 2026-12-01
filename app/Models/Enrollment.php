<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Enrollment extends Model
{
    protected $fillable = [
        'trainee_id',
        'trade_course_id',
        'assessment_score',
    ];

    protected function casts(): array
    {
        return [
            'assessment_score' => 'decimal:2',
        ];
    }

    public function trainee(): BelongsTo
    {
        return $this->belongsTo(Trainee::class);
    }

    public function tradeCourse(): BelongsTo
    {
        return $this->belongsTo(TradeCourse::class);
    }

    public function certification(): HasOne
    {
        return $this->hasOne(Certification::class);
    }
}
