<?php

namespace Database\Seeders;

use App\Models\Instructor;
use App\Models\TradeCourse;
use Illuminate\Database\Seeder;

class TradeCourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            [
                'instructor' => 'Maria Santos',
                'course_name' => 'Shielded Metal Arc Welding NC I',
                'training_hours' => 268,
                'passing_grade' => 75,
            ],
            [
                'instructor' => 'Jose Reyes',
                'course_name' => 'Electrical Installation and Maintenance NC II',
                'training_hours' => 402,
                'passing_grade' => 75,
            ],
            [
                'instructor' => 'Ana Cruz',
                'course_name' => 'Automotive Servicing NC I',
                'training_hours' => 320,
                'passing_grade' => 75,
            ],
            [
                'instructor' => 'Roberto Garcia',
                'course_name' => 'Computer Systems Servicing NC II',
                'training_hours' => 280,
                'passing_grade' => 75,
            ],
            [
                'instructor' => 'Liza Mendoza',
                'course_name' => 'Cookery NC II',
                'training_hours' => 316,
                'passing_grade' => 75,
            ],
        ];

        foreach ($courses as $courseData) {
            $instructor = Instructor::firstOrCreate([
                'instructor_name' => $courseData['instructor'],
            ]);

            TradeCourse::updateOrCreate(
                [
                    'instructor_id' => $instructor->id,
                    'course_name' => $courseData['course_name'],
                ],
                [
                    'training_hours' => $courseData['training_hours'],
                    'passing_grade' => $courseData['passing_grade'],
                ],
            );
        }
    }
}
