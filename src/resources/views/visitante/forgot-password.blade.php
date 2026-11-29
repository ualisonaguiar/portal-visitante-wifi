@extends('layouts.app')

@section('title', 'Recuperação de senha')
@section('icon', 'bi-key')
@section('heading', 'Recuperação de senha')

@section('description')
Informe o e-mail utilizado no cadastro para recuperar sua senha.
@endsection

@section('content')
<form action="{{ route('password.email') }}" method="POST" autocomplete="off">
    @csrf

    <div class="mb-3">
        <label for="email" class="form-label">
            E-mail
        </label>

        <div class="input-group has-validation">
            <span class="input-group-text">
                <i class="bi bi-envelope"></i>
            </span>
            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" placeholder="Informe seu e-mail" value="{{ old('email') }}" maxlength="255" required>

            @error('email')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100">
        <i class="bi bi-send me-2"></i>
        Recuperar senha
    </button>
</form>

<hr class="my-4">
<div class="text-center">
    <a href="{{ route('home') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>
        Voltar para o início
    </a>
</div>
@endsection
