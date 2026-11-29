@extends('layouts.app')

@section('title', 'Verificação de segurança')
@section('icon', 'bi-shield-lock')
@section('heading', 'Verificação de segurança')

@section('description')
Informe o código de segurança de 6 dígitos enviado ao seu e-mail.
@endsection

@section('content')

<div id="mfa" data-segundos="{{ $segundos }}" data-reenvio="{{ $reenvio }}" data-sessao="{{ $sessaoRestante }}">
    <!-- Código MFA -->
    <form id="formMfa" action="{{ route('mfa.confirmar') }}" method="POST" autocomplete="off">
        @csrf
        <div class="mb-4">
            <label for="codigo" class="form-label d-block text-center">
                Código de verificação
            </label>

            <input type="text"
                name="codigo"
                id="codigo"
                class="form-control form-control-lg text-center fw-bold @error('codigo') is-invalid @enderror"
                style="letter-spacing: 10px; font-size: 28px;"
                placeholder="000000"
                maxlength="6"
                minlength="6"
                inputmode="numeric"
                pattern="[0-9]{6}"
                autocomplete="one-time-code"
                required
                autofocus>

            @error('codigo')
            <div class="invalid-feedback text-center">
                {{ $message }}
            </div>
            @enderror
        </div>

        <!-- Contador regressivo -->
        <div class="bg-light border rounded-3 text-center p-3 mb-4">
            <div id="mfaStatus" class="text-secondary small mb-2">
                O código expira em
            </div>
            <div class="d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-clock text-primary fs-4"></i>
                <span id="contadorMfa" class="fs-2 fw-bold text-primary">
                    {{ sprintf('%02d:%02d', intdiv($segundos, 60), $segundos % 60) }}
                </span>
            </div>
        </div>

        <button type="submit" id="btnConfirmar" class="btn btn-primary w-100 py-2" @disabled($segundos <=0)>
            <i class="bi bi-check-circle me-2"></i>
            Confirmar
        </button>
    </form>

    <!-- Reenviar código -->
    <form action="{{ route('mfa.reenviar') }}" method="POST" class="text-center mt-3">
        @csrf
        <button type="submit" id="btnReenviar" class="btn btn-link text-decoration-none" @disabled($reenvio> 0)>
            <i class="bi bi-envelope-arrow-up me-1"></i>
            Reenviar código
            <span id="contadorReenvio"></span>
        </button>
    </form>

    <hr class="my-4">

    <!-- Sair -->
    <form action="{{ route('logout') }}" method="POST" class="text-center">
        @csrf
        <button type="submit" class="btn btn-outline-danger px-5">
            <i class="bi bi-box-arrow-right me-2"></i>
            Sair
        </button>
    </form>
</div>

@endsection
