<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instructor extends Model
{
    protected $fillable = [
        'instructor_name',
    ];

    public function tradeCourses(): HasMany
    {
        return $this->hasMany(TradeCourse::class);
    }
}
