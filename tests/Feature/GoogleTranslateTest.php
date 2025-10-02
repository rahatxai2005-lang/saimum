<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Services\Translation\Drivers\GoogleTranslateDriver;

class GoogleTranslateTest extends TestCase
{
    public function test_google_translate_driver_works(): void
    {
        $driver = new GoogleTranslateDriver();
        
        // Test Bengali to English translation
        $result = $driver->translate('হ্যালো বিশ্ব', 'bn', 'en');
        $this->assertNotEmpty($result);
        $this->assertNotEquals('হ্যালো বিশ্ব', $result);
        
        // Test English to Bengali translation
        $result2 = $driver->translate('Hello World', 'en', 'bn');
        $this->assertNotEmpty($result2);
        $this->assertNotEquals('Hello World', $result2);
        
        // Test same language (should return original)
        $result3 = $driver->translate('Hello World', 'en', 'en');
        $this->assertEquals('Hello World', $result3);
    }
}