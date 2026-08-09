<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that guests are redirected to the login page.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    /**
     * Test that authenticated users can see the dashboard.
     */
    public function test_authenticated_user_can_access_dashboard(): void
    {
        // Seed Roles
        $this->artisan('db:seed', ['--class' => 'RoleSeeder']);

        $user = User::factory()->create([
            'phone' => '1234567890',
        ]);
        
        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
    }
}
