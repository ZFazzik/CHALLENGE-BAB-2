<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Aplikasi Laravel') | Belajar Laravel</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
    <style>

    body,
    .card,
    .navbar,
    footer {

        transition: all .3s ease;

    }

</style>
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold text-danger" href="{{ url('/') }}">
                🔴 Belajar Laravel
            </a>

            <button class="navbar-toggler"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
    <a class="nav-link" href="{{ route('home') }}">
        Beranda
    </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('tentang') }}">
                Tentang
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('portofolio') }}">
                Portofolio
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('blog') }}">
                Blog
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('kontak') }}">
                Kontak
            </a>
        </li>
        <li class="nav-item ms-2">

            <button
                class="btn btn-outline-light btn-sm"
                id="themeToggle">

                🌙 Dark Mode

            </button>

        </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-4 flex-grow-1">
        @yield('content')
    </main>

   <footer class="bg-dark text-light py-4 mt-auto">
    <div class="container text-center">
        <p class="mb-0">
            © {{ date('Y') }} Belajar Laravel
        </p>
    </div>
</footer>

@push('scripts')
<script>

document.addEventListener('DOMContentLoaded', () => {

    const html = document.documentElement;
    const button = document.getElementById('themeToggle');

    const savedTheme = localStorage.getItem('theme') || 'light';

    html.setAttribute('data-bs-theme', savedTheme);

    updateButton(savedTheme);

    button.addEventListener('click', () => {

        const currentTheme =
            html.getAttribute('data-bs-theme');

        const newTheme =
            currentTheme === 'dark'
            ? 'light'
            : 'dark';

        html.setAttribute('data-bs-theme', newTheme);

        localStorage.setItem('theme', newTheme);

        updateButton(newTheme);

    });

    function updateButton(theme) {

        button.innerHTML =
            theme === 'dark'
            ? '☀️ Light Mode'
            : '🌙 Dark Mode';

    }

});

</script>

@stack('scripts')

</body>
</html>
