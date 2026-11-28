<main class="portal-layout">

    <!-- Área esquerda -->
    <section class="portal-hero d-none d-lg-flex">
        <div class="portal-hero-overlay"></div>
    </section>

    <!-- Área direita -->
    <section class="portal-auth-area">
        <div class="portal-auth-wrapper">
            <div class="card portal-card border-0 shadow-sm">
                <div class="card-body p-4 p-xl-5">
                    @include('partials.header')
                    @include('partials.messages')
                    @yield('content')
                </div>
            </div>
            @include('partials.footer')
        </div>
    </section>
</main>
