<header class="text-center mb-4">
    <div class="portal-icon mx-auto mb-3">
        <i class="bi @yield('icon', 'bi-wifi')"></i>
    </div>
    <h3 class="fw-bold mb-2">
        @yield('heading', config('app.name'))
    </h3>
    <p class="text-secondary small mb-0">
        @yield('description')
    </p>
</header>
