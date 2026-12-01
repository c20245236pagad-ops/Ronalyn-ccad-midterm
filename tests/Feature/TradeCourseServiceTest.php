<?php

namespace Tests\Feature;

use App\Models\Instructor;
use App\Models\TradeCourse;
use App\Services\TradeCourseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TradeCourseServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_names_are_sanitized_and_partial_updates_are_supported(): void
    {
        $instructor = Instructor::create([
            'instructor_name' => 'Test Instructor',
        ]);
        $service = new TradeCourseService();

        $course = $service->createTradeCourse([
            'instructor_id' => $instructor->id,
            'course_name' => ' <b>Original Course</b> ',
            'training_hours' => 20,
            'passing_grade' => 75,
        ]);

        $this->assertSame('Original Course', $course->course_name);

        $course = $service->updateTradeCourse($course->id, [
            'passing_grade' => 80,
        ]);

        $this->assertSame('Original Course', $course->course_name);
        $this->assertSame('80.00', $course->passing_grade);

        $course = $service->updateTradeCourse($course->id, [
            'course_name' => ' <i>Updated Course</i> ',
        ]);

        $this->assertSame('Updated Course', $course->course_name);
    }
}
