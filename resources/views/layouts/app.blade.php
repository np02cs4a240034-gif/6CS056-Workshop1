<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Northstar Institute')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="site-shell">
        <x-navbar />
        <main class="page-container">
            @if (session('success'))
                <p class="notice notice--success" role="status">{{ session('success') }}</p>
            @endif

            @yield('content')
        </main>
        <footer class="site-footer">
            <span>Northstar Institute</span>
            <span>Learning with direction.</span>
        </footer>
    </div>
    @yield('scripts')
</body>
</html>
