<?php

use App\Services\Translation\TranslationScanner;
use Illuminate\Filesystem\Filesystem;
use PHPUnit\Framework\TestCase;

class TranslationScannerTest extends TestCase
{
    public function testExtractsTranslationKeys(): void
    {
        $fs = new Filesystem();
        $base = sys_get_temp_dir().DIRECTORY_SEPARATOR.'scan_test_'.uniqid();
        mkdir($base);
        file_put_contents($base.'/example.blade.php', <<<'BLADE'
<div>{{ __('alpha.beta') }}</div>
<span>{{ __("gamma.delta") }}</span>
BLADE);
        $scanner = new TranslationScanner($fs);
        $keys = $scanner->scan([$base]);
        sort($keys);
        $this->assertSame(['alpha.beta','gamma.delta'], $keys);
    }
}
