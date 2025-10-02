<?php

namespace App\Services\Translation;

use App\Services\Translation\Contracts\TranslatorDriver;
use Illuminate\Support\Arr;

class TranslationSynchronizer
{
    public function __construct(
        protected TranslationScanner $scanner,
        protected JsonTranslationStore $store,
        protected TranslatorDriver $driver,
    ) {}

    public function sync(array $scanPaths, string $sourceLocale, array $targetLocales, bool $translateMissing = true): array
    {
        $keys = $this->scanner->scan($scanPaths);
        $source = $this->store->load($sourceLocale);
        $created = 0; $translated = 0; $skipped = 0;

        // Ensure all keys exist in source file (initialize with key tail if absent)
        foreach ($keys as $key) {
            if (!array_key_exists($key, $source)) {
                $source[$key] = $this->inferDefaultValue($key);
                $created++;
            }
        }
        $this->store->save($sourceLocale, $source);

        foreach ($targetLocales as $locale) {
            if ($locale === $sourceLocale) continue;
            $target = $this->store->load($locale);
            foreach ($keys as $key) {
                if (!array_key_exists($key, $target)) {
                    if ($translateMissing) {
                        $target[$key] = $this->driver->translate($source[$key] ?? $key, $sourceLocale, $locale);
                        $translated++;
                    } else {
                        $target[$key] = $source[$key] ?? $key;
                        $skipped++;
                    }
                }
            }
            $this->store->save($locale, $target);
        }

        return [
            'total_keys' => count($keys),
            'source_created' => $created,
            'translated' => $translated,
            'skipped' => $skipped,
        ];
    }

    protected function inferDefaultValue(string $key): string
    {
        $tail = last(explode('.', $key));
        return ucfirst(str_replace(['_', '-'], ' ', $tail));
    }
}
