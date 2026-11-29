@extends('layouts.app')

@section('title', 'Reenviar confirmação')
@section('icon', 'bi-envelope-arrow-up')
@section('heading', 'Reenviar confirmação')

@section('description')
Informe o e-mail utilizado no cadastro para receber
um novo link de confirmação.
@endsection

@section('content')

<form action="{{ route('register.resend.store') }}" method="POST" autocomplete="off">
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
        <i class="bi bi-send me-2"></i>Reenviar confirmação
    </button>
</form>

<hr class="my-4">

<div class="text-center">
    <a href="{{ route('home') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Voltar para o início
    </a>
</div>
@endsection
