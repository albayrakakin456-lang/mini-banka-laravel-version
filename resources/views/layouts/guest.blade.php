<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mini Banka') · Mini Banka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="guest-body">
    <main class="guest-shell">
        <a class="brand guest-brand" href="{{ url('/') }}">
            <span class="brand-mark">MB</span>
            <span><strong>Mini Banka</strong><small>Güvenli bankacılık</small></span>
        </a>

        @if(session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif

        @yield('content')

        <p class="guest-footer">Mini Banka · Laravel ile güvenli ve sade bankacılık</p>
    </main>
</body>
</html>
