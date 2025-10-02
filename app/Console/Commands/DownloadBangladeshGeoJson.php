<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class DownloadBangladeshGeoJson extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bd:download-geojson {--force : Overwrite existing local files if present}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Download Bangladesh geocode JSON files (divisions, districts, upazilas) to public/bd';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $base = public_path('bd');
        if (!is_dir($base)) {
            if (!@mkdir($base, 0775, true) && !is_dir($base)) {
                $this->error("Failed to create directory: {$base}");
                return self::FAILURE;
            }
        }

        $sources = [
            'divisions.json' => 'https://cdn.jsdelivr.net/gh/nuhil/bangladesh-geocode@master/divisions/divisions.json',
            'districts.json' => 'https://cdn.jsdelivr.net/gh/nuhil/bangladesh-geocode@master/districts/districts.json',
            'upazilas.json'  => 'https://cdn.jsdelivr.net/gh/nuhil/bangladesh-geocode@master/upazilas/upazilas.json',
        ];

        $force = (bool) $this->option('force');
        $ok = true;

        foreach ($sources as $file => $url) {
            $dest = $base . DIRECTORY_SEPARATOR . $file;

            if (file_exists($dest) && !$force) {
                $this->line("[skip] {$file} already exists (use --force to overwrite)");
                continue;
            }

            try {
                $this->line("Downloading {$file} …");
                $response = Http::timeout(60)->retry(2, 500)->get($url);
                if (!$response->ok()) {
                    $this->error("Failed to download {$file}: HTTP " . $response->status());
                    $ok = false;
                    continue;
                }
                $body = $response->body();
                if ($body === '' || $body === null) {
                    $this->error("Empty body for {$file}");
                    $ok = false;
                    continue;
                }

                // Basic sanity check: ensure JSON decodes
                json_decode($body, true);
                if (json_last_error() !== JSON_ERROR_NONE) {
                    $this->error("Invalid JSON for {$file}: " . json_last_error_msg());
                    $ok = false;
                    continue;
                }

                if (file_put_contents($dest, $body) === false) {
                    $this->error("Failed to write {$dest}");
                    $ok = false;
                    continue;
                }
                $this->info("Saved {$file} -> public/bd/{$file}");
            } catch (\Throwable $e) {
                $this->error("Exception downloading {$file}: " . $e->getMessage());
                $ok = false;
            }
        }

        return $ok ? self::SUCCESS : self::FAILURE;
    }
}
