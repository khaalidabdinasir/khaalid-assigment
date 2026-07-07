<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="app-shell">
        @include('partials.navbar')

        <main class="app-main">
            <div class="app-container">
                <div class="page-head">
                    <div>
                        <p class="eyebrow">{{ config('app.name') }} inventory</p>
                        <h1>@yield('heading', 'Dashboard')</h1>
                    </div>
                    <div class="page-head-actions">
                        @yield('header-actions')
                    </div>
                </div>

                @include('partials.alerts')

                @yield('content')
            </div>
        </main>

        <footer class="app-footer">
            <p>{{ config('app.name') }} &middot; Inventory &amp; Product Management &middot; Student Project {{ date('Y') }}</p>
        </footer>
    </div>
</body>
</html>
