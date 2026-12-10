<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\Trainee;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class EnrollmentService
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

    public function createEnrollment(array $data): Enrollment
    {
        return DB::transaction(function () use ($data) {
            $data = $this->cleanData($data);

            if (empty($data['trainee_id'])) {
                $trainee = Trainee::firstOrCreate(
                    ['trainee_email' => strtolower($data['trainee_email'])],
                    ['trainee_name' => $data['trainee_name']],
                );
                $data['trainee_id'] = $trainee->id;
            }

            unset($data['trainee_name'], $data['trainee_email']);

            return Enrollment::create($data);
        });
    }

    public function updateEnrollment(int $id, array $data): Enrollment
    {
        return DB::transaction(function () use ($id, $data) {
            $enrollment = Enrollment::findOrFail($id);
            $enrollment->update($this->cleanData($data));

            return $enrollment;
        });
    }

    public function getAllEnrollments(): LengthAwarePaginator
    {
        return Enrollment::with([
            'trainee',
            'tradeCourse',
            'certification',
        ])
            ->latest()
            ->paginate(10);
    }

    public function getEnrollment(int $id): Enrollment
    {
        return Enrollment::with(['trainee', 'tradeCourse'])
            ->findOrFail($id);
    }

    public function deleteEnrollment(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            return Enrollment::findOrFail($id)->delete();
        });
    }
}
