<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trainee extends Model
{
    protected $fillable = [
        'trainee_name',
        'trainee_email',
    ];

    public function setTraineeEmailAttribute($value): void
    {
        $this->attributes['trainee_email'] = mb_strtolower(trim((string) $value));
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }
}
