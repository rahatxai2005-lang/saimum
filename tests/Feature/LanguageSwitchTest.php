<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LanguageSwitchTest extends TestCase
{
    public function test_language_switch_persists_across_requests(): void
    {
        // Start with default language (Bengali)
        $response = $this->get('/');
        $response->assertSee('সাইমুম শিল্পীগোষ্ঠী', false); // Bengali text
        
        // Switch to English
        $response = $this->get('/lang/en');
        $response->assertStatus(302); // Redirect response
        
        // Follow the redirect and check that English is now active
        $response = $this->get('/');
        $response->assertSee('Saimum Shilpigosthi', false); // English text
        
        // Make another request to ensure language persists
        $response = $this->get('/');
        $response->assertSee('Saimum Shilpigosthi', false); // Should still be English
    }

    public function test_language_switch_to_bengali(): void
    {
        // Start with English
        $this->get('/lang/en');
        
        // Switch to Bengali
        $response = $this->get('/lang/bn');
        $response->assertStatus(302); // Redirect response
        
        // Check that Bengali is now active by making a new request
        $response = $this->get('/');
        $response->assertSee('সাইমুম শিল্পীগোষ্ঠী', false); // Bengali text
        
        // Make another request to ensure language persists
        $response = $this->get('/');
        $response->assertSee('সাইমুম শিল্পীগোষ্ঠী', false); // Should still be Bengali
    }

    public function test_invalid_language_redirects_with_error(): void
    {
        $response = $this->get('/lang/invalid');
        $response->assertStatus(302); // Redirect response
        $response->assertSessionHasErrors(['locale']);
    }
}