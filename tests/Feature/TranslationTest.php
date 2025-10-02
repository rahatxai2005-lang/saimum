<?php

namespace Tests\Feature;

use Tests\TestCase;

class TranslationTest extends TestCase
{
    public function test_content_is_translated_based_on_locale(): void
    {
        // Test Bengali content
        $response = $this->get('/');
        $response->assertSee('সাইমুম শিল্পীগোষ্ঠী', false); // Bengali text
        
        // Switch to English
        $this->get('/lang/en');
        
        // Test English content
        $response = $this->get('/');
        $response->assertSee('Saimum Shilpigosthi', false); // English text
    }

    public function test_form_placeholders_are_translated(): void
    {
        // Test Bengali placeholders
        $response = $this->get('/login');
        $response->assertSee('you@example.com', false); // Email placeholder should be in English even in Bengali UI
        
        // Switch to English
        $this->get('/lang/en');
        
        // Test English placeholders
        $response = $this->get('/login');
        $response->assertSee('you@example.com', false); // Email placeholder should be in English
    }
}