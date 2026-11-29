<?php

namespace App\Providers;

use App\Models\Experience;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;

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
        View::composer('layouts.footer', function ($view) {
            $view->with(
                'footerExperiences',
                Experience::query()
                    ->where('published', true)
                    ->select('id', 'title', 'slug')
                    ->latest()
                    ->limit(5)
                    ->get()
            );
        });

        if (request()->server->has('HTTP_X_FORWARDED_HOST') || request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }
    }
}
