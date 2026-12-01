<?php
<<<<<<< HEAD
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
=======

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358

class TradeCourse extends Model
{
    protected $fillable = [
        'instructor_id',
        'course_name',
        'training_hours',
        'passing_grade',
    ];

<<<<<<< HEAD
    protected function casts(): array
    {
        return [
            'training_hours' => 'integer',
            'passing_grade' => 'decimal:2',
        ];
    }

    public function instructor(): BelongsTo
=======
    public function instructor()
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
    {
        return $this->belongsTo(Instructor::class);
    }

<<<<<<< HEAD
    public function enrollments(): HasMany
=======
    public function enrollments()
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
    {
        return $this->hasMany(Enrollment::class);
    }
}