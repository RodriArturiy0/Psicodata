<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureRole::class,
            'can.expedientes' => \App\Http\Middleware\EnsureCanAccessExpedientes::class,
            'can.editar.expedientes' => \App\Http\Middleware\EnsureCanEditExpedientes::class,
            'can.registrar.atenciones' => \App\Http\Middleware\EnsureCanRegisterAtenciones::class,
            'can.gestionar.ciclos' => \App\Http\Middleware\EnsureCanManageCiclos::class,
            'can.respaldos' => \App\Http\Middleware\EnsureCanManageBackups::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
