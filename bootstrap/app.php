<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\OpenPanelMiddleware;
use App\Services\ExceptionMinimalRenderService;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withEvents(false)
    ->withMiddleware(function (Middleware $middleware) {
        $middleware
            ->web(append: [
                HandleInertiaRequests::class,
                AddLinkHeadersForPreloadedAssets::class,
                OpenPanelMiddleware::class
            ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->renderable(function (\Throwable $e, $request) {
            if ($e instanceof \Illuminate\Auth\AuthenticationException) {
                return redirect()->route('login');
            }

            if (!config('app.debug') && !$e instanceof ValidationException) {
                return (new ExceptionMinimalRenderService())->run($e, $request);
            }

            // if ($e instanceof ValidationException && $request->header('X-Inertia')) {
            //     return response()->json([1,2], 422);
            // }

            return null;
        });
    })
    ->create();
