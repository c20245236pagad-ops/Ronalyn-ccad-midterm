<?php
<<<<<<< HEAD
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
=======

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358

class Enrollment extends Model
{
    protected $fillable = [
        'trainee_id',
        'trade_course_id',
        'assessment_score',
    ];

<<<<<<< HEAD
    protected function casts(): array
    {
        return [
            'assessment_score' => 'decimal:2',
        ];
    }

    public function trainee(): BelongsTo
=======
    public function trainee()
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
    {
        return $this->belongsTo(Trainee::class);
    }

<<<<<<< HEAD
    public function tradeCourse(): BelongsTo
=======
    public function tradeCourse()
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
    {
        return $this->belongsTo(TradeCourse::class);
    }

<<<<<<< HEAD
    public function certification(): HasOne
    {
        return $this->hasOne(Certification::class);
    }
}
=======
    public function certification()
    {
        return $this->hasOne(Certification::class);
    }
}
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
