@inject('frontendConfig', 'App\Services\FrontendConfigService')

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @routes
        @viteReactRefresh
        @vite(['modules/bs/core/src/resources/js/app.tsx'])
        @inertiaHead
        <script>
            window.__INITIAL_APP_DATA__ = @json($frontendConfig->getInitialData());
        </script>
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
