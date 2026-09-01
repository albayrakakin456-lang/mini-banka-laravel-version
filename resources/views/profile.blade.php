@extends('layouts.app')

@section('title', 'Profil')

@section('content')
    <div class="page-heading">
        <span class="eyebrow">Hesap ayarları</span>
        <h1>Profilim</h1>
        <p>Kişisel bilgilerinizi görüntüleyin ve profil fotoğrafınızı güncelleyin.</p>
    </div>

    <div class="profile-layout">
        <section class="card profile-card">
            @if(Auth::user()->profile_image)
                <img class="profile-avatar" src="{{ asset('storage/'.Auth::user()->profile_image) }}" alt="{{ Auth::user()->name }} profil fotoğrafı">
            @else
                <span class="profile-avatar avatar-fallback" aria-hidden="true">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
            @endif
            <h2>{{ Auth::user()->name }}</h2>
            <p>{{ Auth::user()->email }}</p>
            <span class="role-badge">{{ Auth::user()->role === 'admin' ? 'Yönetici' : 'Bireysel Müşteri' }}</span>
        </section>

        <section class="card form-card">
            <div class="card-header">
                <div><span class="eyebrow">Profil fotoğrafı</span><h2>Fotoğrafı güncelle</h2></div>
            </div>

            <form class="form-stack" action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="file-upload" for="profile_image">
                        <span class="file-upload-icon">↑</span>
                        <strong>Yeni bir fotoğraf seçin</strong>
                        <small>JPG, JPEG veya PNG · En fazla 2 MB</small>
                        <input id="profile_image" type="file" name="profile_image" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                    </label>
                    @error('profile_image')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-actions">
                    <button class="button button-primary" type="submit">Fotoğrafı Güncelle</button>
                    <a class="button button-secondary" href="{{ route('panel') }}">Panele Dön</a>
                </div>
            </form>
        </section>
    </div>
@endsection
