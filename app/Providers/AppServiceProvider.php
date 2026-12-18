<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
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
        // Canonical URLs are always built from the production host + route path,
        // so /public/..., trailing-slash or query-string variants never canonicalise to themselves.
        View::composer('*', function ($view) {
            $path = request()->path();
            $view->with('canonicalUrl', rtrim(config('app.canonical_url'), '/') . ($path === '/' ? '' : '/' . $path));
        });
    }
}
