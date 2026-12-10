<?php

namespace App\Providers;

use App\Models\Category;
use App\Services\Cart;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Cart::class, fn ($app) => new Cart($app['session.store']));
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        View::composer('layouts.store', function ($view) {
            $view->with([
                'cartCount' => app(Cart::class)->count(),
                'menuCategories' => collect(cache()->remember('menu_categories', 600, fn () => Category::active()->get(['name', 'slug'])->map->only(['name', 'slug'])->all())),
            ]);
        });
    }
}
