<?php

namespace App\Services;

use App\Models\TradeCourse;
use Illuminate\Support\Facades\DB;

class TradeCourseService
{
    /**
     * Sanitize strings.
     */
    private function cleanString(string $value): string
    {
        return trim(strip_tags($value));
    }

    /**
     * Create a new trade course.
     */
    public function createCourse(array $data): TradeCourse
    {
        return DB::transaction(function () use ($data) {

            $data['course_name'] = $this->cleanString(
                $data['course_name']
            );

            return TradeCourse::create($data);
        });
    }

    /**
     * Update an existing trade course.
     */
    public function updateCourse(
        TradeCourse $course,
        array $data
    ): TradeCourse {

        return DB::transaction(function () use ($course, $data) {

            $data['course_name'] = $this->cleanString(
                $data['course_name']
            );

            $course->update($data);

            return $course->refresh();
        });
    }
}
