<?php
<<<<<<< HEAD
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
=======

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358

class Certification extends Model
{
    protected $fillable = [
        'enrollment_id',
        'cert_number',
        'issue_date',
        'cert_status',
    ];

<<<<<<< HEAD
    protected function casts(): array
    {
        return [
            'issue_date' => 'date',
        ];
    }

    public static function determineStatus(float $assessmentScore, float $passingGrade): string
    {
        return $assessmentScore >= $passingGrade ? 'Certified' : 'Needs Retake';
    }

    public static function formatCertificateNumber(): string
    {
        $year = now()->format('Y');
        $sequence = static::whereYear('issue_date', $year)->count() + 1;

        return sprintf('TCS-%s-%04d', $year, $sequence);
    }

    public function enrollment(): BelongsTo
=======
    protected $casts = [
        'issue_date' => 'date',
    ];

    public function enrollment()
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
    {
        return $this->belongsTo(Enrollment::class);
    }
}