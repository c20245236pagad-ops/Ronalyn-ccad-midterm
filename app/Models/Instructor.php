<?php
<<<<<<< HEAD
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
=======

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358

class Instructor extends Model
{
    protected $fillable = [
        'instructor_name',
    ];

<<<<<<< HEAD
    public function tradeCourses(): HasMany
    {
        return $this->hasMany(TradeCourse::class);
    }
}
=======
    public function tradeCourses()
    {
        return $this->hasMany(TradeCourse::class);
    }
}
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
