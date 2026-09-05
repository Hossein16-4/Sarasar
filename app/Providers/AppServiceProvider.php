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
        View::composer('components.bottom-navigation', function ($view) {
            $view->with('unreadMessagesCount', auth()->user()?->unreadMessagesCount() ?? 0);
        });
    }
}
