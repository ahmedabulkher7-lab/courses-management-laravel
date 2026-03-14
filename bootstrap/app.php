<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\Polisman;
use App\Http\Middleware\lang;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [
            __DIR__.'/../routes/web.php',
            __DIR__.'/../routes/admin.php',
        ], 
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
   
    ->withMiddleware(function (Middleware $middleware): void {

        $middleware->alias([ 'Polisman'=> Polisman::class]);
        
        $middleware->append([ 'Polisman'=> Polisman::class]);
        $middleware->web(append: [ 'lang'=> lang::class]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
