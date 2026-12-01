<?php

namespace App\Providers;

use App\Models\TradeCourse;
use Illuminate\Support\Facades\DB;

class TradeCourseServices
{
   
    private function cleanString(string $value): string
    {
        return trim(strip_tags($value));
    }
    public function createCourse(array $data): TradeCourse
    {
        return DB::transaction(function () use ($data) {

            $data['course_name'] = $this->cleanString(
                $data['course_name']
            );

            return TradeCourse::create($data);
        });
    }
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
