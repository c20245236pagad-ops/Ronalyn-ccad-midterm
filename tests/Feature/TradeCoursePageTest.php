<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TradeCoursePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_users_can_create_a_trade_course(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/trade-courses', [
            'instructor_name' => 'Test Instructor',
            'course_name' => ' <b>Test Course</b> ',
            'training_hours' => 20,
            'passing_grade' => 75,
        ])
            ->assertRedirect('/trade-courses')
            ->assertSessionHas('success', 'Trade course created successfully.');

        $this->assertDatabaseHas('trade_courses', [
            'course_name' => 'Test Course',
            'training_hours' => 20,
            'passing_grade' => 75,
        ]);
    }

    public function test_authenticated_users_can_visit_the_trade_course_pages(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/trade-courses')
            ->assertInertia(fn (Assert $page) => $page->component('trade-courses/index'));

        $this->get('/trade-courses/create')
            ->assertInertia(fn (Assert $page) => $page->component('trade-courses/create'));
    }

    public function test_authenticated_users_can_add_an_instructor_while_creating_a_course(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/trade-courses', [
            'instructor_name' => 'New Instructor',
            'course_name' => 'Electrical Systems',
            'training_hours' => 40,
            'passing_grade' => 80,
        ])
            ->assertRedirect('/trade-courses')
            ->assertSessionHas('success', 'Trade course created successfully.');

        $this->assertDatabaseHas('instructors', [
            'instructor_name' => 'New Instructor',
        ]);

        $this->assertDatabaseHas('trade_courses', [
            'course_name' => 'Electrical Systems',
            'training_hours' => 40,
            'passing_grade' => 80,
        ]);
    }
}
