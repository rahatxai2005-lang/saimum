<?php

namespace App\Services\Translation\Drivers;

use App\Services\Translation\Contracts\TranslatorDriver;
use Illuminate\Support\Facades\Http;

/**
 * Example DeepL translation driver skeleton.
 * Not enabled by default. Provide DEEPL_API_KEY in .env and set AUTO_TRANSLATE_DRIVER=deepl
 * This is a minimal illustrative implementation; add error handling, caching, and rate limiting as needed.
 */
class DeepLDriver implements TranslatorDriver
{
    public function translate(string $text, string $sourceLocale, string $targetLocale): string
    {
        $apiKey = env('DEEPL_API_KEY');
        if (!$apiKey) {
            // Fallback gracefully to original text
            return $text;
        }
        try {
            $response = Http::asForm()
                ->withHeaders(['Authorization' => 'DeepL-Auth-Key '.$apiKey])
                ->post('https://api-free.deepl.com/v2/translate', [
                    'text' => $text,
                    'source_lang' => strtoupper($sourceLocale),
                    'target_lang' => strtoupper($targetLocale),
                ]);
            if ($response->successful()) {
                return $response->json('translations.0.text') ?? $text;
            }
        } catch (\Throwable $e) {
            // Swallow exception and fallback
        }
        return $text;
    }
}
