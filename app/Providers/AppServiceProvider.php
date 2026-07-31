<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Support\DNS1D;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('dns1d', function () {
            return new DNS1D();
        });
    }

    public function boot(): void
    {
        //
    }
}
