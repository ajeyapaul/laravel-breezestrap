<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name') }}{{ empty($title) ? '' : ' | ' . $title }}</title>

    @vite(['resources/js/app.js', 'resources/css/app.css'])

    @stack('head')
</head>

<body class="bg-light">

    <div class="min-vh-100 d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4">

                    <div class="text-center mb-4">
                        <a href="/">
                            <x-application-logo style="height:48px" class="mb-2" />
                        </a>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-body">
                            {{ $slot }}
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    @stack('scripts')

</body>

</html>
