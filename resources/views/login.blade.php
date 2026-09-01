@extends('layouts.guest')

@section('title', 'Giriş Yap')

@section('content')
    <section class="auth-card">
        <div class="page-heading centered-heading">
            <span class="eyebrow">Tekrar hoş geldiniz</span>
            <h1>Hesabınıza giriş yapın</h1>
            <p>Bakiyenizi ve işlemlerinizi güvenle yönetin.</p>
        </div>

        <form class="form-stack" action="{{ route('login.store') }}" method="POST">
        @csrf

            <div class="form-group">
                <label for="email">E-posta adresi</label>
                <input id="email" class="form-input @error('email') input-error @enderror" type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="ornek@email.com" autofocus>
            @error('email')
                    <p class="field-error">{{ $message }}</p>
            @enderror
            </div>

            <div class="form-group">
                <label for="password">Şifre</label>
                <input id="password" class="form-input @error('password') input-error @enderror" type="password" name="password" autocomplete="current-password" placeholder="Şifrenizi girin">
            @error('password')
                    <p class="field-error">{{ $message }}</p>
            @enderror
            </div>

            <button class="button button-primary button-full" type="submit">Giriş Yap</button>
        </form>

        <p class="auth-switch">Henüz hesabınız yok mu? <a href="{{ route('register') }}">Hesap oluşturun</a></p>
    </section>
@endsection
