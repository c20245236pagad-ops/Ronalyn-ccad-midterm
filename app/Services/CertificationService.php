<<<<<<< HEAD
=======

>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
<?php

namespace App\Services;

use App\Models\Certification;
<<<<<<< HEAD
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
=======
use Illuminate\Support\Facades\DB;

class CertificationService
{
    private function cleanData(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = trim(strip_tags($value));
            }
        }

        return $data;
    }

    public function createCertification(array $data): Certification
    {
        return DB::transaction(function () use ($data) {
            return Certification::create($this->cleanData($data));
        });
    }

    public function updateCertification($id, array $data): Certification
    {
        return DB::transaction(function () use ($id, $data) {
            $certification = Certification::findOrFail($id);
            $certification->update($this->cleanData($data));

            return $certification;
        });
    }

    public function getAllCertifications()
    {
        return Certification::with('enrollment')
            ->latest()
            ->paginate(10);
    }

    public function getCertification($id): Certification
    {
        return Certification::with('enrollment')
            ->findOrFail($id);
    }

    public function deleteCertification($id): bool
    {
        return DB::transaction(function () use ($id) {
            return Certification::findOrFail($id)->delete();
        });
>>>>>>> d5fdcb7cfff20b9ec5855b8bcd9bcf7872ba4358
    }
}
