<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class TradeCoursePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_users_can_visit_the_trade_course_pages(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/trade-courses')
            ->assertInertia(fn (Assert $page) => $page->component('trade-courses/index'));

        $this->get('/trade-courses/create')
            ->assertInertia(fn (Assert $page) => $page->component('trade-courses/create'));
    }
}
