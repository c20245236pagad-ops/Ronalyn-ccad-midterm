<?php

namespace Tests\Feature;

use App\Models\Certification;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\TradeCourse;
use App\Models\Trainee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class CertificationPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_certification_processing_uses_the_enrollment_outcome(): void
    {
        $this->actingAs(User::factory()->create());

        $trainee = Trainee::create([
            'trainee_name' => 'Test Trainee',
            'trainee_email' => 'trainee@example.test',
        ]);
        $instructor = Instructor::create(['instructor_name' => 'Test Instructor']);
        $course = TradeCourse::create([
            'instructor_id' => $instructor->id,
            'course_name' => 'Test Course',
            'training_hours' => 20,
            'passing_grade' => 75,
        ]);
        $enrollment = Enrollment::create([
            'trainee_id' => $trainee->id,
            'trade_course_id' => $course->id,
            'assessment_score' => 70,
        ]);

        $this->post('/certifications', [
            'enrollment_id' => $enrollment->id,
        ])->assertRedirect('/certifications');

        $certification = Certification::where('enrollment_id', $enrollment->id)->firstOrFail();
        $this->assertSame('Needs Retake', $certification->cert_status);
        $this->assertNull($certification->cert_number);
        $this->assertNull($certification->issue_date);

        $enrollment->update(['assessment_score' => 82]);

        $this->put("/certifications/{$certification->id}", [
            'enrollment_id' => $enrollment->id,
        ])->assertRedirect('/certifications');

        $certification->refresh();
        $this->assertSame('Certified', $certification->cert_status);
        $this->assertNotEmpty($certification->cert_number);
        $this->assertNotNull($certification->issue_date);
    }

    public function test_certification_pages_include_the_fields_their_views_need(): void
    {
        $this->actingAs(User::factory()->create());

        $trainee = Trainee::create([
            'trainee_name' => 'Test Trainee',
            'trainee_email' => 'trainee@example.test',
        ]);
        $instructor = Instructor::create(['instructor_name' => 'Test Instructor']);
        $course = TradeCourse::create([
            'instructor_id' => $instructor->id,
            'course_name' => 'Test Course',
            'training_hours' => 20,
            'passing_grade' => 75,
        ]);
        $enrollment = Enrollment::create([
            'trainee_id' => $trainee->id,
            'trade_course_id' => $course->id,
            'assessment_score' => 82.5,
        ]);

        $this->get('/certifications/create')
            ->assertInertia(fn (Assert $page) => $page
                ->component('certifications/create')
                ->has('enrollments', 1)
                ->where('enrollments.0.id', $enrollment->id)
                ->where('enrollments.0.trainee.trainee_name', 'Test Trainee')
                ->where('enrollments.0.trade_course.course_name', 'Test Course')
                ->where('enrollments.0.trade_course.passing_grade', '75.00'));

        $certification = Certification::create([
            'enrollment_id' => $enrollment->id,
            'cert_number' => 'TCS-2026-0001',
            'cert_status' => 'Certified',
        ]);

        $this->get('/certifications')
            ->assertInertia(fn (Assert $page) => $page
                ->component('certifications/index')
                ->has('certifications.data', 1)
                ->where('certifications.data.0.cert_number', 'TCS-2026-0001')
                ->where('certifications.data.0.enrollment.trainee.trainee_name', 'Test Trainee')
                ->where('certifications.data.0.enrollment.trade_course.course_name', 'Test Course'));

        $this->get("/certifications/{$certification->id}/edit")
            ->assertInertia(fn (Assert $page) => $page
                ->component('certifications/edit')
                ->where('certification.enrollment_id', $enrollment->id)
                ->has('enrollments', 1)
                ->where('enrollments.0.assessment_score', '82.50')
                ->where('enrollments.0.trainee.trainee_name', 'Test Trainee')
                ->where('enrollments.0.trade_course.course_name', 'Test Course'));
    }

    public function test_enrollments_without_assessment_scores_cannot_be_certified(): void
    {
        $this->actingAs(User::factory()->create());

        $trainee = Trainee::create([
            'trainee_name' => 'Pending Trainee',
            'trainee_email' => 'pending@example.test',
        ]);
        $instructor = Instructor::create(['instructor_name' => 'Test Instructor']);
        $course = TradeCourse::create([
            'instructor_id' => $instructor->id,
            'course_name' => 'Test Course',
            'training_hours' => 20,
            'passing_grade' => 75,
        ]);
        $enrollment = Enrollment::create([
            'trainee_id' => $trainee->id,
            'trade_course_id' => $course->id,
        ]);

        $this->get('/certifications/create')
            ->assertInertia(fn (Assert $page) => $page
                ->component('certifications/create')
                ->has('enrollments', 0));

        $this->from('/certifications/create')
            ->post('/certifications', ['enrollment_id' => $enrollment->id])
            ->assertSessionHasErrors('enrollment_id');

        $this->assertDatabaseMissing('certifications', [
            'enrollment_id' => $enrollment->id,
        ]);
    }
}
