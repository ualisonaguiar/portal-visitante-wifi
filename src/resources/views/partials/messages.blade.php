@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">

    @foreach ((array) session('success') as $message)
    <p class="mb-1">
        {{ $message }}
    </p>
    @endforeach

    <button type="button"
        class="btn-close"
        data-bs-dismiss="alert"
        aria-label="Fechar">
    </button>

</div>
@endif

@if ($errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert">

    <strong>
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        Falha ao realizar o cadastro.
    </strong>

    <ul class="mb-0 mt-2">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>

    <button type="button"
        class="btn-close"
        data-bs-dismiss="alert"
        aria-label="Fechar">
    </button>

</div>
@endif
