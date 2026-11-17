<?php

namespace App\Services;

use App\Models\TradeCourse;

class TradeCourseService
{
    public function createTradeCourse(array $data): TradeCourse
    {
        return TradeCourse::create($data);
    }

    public function updateTradeCourse(int $id, array $data): TradeCourse
    {
        $course = TradeCourse::findOrFail($id);
        $course->fill($data);
        $course->save();

        return $course;
    }
}
