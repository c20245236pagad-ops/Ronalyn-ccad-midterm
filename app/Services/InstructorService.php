<?php

namespace App\Services;

use App\Models\Instructor;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class InstructorService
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

    public function createInstructor(array $data): Instructor
    {
        return DB::transaction(function () use ($data) {
            return Instructor::create($this->cleanData($data));
        });
    }

    public function updateInstructor(int $id, array $data): Instructor
    {
        return DB::transaction(function () use ($id, $data) {
            $instructor = Instructor::findOrFail($id);
            $instructor->update($this->cleanData($data));

            return $instructor;
        });
    }

    public function getAllInstructors(): LengthAwarePaginator
    {
        return Instructor::with('tradeCourses')->latest()->paginate(10);
    }

    public function getInstructor(int $id): Instructor
    {
        return Instructor::with('tradeCourses')->findOrFail($id);
    }

    public function deleteInstructor(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            return Instructor::findOrFail($id)->delete();
        });
    }
}
