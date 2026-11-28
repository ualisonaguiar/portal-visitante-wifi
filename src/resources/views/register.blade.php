@extends('layouts.app')

@section('title', 'Cadastro de usuário')
@section('icon', 'bi-person-plus')
@section('heading', 'Criar uma conta')

@section('description')
Preencha os dados abaixo para realizar seu cadastro.
@endsection

@section('content')

<form id="formRegister"
    action="{{ route('register.store') }}"
    method="POST"
    autocomplete="off"
    novalidate>

    @csrf

    <!-- Nome completo -->
    <div class="mb-3">
        <label for="nome" class="form-label fw-medium">
            Nome completo
        </label>

        <input type="text"
            id="nome" name="nome" class="form-control" placeholder="Digite seu nome completo" required>
        <div class="invalid-feedback">
            Informe seu nome completo.
        </div>
    </div>

    <div class="row">

        <!-- Tipo de documento -->
        <div class="col-12 col-md-5 mb-3">
            <label for="tipo_documento" class="form-label fw-medium">
                Tipo de documento
            </label>

            <select id="tipo_documento" name="tipo_documento" class="form-select" required>
                <option value="">Selecione</option>
                <option value="rg">RG</option>
                <option value="cpf">CPF</option>
                <option value="passaporte">Passaporte</option>
            </select>

            <div class="invalid-feedback">
                Selecione o tipo de documento.
            </div>
        </div>

        <!-- Número do documento -->
        <div class="col-12 col-md-7 mb-3">
            <label for="documento" id="labelDocumento"
                class="form-label fw-medium">
                Número do documento
            </label>

            <input type="text" id="documento" name="documento" class="form-control" placeholder="Selecione o documento" autocomplete="off" required>
            <div id="feedbackDocumento" class="invalid-feedback">
                Informe um documento válido.
            </div>
        </div>

    </div>

    <!-- E-mail -->
    <div class="mb-3">
        <label for="email" class="form-label fw-medium">
            E-mail
        </label>

        <div class="input-group has-validation">
            <span class="input-group-text bg-white">
                <i class="bi bi-envelope"></i>
            </span>
            <input type="email" id="email" name="email" class="form-control" placeholder="Digite seu e-mail" autocomplete="off" required>
            <div class="invalid-feedback">
                Informe um e-mail válido.
            </div>
        </div>
    </div>

    <!-- Senha -->
    <div class="mb-3">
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

    <!-- Confirmar senha -->
    <div class="mb-4">
        <label for="senha_confirmation" class="form-label fw-medium">
            Confirmar senha
        </label>

        <div class="input-group has-validation">
            <span class="input-group-text bg-white">
                <i class="bi bi-lock"></i>
            </span>

            <input type="password" id="senha_confirmation" name="senha_confirmation" class="form-control" placeholder="Confirme sua senha" autocomplete="new-password" required>
            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="senha_confirmation" aria-label="Mostrar senha" aria-pressed="false">
                <i class="bi bi-eye"></i>
            </button>

            <div class="invalid-feedback">
                As senhas devem ser iguais.
            </div>
        </div>
    </div>

    <!-- Botão cadastrar -->
    <button type="submit" class="btn btn-primary w-100">
        <i class="bi bi-person-check me-2"></i>
        Realizar cadastro
    </button>

</form>

<hr class="my-4">

<!-- Voltar -->
<div class="text-center">
    <a href="{{ route('home') }}"
        class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-2"></i>
        Voltar

    </a>
</div>

@endsection
