<?php

declare(strict_types=1);

namespace App\Providers;

use App\Policies\ActivityPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Spatie\Activitylog\Models\Activity;
use Illuminate\Support\Facades\URL; // <--- WAJIB TAMBAH INI

final class AppServiceProvider extends ServiceProvider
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
        // MEMAKSA HTTPS
        URL::forceScheme('https');

        // Kebijakan log aktivitas (tetap biarkan jika Anda pakai Spatie Activity Log)
        Gate::policy(Activity::class, ActivityPolicy::class);
    }
}