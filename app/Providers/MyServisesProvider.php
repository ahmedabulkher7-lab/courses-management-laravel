<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\HelperService;

class MyServisesProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // $this->app->bind('Helper',function(){

        //     return new \App\Services\HelperService;

        $this->app->singleton(HelperService::class,function(){

            return new HelperService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
