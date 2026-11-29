<?php

use App\Http\Controllers\AutenticacaoController;
use App\Http\Controllers\VisitorController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecuperacaoSenhaController;

// Autenticação
Route::controller(AutenticacaoController::class)->group(function () {

    Route::get('/', 'index')
        ->block(60, 10)
        ->name('home');

    Route::get('/login', function () {
        return redirect()->route('home');
    });

    Route::post('/login', 'store')
        ->middleware('throttle:20,1,login')
        ->block(60, 10)
        ->name('login');

    // Autenticação em duas etapas
    Route::prefix('mfa')->name('mfa.')->group(function () {

        Route::get('/', 'exibirMfa')
            ->block(60, 10)
            ->name('index');

        Route::post('/confirmar', 'confirmarMfa')
            ->middleware('throttle:10,1,mfa-confirmar')
            ->block(60, 10)
            ->name('confirmar');

        Route::post('/reenviar', 'reenviarMfa')
            ->middleware('throttle:5,1,mfa-reenviar')
            ->block(60, 10)
            ->name('reenviar');
    });

    Route::get('/autenticado', 'autenticado')
        ->middleware('auth')
        ->block(60, 10)
        ->name('visitante.autenticado');

    Route::post('/sair', 'sair')
        ->block(60, 10)
        ->name('logout');
});

// Recuperação de senha
Route::controller(RecuperacaoSenhaController::class)
    ->prefix('senha')
    ->name('password.')
    ->group(function () {
        Route::get('/recuperar', 'create')->name('request');

        Route::post('/recuperar', 'store')
            ->middleware('throttle:5,1')
            ->name('email');

        Route::get('/redefinir/{usuario}/{token}', 'edit')
            ->whereNumber('usuario')
            ->middleware('throttle:10,1')
            ->name('reset');

        Route::post('/redefinir/{usuario}/{token}', 'update')
            ->whereNumber('usuario')
            ->middleware('throttle:5,1')
            ->name('update');
    });

Route::get('/register', [VisitorController::class, 'create'])
    ->name('visitante.register');

Route::post('/register', [VisitorController::class, 'store'])
    ->name('register.store');

# rota externa vindo do e-mail
Route::get('/cadastro/confirmar/{usuario}/{hash}', [VisitorController::class, 'exibirConfirmacao'])
    ->middleware('signed')
    ->name('register.confirm');

Route::post('/cadastro/confirmar/{usuario}/{hash}', [VisitorController::class, 'confirmar'])
    ->middleware(['signed', 'throttle:10,1'])
    ->name('register.confirm.store');

Route::get('/cadastro/reenviar-confirmacao', [VisitorController::class, 'exibirReenvioConfirmacao'])->name('register.resend');

Route::post('/cadastro/reenviar-confirmacao', [VisitorController::class, 'reenviarConfirmacao'])
    ->middleware('throttle:10,1')
    ->name('register.resend.store');


Route::get('/auth/govbr', function () {
    abort(501, 'Integração gov.br ainda não implementada.');
})->name('auth.govbr');

Route::get('/auth/microsoft', function () {
    abort(501, 'Integração Microsoft ainda não implementada.');
})->name('auth.microsoft');
