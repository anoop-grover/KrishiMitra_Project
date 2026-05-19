<?php

namespace App\Providers;

use App\Models\Alert;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class ViewServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            $view->with('unreadAlertCount', class_exists(Alert::class) ? Alert::where('is_read', false)->count() : 0);
        });
    }
}
