@extends('layouts.app')
@section('title', $expirado ? 'Link expirado' : 'Link inválido')
@section('icon', $expirado ? 'bi-clock-history' : 'bi-shield-exclamation')
@section('heading', $expirado ? 'Link expirado' : 'Link inválido')
@section('description')
@if ($expirado)
O prazo para confirmação do seu cadastro foi encerrado.
@else
Não foi possível validar o link de confirmação.
@endif
@endsection

@section('content')

@if ($expirado)
<div class="alert alert-warning" role="alert">
    <i class="bi bi-clock-history me-2"></i>
    Por segurança, o link de confirmação possui validade de <strong>{{ config('usuario.confirmacao.expiracao') }} {{ config('usuario.confirmacao.metrica') }}</strong>.
</div>

@else

<div class="alert alert-danger" role="alert">
    <i class="bi bi-exclamation-triangle me-2"></i>
    O link de confirmação é inválido ou foi alterado.
</div>

@endif

<p class="text-secondary text-center mb-4">
    Solicite um novo e-mail de confirmação para ativar sua conta.
</p>

<a href="{{ route('register.resend') }}" class="btn btn-primary w-100">
    <i class="bi bi-envelope-arrow-up me-2"></i>
    Reenviar e-mail de confirmação
</a>

<hr class="my-4">

<div class="text-center">
    <a href="{{ route('home') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>
        Voltar para o início
    </a>
</div>

@endsection
