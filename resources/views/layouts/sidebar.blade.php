<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />
        <!-- Styles / Scripts -->
        @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    </head>
    <body>

        <nav class="navbar bg-dark navbar-dark">
            <div class="container">
                <a class="navbar-brand" data-bs-toggle="offcanvas" href="#offcanvasExample" role="button" aria-controls="offcanvasExample">
                    <i class="bi bi-list text-white"></i>
                </a>
                <a class="navbar-brand" href="#">Navbar</a>
            </div>
        </nav>

        <div class="offcanvas offcanvas-start bg-primary" tabindex="-1" id="offcanvasExample" aria-labelledby="offcanvasExampleLabel">
            <div class="offcanvas-body px-0 ">
                <ul class="nav nav-pills flex-column mb-sm-auto mb-auto mb-0 align-items-start text-white" id="menu">
                    <li class="nav-item text-white">
                        <a class="nav-link ">
                            <span class="text-muted text-uppercase small">{{ __('Navigation') }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link text-truncate text-white">
                            <i class="fs-4 bi bi-graph-up-arrow"></i>
                            <span class="ms-2" aria-current="page">{{ __('Dashboard') }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('user') }}" class="nav-link text-truncate text-white">
                            <i class="fs-4 bi bi-graph-up-arrow"></i>
                            <span class="ms-2" aria-current="page">{{ __('User') }}</span>
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        <div class="container">
            <div class="row">
                <div class="py-4">
                    @yield('content')
                </div>
            </div>
        </div>
    </body>
</html>
