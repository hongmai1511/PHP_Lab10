<?php

namespace App\Providers;

use App\Models\Brand;
use App\Models\CategoryProduct;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as BladeView;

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
        View::composer('layouts.elements.sidebar', function (BladeView $view): void {
            $view->with('visibleCategories', CategoryProduct::visible()->latest('category_id')->get());
            $view->with('visibleBrands', Brand::visible()->latest('brand_id')->get());
        });
    }
}
