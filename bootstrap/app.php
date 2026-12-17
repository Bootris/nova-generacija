<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Session\TokenMismatchException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'setlocale' => \App\Http\Middleware\SetLocale::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Unmatched URLs skip the locale middleware: take the language from /sr/… or /en/… for the 404 page.
        $exceptions->render(function (NotFoundHttpException $e, Request $request) {
            if (in_array($request->segment(1), site_locales(), true)) {
                app()->setLocale($request->segment(1));
            }

            return null;
        });

        // A public form sent with an expired security token (page left open past the
        // session lifetime, or someone logged in to the admin in another tab): instead
        // of a bare "419 Page expired", go back to the form with everything still filled in.
        $exceptions->render(function (HttpException $e, Request $request) {
            if (! $e->getPrevious() instanceof TokenMismatchException || ! $request->routeIs('forms.*') || $request->expectsJson()) {
                return null;
            }

            return back()
                ->withInput($request->except(['_token', 'website']))
                ->with('form_expired', $request->route()->getName());
        });
    })->create();
