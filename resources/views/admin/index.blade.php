@extends('layouts.app')

@section('title', 'Admin Paneli')

@section('content')
    <div class="page-heading admin-heading">
        <div>
            <span class="eyebrow">Yönetim</span>
            <h1>Admin paneli</h1>
            <p>Sistemdeki kullanıcıları ve hesap bilgilerini görüntüleyin.</p>
        </div>
        <div class="admin-identity"><span class="role-badge admin">Admin</span><strong>{{ Auth::user()->name }}</strong></div>
    </div>

    <section class="card table-card">
        <div class="card-header">
            <div><span class="eyebrow">Kullanıcılar</span><h2>Kayıtlı kullanıcılar</h2></div>
            <span class="record-count">{{ $users->count() }} kullanıcı</span>
        </div>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr><th>ID</th><th>Ad Soyad</th><th>E-posta</th><th>IBAN</th><th>Hesap No</th><th class="align-right">Bakiye</th><th>Rol</th></tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>#{{ $user->id }}</td>
                            <td><strong>{{ $user->name }}</strong></td>
                            <td>{{ $user->email }}</td>
                            <td class="nowrap">{{ $user->iban }}</td>
                            <td>{{ $user->account_no }}</td>
                            <td class="align-right nowrap"><strong>{{ number_format((float) $user->balance, 2, ',', '.') }} TL</strong></td>
                            <td><span class="role-badge {{ $user->role === 'admin' ? 'admin' : '' }}">{{ $user->role === 'admin' ? 'Admin' : 'Kullanıcı' }}</span></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
@endsection
