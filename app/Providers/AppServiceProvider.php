<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\SiteSetting;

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
        if (!app()->environment('local') || request()->isSecure() || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') || (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443)) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Skip global view DB queries for CLI commands and static/storage file-serving routes
        if ($this->app->runningInConsole() || request()->is('storage-file/*', 'images/*', 'storage/*', 'up')) {
            View::share('settings', []);
            View::share('deadlines', collect());
            View::share('organizers', collect());
            return;
        }

        try {
            $settings = SiteSetting::all()->pluck('value', 'key')->toArray();
            View::share('settings', $settings);
        } catch (\Throwable $e) {
            View::share('settings', []);
        }

        try {
            $deadlines = \App\Models\Deadline::where('is_active', true)->orderBy('sort_order')->get();
            View::share('deadlines', $deadlines);
        } catch (\Throwable $e) {
            View::share('deadlines', collect());
        }

        try {
            $organizers = \App\Models\HeroOrganizer::where('is_active', true)->orderBy('sort_order')->get();
            View::share('organizers', $organizers);
        } catch (\Throwable $e) {
            View::share('organizers', collect());
        }
    }
}
