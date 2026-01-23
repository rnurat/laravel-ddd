<?php

use App\Shared\Domain\Exceptions\NotFoundException;
use App\Shared\Domain\Exceptions\DomainException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\JsonResponse;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (Throwable $e, $request) {
            if ($request->is('api/*')) {
                $body = [
                    'message' => config('app.debug') ? $e->getMessage() : 'Internal Server Error'
                ];

                if (config('app.debug')) {
                    $body['trace'] = $e->getTrace();
                }

                if ($e instanceof DomainException) {
                    if ($e instanceof NotFoundException) {
                        return new JsonResponse($body, 404);
                    }

                    return new JsonResponse($body, 400);
                }

                return new JsonResponse($body, 500);
            }
        });
    })->create();
