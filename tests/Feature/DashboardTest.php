<?php

namespace Tests\Feature;

use App\Models\Certification;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Trainee;
use App\Models\TradeCourse;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_login_page()
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_authenticated_users_can_visit_the_dashboard()
    {
        $this->actingAs($user = User::factory()->create());

        $this->get('/dashboard')->assertInertia(fn (Assert $page) => $page
            ->component('dashboard')
            ->has('stats.courses')
            ->has('stats.instructors')
            ->has('stats.trainees')
            ->has('stats.enrollments')
            ->has('stats.certifications')
            ->has('stats.retakes')
            ->has('recentCertifications'));
    }

    public function test_dashboard_recent_outcomes_include_course_and_assessment_score()
    {
        $this->actingAs(User::factory()->create());

        $trainee = Trainee::create([
            'trainee_name' => 'Dashboard Trainee',
            'trainee_email' => 'dashboard@example.test',
        ]);
        $instructor = Instructor::create(['instructor_name' => 'Dashboard Instructor']);
        $course = TradeCourse::create([
            'instructor_id' => $instructor->id,
            'course_name' => 'Dashboard Course',
            'training_hours' => 20,
            'passing_grade' => 75,
        ]);
        $enrollment = Enrollment::create([
            'trainee_id' => $trainee->id,
            'trade_course_id' => $course->id,
            'assessment_score' => 82.5,
        ]);
        Certification::create([
            'enrollment_id' => $enrollment->id,
            'cert_number' => 'TCS-2026-0099',
            'issue_date' => now()->toDateString(),
            'cert_status' => 'Certified',
        ]);

        $this->get('/dashboard')->assertInertia(fn (Assert $page) => $page
            ->where('recentCertifications.0.enrollment.assessment_score', '82.50')
            ->where('recentCertifications.0.enrollment.trade_course.course_name', 'Dashboard Course'));
    }
}
