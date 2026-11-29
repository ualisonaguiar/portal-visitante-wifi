<?php

use App\Http\Controllers\VisitorController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::post('/login', function () {
    abort(501, 'Autenticação ainda não implementada.');
})->name('login');

Route::get('/register', [VisitorController::class, 'create'])
    ->name('register');

Route::post('/register', [VisitorController::class, 'store'])
    ->name('register.store');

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
