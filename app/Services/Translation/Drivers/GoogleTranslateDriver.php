<?php

namespace App\Services\Translation\Drivers;

use App\Services\Translation\Contracts\TranslatorDriver;
use Stichoza\GoogleTranslate\GoogleTranslate;
use Illuminate\Support\Facades\Log;

/**
 * Google Translate driver implementation.
 * This driver uses the free Google Translate API.
 */
class GoogleTranslateDriver implements TranslatorDriver
{
    public function translate(string $text, string $sourceLocale, string $targetLocale): string
    {
        // If source and target locales are the same, return the original text
        if ($sourceLocale === $targetLocale) {
            return $text;
        }
        
        try {
            // Create Google Translate instance
            $tr = new GoogleTranslate($targetLocale);
            
            // Set source language if provided
            if ($sourceLocale) {
                $tr->setSource($sourceLocale);
            }
            
            // Translate the text
            $translated = $tr->translate($text);
            
            // Return translated text or original if translation failed
            return $translated ?: $text;
        } catch (\Exception $e) {
            // Log the error and return original text as fallback
            Log::warning('Google Translate failed: ' . $e->getMessage(), [
                'text' => $text,
                'source' => $sourceLocale,
                'target' => $targetLocale,
                'error' => $e->getMessage()
            ]);
            
            // Return original text as fallback
            return $text;
        }
    }
}