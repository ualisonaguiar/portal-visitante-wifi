<?php

use Illuminate\Support\Facades\Route;


// Página inicial
Route::view('/', 'welcome')->name('home');

// Autenticação local
Route::post('/login', function () {
    abort(501, 'Autenticação ainda não implementada.');
})->name('login');

// Cadastro de usuário
Route::get('/register', function () {
    abort(501, 'Cadastro ainda não implementado.');
})->name('register');

// Autenticação gov.br
Route::get('/auth/govbr', function () {
    abort(501, 'Integração gov.br ainda não implementada.');
})->name('auth.govbr');

// Autenticação Microsoft
Route::get('/auth/microsoft', function () {
    abort(501, 'Integração Microsoft ainda não implementada.');
})->name('auth.microsoft');
