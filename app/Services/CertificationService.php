<?php

namespace App\Services;

use App\Models\Certification;
use App\Models\Enrollment;
use Illuminate\Support\Facades\DB;

class CertificationService
{
    public function createCertification(array $data): Certification
    {
        return DB::transaction(function () use ($data): Certification {
            $enrollment = Enrollment::with('tradeCourse')->findOrFail($data['enrollment_id']);
            $certification = Certification::firstOrNew([
                'enrollment_id' => $enrollment->id,
            ]);

            $this->applyOutcome($certification, $enrollment);
            $certification->save();

            return $certification;
        });
    }

    public function updateCertification(Certification $certification, array $data): Certification
    {
        return DB::transaction(function () use ($certification, $data): Certification {
            $enrollmentId = $data['enrollment_id'] ?? $certification->enrollment_id;
            $enrollment = Enrollment::with('tradeCourse')->findOrFail($enrollmentId);
            $enrollmentChanged = (int) $certification->enrollment_id !== (int) $enrollment->id;

            if ($enrollmentChanged) {
                $certification->enrollment_id = $enrollment->id;
                $certification->cert_number = null;
                $certification->issue_date = null;
            }

            $this->applyOutcome($certification, $enrollment);
            $certification->save();

            return $certification;
        });
    }

    private function applyOutcome(Certification $certification, Enrollment $enrollment): void
    {
        $status = Certification::determineStatus(
            (float) ($enrollment->assessment_score ?? 0),
            (float) ($enrollment->tradeCourse?->passing_grade ?? 0),
        );

        $certification->cert_status = $status;

        if ($status === 'Certified') {
            $certification->cert_number ??= Certification::formatCertificateNumber();
            $certification->issue_date ??= now()->toDateString();

            return;
        }

        $certification->cert_number = null;
        $certification->issue_date = null;
    }
}
