<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Trainee;
use App\Models\TradeCourse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class EnrollmentTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_enrollments(): void
    {
        $this->get('/enrollments')->assertRedirect('/login');
        $this->get('/enrollments/create')->assertRedirect('/login');
    }

    public function test_authenticated_users_can_view_enrollment_form(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/enrollments/create')
            ->assertInertia(fn (Assert $page) => $page
                ->component('enrollments/create')
                ->has('trainees')
                ->has('courses'));
    }

    public function test_authenticated_users_can_create_an_enrollment_with_an_assessment_score(): void
    {
        $this->actingAs(User::factory()->create());
        [$trainee, $course] = $this->makeTraineeAndCourse();

        $this->post('/enrollments', [
            'trainee_id' => $trainee->id,
            'trade_course_id' => $course->id,
            'assessment_score' => 82.5,
        ])->assertRedirect('/enrollments');

        $this->assertDatabaseHas('enrollments', [
            'trainee_id' => $trainee->id,
            'trade_course_id' => $course->id,
            'assessment_score' => 82.5,
        ]);
    }

    public function test_a_trainee_cannot_be_enrolled_in_the_same_course_twice(): void
    {
        $this->actingAs(User::factory()->create());
        [$trainee, $course] = $this->makeTraineeAndCourse();
        Enrollment::create([
            'trainee_id' => $trainee->id,
            'trade_course_id' => $course->id,
            'assessment_score' => 82,
        ]);

        $this->from('/enrollments/create')
            ->post('/enrollments', [
                'trainee_id' => $trainee->id,
                'trade_course_id' => $course->id,
                'assessment_score' => 90,
            ])
            ->assertSessionHasErrors('trade_course_id');
    }

    public function test_assessment_scores_must_be_between_zero_and_one_hundred(): void
    {
        $this->actingAs(User::factory()->create());
        [$trainee, $course] = $this->makeTraineeAndCourse();

        $this->from('/enrollments/create')
            ->post('/enrollments', [
                'trainee_id' => $trainee->id,
                'trade_course_id' => $course->id,
                'assessment_score' => 101,
            ])
            ->assertSessionHasErrors('assessment_score');
    }

    /**
     * @return array{Trainee, TradeCourse}
     */
    private function makeTraineeAndCourse(): array
    {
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

        return [$trainee, $course];
    }
}
