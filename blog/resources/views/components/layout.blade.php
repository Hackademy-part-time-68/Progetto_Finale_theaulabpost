<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} {{ config('app.name') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="icon" type="image/png" sizes="32x32" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 70 70'><defs><linearGradient id='grad' x1='0%25' y1='0%25' x2='100%25' y2='100%25'><stop offset='0%25' style='stop-color:%23ffeb3b;stop-opacity:1'/><stop offset='100%25' style='stop-color:%23fbc02d;stop-opacity:1'/></linearGradient></defs><circle cx='35' cy='35' r='33' fill='url(%23grad)'/><text x='35' y='24' font-family='Arial' font-size='8' font-weight='bold' fill='%231a1a1a' text-anchor='middle'>THE</text><text x='35' y='37' font-family='Arial' font-size='13' font-weight='bold' fill='%231a1a1a' text-anchor='middle'>AULAB</text><text x='35' y='48' font-family='Arial' font-size='10' fill='%231a1a1a' text-anchor='middle'>POST</text></svg>">
    <link rel="shortcut icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <link rel="stylesheet" href="{{ asset('CSS/style.css') }}">
    @vite(['resources/css/app.css','resources/js/app.js'])


</head>
<body class="d-flex flex-column min-vh-100">
    <x-anonimo-navbar />
    @if(isset($publishedNotifications) && $publishedNotifications->count())
        <div class="container mt-3">
            <div class="alert alert-success">
                Hai {{ $publishedNotifications->count() }} annuncio/i pubblicato/i!
                <a href="{{ route('account') }}" class="alert-link">Vedi dettagli</a>
            </div>
        </div>
    @endif
    <main class="flex-grow-1">
        {{ $slot }}
    </main>
    <x-footer />
</body>
</html>