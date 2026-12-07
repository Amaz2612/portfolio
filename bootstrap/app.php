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
        // Niet ingelogd op een beveiligde pagina? Dan naar het admin-loginformulier.
        $middleware->redirectGuestsTo(fn () => route('admin.login'));
        // Al ingelogd en toch naar de loginpagina? Dan direct naar het beheer.
        $middleware->redirectUsersTo(fn () => route('admin.projects.index'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
