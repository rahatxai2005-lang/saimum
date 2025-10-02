<?php

namespace App\Services\Translation\Drivers;

use App\Services\Translation\Contracts\TranslatorDriver;

/**
 * Stub driver that returns the original text wrapped (for demo/testing only).
 */
class StubDriver implements TranslatorDriver
{
    public function translate(string $text, string $sourceLocale, string $targetLocale): string
    {
        if ($sourceLocale === $targetLocale) {
            return $text;
        }
        return $text; // Keep same text; real driver would call API.
    }
}
