<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Font --}}
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet">

    <style>
        body {
            font-family: 'Instrument Sans', system-ui, sans-serif;
        }
    </style>
</head>
<body class="bg-light d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ url('/') }}">
            {{ config('app.name', 'Laravel') }}
        </a>

        <div class="ms-auto">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-outline-primary">
                    Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-link text-decoration-none me-2">
                    Login
                </a>

                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-primary">
                        Register
                    </a>
                @endif
            @endauth
        </div>
    </div>
</nav>

<main class="flex-fill d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="fw-bold mb-3">
                    {{ __('Welcome to Laravel') }}
                </h1>

                <p class="text-muted mb-4">
                    Laravel has an incredibly rich ecosystem. Start with the official
                    documentation or learn faster with video tutorials.
                </p>

                <div class="d-flex justify-content-center gap-3 flex-wrap">
                    <a href="https://laravel.com/docs" target="_blank" class="btn btn-outline-secondary">
                        📘 Documentation
                    </a>

                    <a href="https://laracasts.com" target="_blank" class="btn btn-outline-secondary">
                        🎥 Laracasts
                    </a>

                    <a href="https://cloud.laravel.com" target="_blank" class="btn btn-dark">
                        🚀 Deploy on Laravel Cloud
                    </a>
                </div>
            </div>
        </div>
    </div>
</main>

<footer class="border-top py-3 bg-white">
    <div class="container text-center text-muted small">
        © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
