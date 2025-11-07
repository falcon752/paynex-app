<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Database\Schema\Builder;
use Illuminate\Pagination\Paginator;
use App\Models\User;
use App\Observers\UserObserver;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->loadHelpers();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Builder::defaultStringLength(191);
        Paginator::useBootstrapFive();
        User::observe(UserObserver::class);
    }
    private function loadHelpers()
    {
        foreach(glob(app_path('Helpers/*.php')) as $helperFile )
        {
            require_once $helperFile;
        }
    }
}
