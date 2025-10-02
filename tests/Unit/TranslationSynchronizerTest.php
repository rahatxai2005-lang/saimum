<?php

use App\Services\Translation\TranslationScanner;
use App\Services\Translation\JsonTranslationStore;
use App\Services\Translation\TranslationSynchronizer;
use App\Services\Translation\Contracts\TranslatorDriver;
use Illuminate\Filesystem\Filesystem;
use PHPUnit\Framework\TestCase;

class FakeDriver implements TranslatorDriver {
    public array $calls = [];
    public function translate(string $text, string $sourceLocale, string $targetLocale): string {
        $this->calls[] = [$text,$sourceLocale,$targetLocale];
        return strtoupper($text).'_'.$targetLocale;
    }
}

class TranslationSynchronizerTest extends TestCase
{
    protected string $tempDir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->tempDir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'lang_store_'.uniqid();
        mkdir($this->tempDir);
    }

    public function testSyncCreatesAndTranslates(): void
    {
        $fs = new Filesystem();
        // Create a fake scan directory with one blade file
        $scanDir = sys_get_temp_dir().DIRECTORY_SEPARATOR.'sync_scan_'.uniqid();
        mkdir($scanDir);
        file_put_contents($scanDir.'/sample.blade.php', "{{ __('demo.key_one') }} {{ __('demo.key_two') }}");

        $scanner = new TranslationScanner($fs);
        $store = new JsonTranslationStore($fs, $this->tempDir);
        $driver = new FakeDriver();
        $sync = new TranslationSynchronizer($scanner, $store, $driver);

        $result = $sync->sync([$scanDir], 'en', ['en','bn'], true);

        $this->assertSame(2, $result['total_keys']);
        $this->assertSame(2, $result['source_created']);
        $this->assertSame(2, $result['translated']);
        $this->assertSame(0, $result['skipped']);

        $en = $store->load('en');
        $bn = $store->load('bn');

        $this->assertArrayHasKey('demo.key_one', $en);
        $this->assertArrayHasKey('demo.key_two', $bn);
        $this->assertStringEndsWith('_bn', $bn['demo.key_one']);
    }
}
