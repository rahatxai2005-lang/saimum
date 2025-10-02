<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_has_modern_design_elements(): void
    {
        $response = $this->get('/login');
        
        $response->assertStatus(200);
        $response->assertSee('bg-blue-600', false); // Check for modern blue header
        $response->assertSee('rounded-lg', false); // Check for rounded corners
        $response->assertSee('shadow', false); // Check for shadow effects
        $response->assertSee('fas fa-user', false); // Check for Font Awesome icons
        $response->assertSee('fas fa-lock', false); // Check for Font Awesome icons
    }

    public function test_admin_login_page_has_proper_structure(): void
    {
        $response = $this->get('/login');
        
        $response->assertStatus(200);
        $response->assertSee(__('auth.login.heading'));
        $response->assertSee(__('auth.login.email'));
        $response->assertSee(__('auth.login.password'));
        $response->assertSee(__('auth.login.button'));
    }
}