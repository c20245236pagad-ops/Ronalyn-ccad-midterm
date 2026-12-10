<?php

namespace App\Services;

use App\Models\Trainee;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TraineeService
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

    public function createTrainee(array $data): Trainee
    {
        return DB::transaction(function () use ($data) {
            return Trainee::create($this->cleanData($data));
        });
    }

    public function updateTrainee(int $id, array $data): Trainee
    {
        return DB::transaction(function () use ($id, $data) {
            $trainee = Trainee::findOrFail($id);
            $trainee->update($this->cleanData($data));

            return $trainee;
        });
    }

    public function getAllTrainees(): LengthAwarePaginator
    {
        return Trainee::with([
            'enrollments.tradeCourse',
            'enrollments.certification',
        ])->latest()->paginate(10);
    }

    public function getTrainee(int $id): Trainee
    {
        return Trainee::with([
            'enrollments.tradeCourse',
            'enrollments.certification',
        ])->findOrFail($id);
    }

    public function deleteTrainee(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            return Trainee::findOrFail($id)->delete();
        });
    }
}
