<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name', 'Inventaris Lab') }}</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
<div class="app-wrapper">
    @include('layouts.partials.sidebar')

    <div id="sidebarBackdrop" class="sidebar-backdrop"></div>

    <div class="app-main">
        @include('layouts.partials.topbar')

        <main class="app-content">
            @include('layouts.partials.alerts')
            @yield('content')
        </main>
    </div>
</div>

@stack('scripts')
</body>
</html>
