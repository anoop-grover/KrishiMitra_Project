<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AdvisoryServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        view()->share('projectName', 'KrishiMitra');
    }
}
