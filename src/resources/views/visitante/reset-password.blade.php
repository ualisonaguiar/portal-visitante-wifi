@extends('layouts.app')

@section('title', 'Redefinir senha')
@section('icon', 'bi-shield-lock')
@section('heading', 'Redefinir senha')

@section('description')
Informe e confirme sua nova senha.
@endsection

@section('content')

<form id="formResetPassword"
    action="{{ route('password.update', [
            'usuario' => $usuario,
            'token' => $token
        ]) }}"
    method="POST">

    @csrf

    <!-- Nova senha -->
    <div class="mb-3">

        <label for="senha" class="form-label">
            Nova senha
        </label>

        <div class="input-group has-validation">

            <span class="input-group-text">
                <i class="bi bi-lock"></i>
            </span>

            <input type="password" name="senha" id="senha" class="form-control @error('password') is-invalid @enderror" placeholder="Informe a nova senha" minlength="8" maxlength="72" autocomplete="new-password" required>
            <button type="button"
                class="btn btn-outline-secondary toggle-password"
                data-target="senha"
                aria-label="Exibir senha">

                <i class="bi bi-eye"></i>

            </button>

            @error('password')
            <div class="invalid-feedback">
                {{ $message }}
            </div>
            @enderror

        </div>

        <div class="form-text">
            A senha deve possuir pelo menos 8 caracteres.
        </div>

    </div>

    <!-- Confirmar senha -->
    <div class="mb-4">

        <label for="senha_confirmation" class="form-label">
            Confirmar nova senha
        </label>

        <div class="input-group has-validation">

            <span class="input-group-text">
                <i class="bi bi-lock-fill"></i>
            </span>

            <input type="password" name="senha_confirmation" id="senha_confirmation" class="form-control" placeholder="Confirme a nova senha" minlength="8" maxlength="72" autocomplete="new-password" required>
            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="senha_confirmation" aria-label="Exibir senha">
                <i class="bi bi-eye"></i>
            </button>

            <div class="invalid-feedback">
                As senhas devem ser iguais.
            </div>
        </div>

    </div>

    <button type="submit" class="btn btn-primary w-100">
        <i class="bi bi-check-circle me-2"></i>
        Alterar senha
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
