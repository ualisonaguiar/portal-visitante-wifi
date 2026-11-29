@extends('layouts.app')
@section('title', config('app.name'))
@section('icon', 'bi-wifi')
@section('heading', config('app.name'))

@section('description')
Bem-vindo à rede de visitantes.
<br>
Autentique-se para acessar a internet.
@endsection

@section('content')

<div class="row g-4 align-items-center">

    <!-- Formulário -->
    <div class="col-12 col-md-6">
        <h6 class="fw-semibold mb-3">
            Acesso com e-mail
        </h6>

        <form action="{{ route('login') }}" method="POST" autocomplete="off">
            @csrf
            <!-- E-mail -->
            <div class="mb-3">
                <label for="email" class="form-label fw-medium">
                    E-mail
                </label>
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input type="email" name="email" id="email" class="form-control" placeholder="Informe seu e-mail" value="{{ old('email') }}" autocomplete="username" required>
                </div>
            </div>

            <!-- Senha -->
            <div class="mb-4">
                <label for="senha" class="form-label fw-medium">
                    Senha
                </label>

                <div class="input-group has-validation">
                    <span class="input-group-text bg-white">
                        <i class="bi bi-lock"></i>
                    </span>

                    <input type="password" id="senha" name="senha" class="form-control" placeholder="Digite sua senha" autocomplete="new-password" minlength="8" required>
                    <button type="button" class="btn btn-outline-secondary toggle-password" data-target="senha" aria-label="Mostrar senha" aria-pressed="false">
                        <i class="bi bi-eye"></i>
                    </button>

                    <div class="invalid-feedback">
                        Informe uma senha com pelo menos 8 caracteres.
                    </div>
                </div>
            </div>

            @if ($captchaObrigatorio ?? false)

            <div class="mb-3">
                <div class="cf-turnstile"
                    data-sitekey="{{ config('autenticacao.captcha.site_key') }}"
                    data-action="login"
                    data-theme="auto">
                </div>

                @error('captcha')
                <div class="text-danger small mt-2">
                    {{ $message }}
                </div>
                @enderror

            </div>

            @endif

            <button type="submit" class="btn btn-primary w-100 py-2">
                <i class="bi bi-box-arrow-in-right me-2"></i>
                Conectar
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="{{ route('password.request') }}" class="text-decoration-none small">
                <i class="bi bi-key me-1"></i>
                Esqueci minha senha
            </a>
        </div>

        <div class="text-center mt-3">
            <a href="{{ route('register.resend') }}"
                class="text-decoration-none small">
                <i class="bi bi-envelope-arrow-up me-1"></i>
                Reenviar e-mail de confirmação
            </a>
        </div>
    </div>

    <!-- Autenticação externa -->
    <div class="col-12 col-md-6 portal-auth-external">
        <div class="portal-auth-options">
            <p class="text-secondary small text-center mb-4">
                Outras formas de acesso
            </p>
            <div class="d-grid gap-3">
                @include('partials.auth.govbr')
                @include('partials.auth.microsoft')
            </div>
        </div>
    </div>
</div>
<hr class="my-4">

<!-- Cadastro -->
<div class="text-center">
    <p class="text-secondary small mb-3">
        Ainda não possui uma conta?
    </p>
    <a href="{{ route('visitante.register') }}"
        class="btn btn-outline-primary px-5 py-2">
        <i class="bi bi-person-plus me-2"></i>
        Criar uma conta

    </a>
</div>
@endsection

@if ($captchaObrigatorio ?? false)

@push('scripts')
<script
    src="https://challenges.cloudflare.com/turnstile/v0/api.js"
    async defer>
</script>
@endpush

@endif
