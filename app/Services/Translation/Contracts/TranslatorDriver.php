<?php

namespace App\Services\Translation\Contracts;

interface TranslatorDriver
{
    /**
     * Translate text from source to target locale.
     */
    public function translate(string $text, string $sourceLocale, string $targetLocale): string;
}
