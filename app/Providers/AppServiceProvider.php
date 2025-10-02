<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Bind the translator driver based on configuration (reserved for future)
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Load SRI settings from DB (if available) and override config
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                $map = \App\Models\Setting::query()
                    ->whereIn('key', ['sri.prefix','sri.number_min','sri.number_max'])
                    ->pluck('value','key');
                if ($map->isNotEmpty()) {
                    foreach ($map as $k => $v) {
                        // Normalize numerics
                        if (in_array($k, ['sri.number_min','sri.number_max'], true)) {
                            $v = (int) $v;
                        }
                        config([$k => $v]);
                    }
                }
            }
        } catch (\Throwable $e) {
            // Safe to ignore during early boot (e.g., before migrations)
        }
    }
}
