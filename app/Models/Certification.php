<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certification extends Model
{
    protected $fillable = [
        'enrollment_id',
        'cert_number',
        'issue_date',
        'cert_status',
    ];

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
    {
        return $this->belongsTo(Enrollment::class);
    }
}
