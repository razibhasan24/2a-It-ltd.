<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Supplier;
use App\Models\Product;

class ViewComposerServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Share suppliers with purchase create/edit views
        View::composer(['purchases.create', 'purchases.edit'], function ($view) {
            $view->with('suppliers', Supplier::where('status', 'Active')->get());
        });
        
        // Share products with purchase create/edit views
        View::composer(['purchases.create', 'purchases.edit'], function ($view) {
            $view->with('products', Product::where('stock', '>', 0)->get());
        });
        
        // Share categories and brands with product views
        View::composer(['products.index', 'products.create', 'products.edit'], function ($view) {
            $categories = Product::distinct()->pluck('category');
            $brands = Product::distinct()->pluck('brand');
            $view->with(compact('categories', 'brands'));
        });
    }
}