<?php

namespace App\Services;

use App\Models\TradeCourse;
use Illuminate\Support\Facades\DB;

class TradeCourseService
{
    public function createTradeCourse(array $data): TradeCourse
    {
        return DB::transaction(function () use ($data) {

            $data['course_name'] = trim(strip_tags($data['course_name']));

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
}
