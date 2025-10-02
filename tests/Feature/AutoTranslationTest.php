<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Services\Translation\TranslationSynchronizer;
use App\Services\Translation\TranslationScanner;
use App\Services\Translation\JsonTranslationStore;
use App\Services\Translation\Drivers\GoogleTranslateDriver;

class AutoTranslationTest extends TestCase
{
    public function test_auto_translation_works(): void
    {
        // Create instances of the required services
        $files = app('files');
        $scanner = new TranslationScanner($files);
        $store = new JsonTranslationStore($files, resource_path('lang'));
        $driver = new GoogleTranslateDriver();
        $synchronizer = new TranslationSynchronizer($scanner, $store, $driver);
        
        // Test translation from Bengali to English
        $result = $driver->translate('সাইমুম শিল্পীগোষ্ঠী', 'bn', 'en');
        $this->assertNotEmpty($result);
        $this->assertNotEquals('সাইমুম শিল্পীগোষ্ঠী', $result);
        
        // Test that the translation makes sense
        $this->assertStringContainsString('Saimum', $result);
    }
}