<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\Translation\TranslationSynchronizer;
use App\Services\Translation\TranslationScanner;
use App\Services\Translation\JsonTranslationStore;

class SyncTranslations extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'translate:sync {--source=bn : Source locale} {--targets=en : Target locales, comma separated} {--force : Force translation even if keys exist}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Synchronize translations using auto-translation service';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(TranslationSynchronizer $synchronizer)
    {
        $sourceLocale = $this->option('source');
        $targetLocales = explode(',', $this->option('targets'));
        $force = $this->option('force');
        
        $this->info("Synchronizing translations...");
        $this->info("Source locale: {$sourceLocale}");
        $this->info("Target locales: " . implode(', ', $targetLocales));
        
        // Paths to scan for translation keys
        $scanPaths = [
            resource_path('views'),
            app_path(),
        ];
        
        try {
            $result = $synchronizer->sync(
                $scanPaths,
                $sourceLocale,
                $targetLocales,
                !$force // translateMissing - if force is true, we want to translate even existing keys
            );
            
            $this->info("Translation synchronization completed!");
            $this->info("Total keys found: {$result['total_keys']}");
            $this->info("Translated: {$result['translated']}");
            $this->info("Skipped: {$result['skipped']}");
            
            return Command::SUCCESS;
        } catch (\Exception $e) {
            $this->error("Translation synchronization failed: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}