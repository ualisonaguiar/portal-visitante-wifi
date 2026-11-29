@extends('layouts.app')

@section('title', 'Confirmação de cadastro')
@section('icon', 'bi-envelope-check')
@section('heading', 'Confirmação de cadastro')

@section('description')
Confirme seu endereço de e-mail para ativar sua conta.
@endsection

@section('content')

@if ($usuario->isConfirmado())

<div class="alert alert-success text-center">
    Seu cadastro já está confirmado.
</div>

@elseif ($usuario->tp_situacao === \App\Models\User::SITUACAO_AGUARDANDO)

<div class="text-center mb-4">
    <p>
        Olá, <strong>{{ $usuario->ds_nome }}</strong>!
    </p>
    <p class="text-secondary">
        Clique no botão abaixo para confirmar seu cadastro
        no Portal de Visitantes.
    </p>

</div>

<form action="{{ $urlConfirmacao }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-primary w-100">
        <i class="bi bi-check-circle me-2"></i>
        Confirmar cadastro
    </button>
</form>

@else

<div class="alert alert-warning text-center">
    Este cadastro não está disponível para confirmação.
</div>

@endif

<hr class="my-4">
<div class="text-center">
    <a href="{{ route('home') }}"
        class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>
        Voltar para o início
    </a>
</div>

@endsection
