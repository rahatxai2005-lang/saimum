<?php

namespace App\Services\Translation;

use Illuminate\Filesystem\Filesystem;

class TranslationScanner
{
    protected Filesystem $files;
    protected array $patterns = [
        // __('key') pattern
        '/__\(\'(.*?)\'\)/u',
        // __("key") pattern
        '/__\("(.*?)"\)/u',
    ];

    public function __construct(Filesystem $files)
    {
        $this->files = $files;
    }

    public function scan(array $paths): array
    {
        $keys = [];
        foreach ($paths as $path) {
            if (! $this->files->exists($path)) continue;
            $files = $this->files->allFiles($path);
            foreach ($files as $file) {
                $content = $this->files->get($file->getRealPath());
                foreach ($this->patterns as $pattern) {
                    if (preg_match_all($pattern, $content, $matches)) {
                        foreach ($matches[1] as $raw) {
                            $keys[$raw] = true;
                        }
                    }
                }
            }
        }
        ksort($keys);
        return array_keys($keys);
    }
}
