<?php

namespace App\Services;

use App\Models\Instructor;
use App\Models\TradeCourse;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class TradeCourseService
{
    public function createTradeCourse(array $data): TradeCourse
    {
        return DB::transaction(function () use ($data) {

            $data['course_name'] = trim(strip_tags($data['course_name']));

            if (! empty($data['instructor_name'])) {
                $instructorName = trim(strip_tags($data['instructor_name']));
                $instructor = Instructor::firstOrCreate([
                    'instructor_name' => $instructorName,
                ]);
                $data['instructor_id'] = $instructor->id;
            }

            unset($data['instructor_name']);

            return TradeCourse::create($data);
        });
    }

    public function updateTradeCourse(int $id, array $data): TradeCourse
    {
        return DB::transaction(function () use ($id, $data): TradeCourse {
            $course = TradeCourse::findOrFail($id);

            if (array_key_exists('course_name', $data)) {
                $data['course_name'] = trim(strip_tags($data['course_name']));
            }

            $course->update($data);

            return $course->refresh();
        });
    }

    public function getAllCourses(): LengthAwarePaginator
    {
        return TradeCourse::with([
            'instructor',
            'enrollments.trainee',
        ])
            ->latest()
            ->paginate(10);
    }
}
