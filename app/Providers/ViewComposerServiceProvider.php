<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\ServiceCategory;
use App\Models\Page;

class ViewComposerServiceProvider extends ServiceProvider
{
    public function boot()
    {
        view()->composer('partials.navigation', function ($view) {
            $view->with([
                'serviceCategories' => ServiceCategory::whereNull('parent_id')->with('children')->get(),
                'pages' => Page::where('type', 'page')->get()
            ]);
        });
    }
}