<!doctype html>
<html lang="hu">
<head>
    <meta charset="utf-8">
    <title>{{ config('app.name', 'LaravelApp') }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .odd { background-color: lightgrey; }
        .even { background-color: grey; }
    </style>
</head>
<body>
<div class="center">
    @include('layouts.navigation')
    <main>
        @yield('content')
    </main>
    @include('layouts.footer')
</div>
</body>
</html>
