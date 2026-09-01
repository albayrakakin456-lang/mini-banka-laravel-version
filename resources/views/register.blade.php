@extends('layouts.guest')

@section('title', 'Kayıt Ol')

@section('content')
    <section class="auth-card">
        <div class="page-heading centered-heading">
            <span class="eyebrow">Yeni hesap</span>
            <h1>Bankacılığa başlayın</h1>
            <p>IBAN ve hesap numaranız kayıt sonrası otomatik oluşturulur.</p>
        </div>

        <form class="form-stack" action="{{ route('register.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Ad soyad</label>
                <input id="name" class="form-input @error('name') input-error @enderror" type="text" name="name" value="{{ old('name') }}" autocomplete="name" placeholder="Adınız Soyadınız" autofocus>
                @error('name')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">E-posta adresi</label>
                <input id="email" class="form-input @error('email') input-error @enderror" type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="ornek@email.com">
                @error('email')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Şifre</label>
                <input id="password" class="form-input @error('password') input-error @enderror" type="password" name="password" autocomplete="new-password" placeholder="En az 6 karakter">
                @error('password')
                    <p class="field-error">{{ $message }}</p>
                @enderror
                <small class="form-hint">Şifreniz en az 6 karakter olmalıdır.</small>
            </div>

            <button class="button button-primary button-full" type="submit">Hesap Oluştur</button>
        </form>

        <p class="auth-switch">Zaten hesabınız var mı? <a href="{{ route('login') }}">Giriş yapın</a></p>
    </section>
@endsection
