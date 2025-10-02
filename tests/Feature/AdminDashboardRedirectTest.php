<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;

class AdminDashboardRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_admins_are_redirected_to_main_admin_dashboard(): void
    {
        // Test department editor
        $user = User::create([
            'name' => 'Department Editor',
            'email' => 'editor@example.com',
            'phone' => '01700000000',
            'password' => bcrypt('password'),
            'role' => User::ROLE_DEPARTMENT_EDITOR,
            'application_number' => 'SRI-1001',
            'status' => 'active',
        ]);

        // Log in as the user
        $this->actingAs($user);

    // Try to access the admin dashboard
    $response = $this->get(route('admin.dashboard'));

    // Now /admin/dashboard renders the role-specific legacy dashboard directly
    $response->assertStatus(200);
    $response->assertSee('Dashboard');
    }

    public function test_non_admin_user_is_redirected_to_home(): void
    {
        $user = User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'phone' => '01700000004',
            'password' => bcrypt('password'),
            'role' => User::ROLE_APPLICANT,
            'application_number' => 'SRI-1005',
            'status' => 'active',
        ]);

        $response = $this->post('/login', [
            'email' => 'user@example.com',
            'password' => 'password',
        ]);

        $response->assertStatus(302);
        $response->assertRedirect(route('home'));
    }
}