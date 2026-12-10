<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstructorPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_users_can_create_an_instructor(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/instructors/create')
            ->assertOk()
            ->assertSee('instructor_name')
            ->assertSee('Enter instructor name...');

        $this->post('/instructors', [
            'instructor_name' => 'Test Instructor',
        ])
            ->assertRedirect('/instructors/create')
            ->assertSessionHas('success', 'Instructor created successfully!');

        $this->assertDatabaseHas('instructors', [
            'instructor_name' => 'Test Instructor',
        ]);
    }
}
