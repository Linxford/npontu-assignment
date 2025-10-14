<?php

// app/Providers/AppServiceProvider.php
// Register the service

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(\App\Services\ActivityService::class);
    }

    public function boot(): void
    {
        // Use Bootstrap for pagination styling
        Paginator::useBootstrap();
    }
}
