<?php

namespace Database\Seeders;

use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Trainee;
use App\Models\TradeCourse;
use App\Services\CertificationService;
use Illuminate\Database\Seeder;

class TrainingRecordsSeeder extends Seeder
{
    public function run(CertificationService $certificationService): void
    {
        $records = [
            [
                'trainee_name' => 'Alex Rivera',
                'trainee_email' => 'ALEX.RIVERA@example.com',
                'course_name' => 'Shielded Metal Arc Welding NC I',
                'instructor_name' => 'Maria Santos',
                'assessment_score' => 88,
            ],
            [
                'trainee_name' => 'Jamie Dela Cruz',
                'trainee_email' => 'JAMIE.DELACRUZ@example.com',
                'course_name' => 'Electrical Installation and Maintenance NC II',
                'instructor_name' => 'Jose Reyes',
                'assessment_score' => 68,
            ],
            [
                'trainee_name' => 'Sam Garcia',
                'trainee_email' => 'SAM.GARCIA@example.com',
                'course_name' => 'Automotive Servicing NC I',
                'instructor_name' => 'Ana Cruz',
                'assessment_score' => 79,
            ],
            [
                'trainee_name' => 'Taylor Mendoza',
                'trainee_email' => 'TAYLOR.MENDOZA@example.com',
                'course_name' => 'Computer Systems Servicing NC II',
                'instructor_name' => 'Roberto Garcia',
                'assessment_score' => 72,
            ],
            [
                'trainee_name' => 'Morgan Santos',
                'trainee_email' => 'MORGAN.SANTOS@example.com',
                'course_name' => 'Cookery NC II',
                'instructor_name' => 'Liza Mendoza',
                'assessment_score' => 94,
            ],
        ];

        foreach ($records as $record) {
            $instructor = Instructor::where('instructor_name', $record['instructor_name'])->firstOrFail();
            $course = TradeCourse::where('instructor_id', $instructor->id)
                ->where('course_name', $record['course_name'])
                ->firstOrFail();

            $trainee = Trainee::updateOrCreate(
                ['trainee_email' => strtolower($record['trainee_email'])],
                [
                    'trainee_name' => $record['trainee_name'],
                    'trainee_email' => $record['trainee_email'],
                ],
            );

            $enrollment = Enrollment::updateOrCreate(
                [
                    'trainee_id' => $trainee->id,
                    'trade_course_id' => $course->id,
                ],
                ['assessment_score' => $record['assessment_score']],
            );

            $certificationService->createCertification([
                'enrollment_id' => $enrollment->id,
            ]);
        }
    }
}
