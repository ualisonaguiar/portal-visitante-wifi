<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Illuminate\Support\Facades\URL;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->dontFlash([
            'password',
            'password_confirmation',
            'current_password',
            'codigo',
            'cf-turnstile-response',
        ]);

        $exceptions->render(function (InvalidSignatureException $exception, Request $request) {
            if (!$request->routeIs('register.confirm', 'register.confirm.store')) {
                return null;
            }

            $expirado = URL::hasCorrectSignature($request) && !URL::signatureHasNotExpired($request);

            return response()
                ->view(
                    'errors.confirmacao-invalida',
                    ['expirado' => $expirado,],
                    403
                )
                ->header('Referrer-Policy', 'no-referrer');
        });
    })->create();
