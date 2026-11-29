@extends('layouts.app')

@section('title', 'Autenticação concluída')
@section('icon', 'bi-shield-check')
@section('heading', 'Autenticação concluída')

@section('description')
Sua identidade foi verificada com sucesso.
@endsection

@section('content')

<div class="text-center mb-4">
    <i class="bi bi-check-circle-fill text-success"
        style="font-size: 70px;">
    </i>
    <h4 class="mt-3">
        Olá, {{ auth()->user()->ds_nome }}!
    </h4>
    <p class="text-secondary">
        Sua autenticação foi realizada com sucesso.
    </p>
    <div class="alert alert-info">
        Aguardando integração com a controladora Wi-Fi.
    </div>
</div>

<form action="{{ route('logout') }}"
    method="POST">
    @csrf
    <button type="submit"
        class="btn btn-outline-danger w-100">
        <i class="bi bi-box-arrow-right me-2"></i>
        Sair
    </button>
</form>

@endsection
