<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Mini Banka') · Mini Banka</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="app-body">
    <div class="app-shell">
        <aside class="sidebar" id="sidebar">
            <a class="brand" href="{{ route('panel') }}" aria-label="Mini Banka ana sayfa">
                <span class="brand-mark">MB</span>
                <span>
                    <strong>Mini Banka</strong>
                    <small>Güvenli bankacılık</small>
                </span>
            </a>

            <div class="sidebar-profile">
                @if(Auth::user()->profile_image)
                    <img class="avatar" src="{{ asset('storage/'.Auth::user()->profile_image) }}" alt="{{ Auth::user()->name }} profil fotoğrafı">
                @else
                    <span class="avatar avatar-fallback" aria-hidden="true">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                @endif
                <div>
                    <strong>{{ Auth::user()->name }}</strong>
                    <small>{{ Auth::user()->email }}</small>
                </div>
            </div>

            <nav class="sidebar-nav" aria-label="Ana menü">
                <a class="nav-link {{ request()->routeIs('panel') ? 'active' : '' }}" href="{{ route('panel') }}">
                    <span aria-hidden="true">⌂</span> Ana Sayfa
                </a>
                <a class="nav-link {{ request()->routeIs('transfer*') ? 'active' : '' }}" href="{{ route('transfer') }}">
                    <span aria-hidden="true">↗</span> Para Gönder
                </a>
                <a class="nav-link {{ request()->routeIs('transactions.*') ? 'active' : '' }}" href="{{ route('transactions.index') }}">
                    <span aria-hidden="true">≡</span> İşlem Geçmişi
                </a>
                <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                    <span aria-hidden="true">●</span> Profil
                </a>
                @if(Auth::user()->role === 'admin')
                    <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.index') }}">
                        <span aria-hidden="true">◇</span> Admin Paneli
                    </a>
                @endif
            </nav>

            <form class="sidebar-logout" action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="nav-link nav-button" type="submit"><span aria-hidden="true">←</span> Çıkış Yap</button>
            </form>
        </aside>

        <main class="main-content">
            <header class="mobile-header">
                <a class="mobile-brand" href="{{ route('panel') }}"><span class="brand-mark">MB</span> Mini Banka</a>
                <button class="menu-button" type="button" data-menu-toggle aria-controls="sidebar" aria-expanded="false">Menü</button>
            </header>

            <div class="content-container">
                @if(session('success'))
                    <div class="alert alert-success" role="status">{{ session('success') }}</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-error" role="alert">{{ session('error') }}</div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
</body>
</html>
