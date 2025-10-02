<?php

namespace App\Services\Translation;

use Illuminate\Filesystem\Filesystem;

class JsonTranslationStore
{
    public function __construct(protected Filesystem $files, protected string $langPath)
    {
    }

    protected function path(string $locale): string
    {
        return $this->langPath.DIRECTORY_SEPARATOR.$locale.'.json';
    }

    public function load(string $locale): array
    {
        $file = $this->path($locale);
        if (! $this->files->exists($file)) return [];
        $json = json_decode($this->files->get($file), true) ?: [];
        return $json;
    }

    public function save(string $locale, array $data): void
    {
        ksort($data);
        $this->files->put($this->path($locale), json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
    }
}
