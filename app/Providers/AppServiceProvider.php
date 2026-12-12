<?php

namespace App\Providers;

use App\Filesystem\SupabaseS3Filesystem;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Storage::extend(
            'supabase-s3',
            fn ($app, array $config) => (new SupabaseS3Filesystem)->create($config)
        );
    }
}
