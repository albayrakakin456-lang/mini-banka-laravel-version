@extends('layouts.guest')

@section('title', 'Hoş Geldiniz')

@section('content')
    <section class="welcome-card">
        <span class="eyebrow">Dijital bankacılık</span>
        <h1>Paranızı sade ve güvenli biçimde yönetin.</h1>
        <p>Bakiyenizi görüntüleyin, saniyeler içinde para gönderin ve tüm hesap hareketlerinizi tek yerden takip edin.</p>
        <div class="welcome-actions">
            @auth
                <a class="button button-primary" href="{{ Auth::user()->role === 'admin' ? route('admin.index') : route('panel') }}">Hesabıma Git</a>
            @else
                <a class="button button-primary" href="{{ route('login') }}">Giriş Yap</a>
                <a class="button button-secondary" href="{{ route('register') }}">Hesap Oluştur</a>
            @endauth
        </div>
        <div class="welcome-features">
            <div><strong>Güvenli</strong><span>Laravel Auth ve oturum koruması</span></div>
            <div><strong>Hızlı</strong><span>Kolay para transferi</span></div>
            <div><strong>Şeffaf</strong><span>Detaylı işlem geçmişi</span></div>
        </div>
    </section>
@endsection
