@extends('layouts.app')

@php
$errors = $errors ?? new \Illuminate\Support\ViewErrorBag();

$code = $code ?? $exception->getStatusCode();

$httpErrors = [
400 => [
'title' => 'Solicitação inválida',
'message' => 'Não foi possível processar sua solicitação.',
],
401 => [
'title' => 'Autenticação necessária',
'message' => 'Você precisa se autenticar para acessar este recurso.',
],
// Mantenha os demais códigos aqui.
501 => [
'title' => 'Funcionalidade indisponível',
'message' => 'A operação solicitada não está disponível.',
],
];

$error = $httpErrors[$code] ?? [
'title' => 'Não foi possível concluir a solicitação',
'message' => 'Ocorreu um problema durante o processamento da sua solicitação.',
];
@endphp

@section('title', $error['title'])
@section('icon', 'bi bi-exclamation-triangle')
@section('heading', $error['title'])
@section('description', 'Portal de Visitantes')

@section('content')
<div class="text-center">

    <div class="display-1 fw-bold text-secondary mb-3">
        {{ $code }}
    </div>

    <p class="text-muted mb-4">
        {{ $error['message'] }}
    </p>

    <a href="{{ url('/') }}" class="btn btn-primary w-100">
        <i class="bi bi-house-door me-2"></i>
        Voltar à página inicial
    </a>

</div>
@endsection
