<?php
<<<<<<< HEAD
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
=======

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358

class Trainee extends Model
{
    protected $fillable = [
        'trainee_name',
        'trainee_email',
    ];

<<<<<<< HEAD
    public function setTraineeEmailAttribute($value): void
    {
        $this->attributes['trainee_email'] = mb_strtolower(trim((string) $value));
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }
}
=======
    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }
}
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
