<?php

namespace App\Providers;

use App\Services\MenuService;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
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
        Paginator::useTailwind();

        View::composer('layouts.admin', function ($view): void {
            $view->with('sidebarMenuCategories', app(MenuService::class)->getSidebarMenu(auth()->user()));
        });
    }
}
