<?php

namespace App\Services;

use App\Models\Certification;
use App\Models\Enrollment;

class CertificationService
{
    public function createCertification(array $data): Certification
    {
        $enrollment = Enrollment::with('tradeCourse')->findOrFail($data['enrollment_id']);
        $tradeCourse = $enrollment->tradeCourse;
        $assessmentScore = (float) ($enrollment->assessment_score ?? 0);
        $passingGrade = (float) ($tradeCourse?->passing_grade ?? 0);
        $status = Certification::determineStatus($assessmentScore, $passingGrade);
        $certification = Certification::firstOrNew([
            'enrollment_id' => $enrollment->id,
        ]);

        $certification->cert_status = $status;

        if ($status === 'Certified') {
            $certification->cert_number ??= Certification::formatCertificateNumber();
            $certification->issue_date ??= now()->toDateString();
        } else {
            $certification->cert_number = null;
            $certification->issue_date = null;
        }

        $certification->save();

        return $certification;
    }

    public function updateCertification(Certification $certification, array $data): Certification
    {
        $certification->fill($data);

        if (isset($data['enrollment_id'])) {
            $enrollment = Enrollment::with('tradeCourse')->findOrFail($data['enrollment_id']);
            $tradeCourse = $enrollment->tradeCourse;
            $assessmentScore = (float) ($enrollment->assessment_score ?? 0);
            $passingGrade = (float) ($tradeCourse?->passing_grade ?? 0);

            $certification->cert_status = Certification::determineStatus($assessmentScore, $passingGrade);
            $certification->cert_number = $certification->cert_status === 'Certified'
                ? ($certification->cert_number ?: Certification::formatCertificateNumber())
                : null;
        }

        $certification->save();
        

        return $certification;
    }
}
