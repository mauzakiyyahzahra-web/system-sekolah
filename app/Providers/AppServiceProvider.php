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
        View::composer('layout.aplikasi', function ($view): void {
            $user = auth()->user();
            $view->with('headerNotifications', $user?->unreadNotifications()->latest()->limit(5)->get() ?? collect());
            $view->with('unreadNotificationCount', $user?->unreadNotifications()->count() ?? 0);
        });
    }
}
