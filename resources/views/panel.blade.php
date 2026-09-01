@extends('layouts.app')

@section('title', 'Ana Sayfa')

@section('content')
    <div class="page-heading">
        <span class="eyebrow">Genel bakış</span>
        <h1>Merhaba, {{ Auth::user()->name }}</h1>
        <p>Hesabınızın güncel durumunu buradan takip edebilirsiniz.</p>
    </div>

    <section class="dashboard-grid">
        <div class="balance-card">
            <div class="balance-card-top">
                <span>Kullanılabilir bakiye</span>
                <span class="status-pill"><i></i> Aktif hesap</span>
            </div>
            <strong class="balance-amount">{{ number_format((float) Auth::user()->balance, 2, ',', '.') }} <small>TL</small></strong>
            <div class="balance-actions">
                <a class="button button-light" href="{{ route('transfer') }}">Para Gönder</a>
                <a class="button button-ghost-light" href="{{ route('transactions.index') }}">İşlemleri Gör</a>
            </div>
        </div>

        <div class="card account-card">
            <div class="card-header">
                <div><span class="eyebrow">Hesap bilgileri</span><h2>Vadesiz TL hesabı</h2></div>
                <span class="account-badge">TL</span>
            </div>
            <dl class="detail-list">
                <div><dt>IBAN</dt><dd>{{ Auth::user()->iban }}</dd></div>
                <div><dt>Hesap numarası</dt><dd>{{ Auth::user()->account_no }}</dd></div>
            </dl>
        </div>
    </section>

    <section class="card transaction-card">
        <div class="card-header">
            <div><span class="eyebrow">Hesap hareketleri</span><h2>Son işlemler</h2></div>
            <a class="text-link" href="{{ route('transactions.index') }}">Tümünü görüntüle →</a>
        </div>

        @forelse($recentTransactions as $transaction)
            @php($isSent = $transaction->sender_id === Auth::id())
            <div class="transaction-row">
                <span class="transaction-icon {{ $isSent ? 'sent' : 'received' }}">{{ $isSent ? '↗' : '↙' }}</span>
                <div class="transaction-person">
                    <strong>{{ $isSent ? $transaction->receiver->name : $transaction->sender->name }}</strong>
                    <small>{{ $isSent ? 'Gönderilen para' : 'Alınan para' }} · {{ $transaction->created_at->format('d.m.Y H:i') }}</small>
                </div>
                <strong class="transaction-amount {{ $isSent ? 'negative' : 'positive' }}">{{ $isSent ? '−' : '+' }}{{ number_format((float) $transaction->amount, 2, ',', '.') }} TL</strong>
            </div>
        @empty
            <div class="empty-state"><span>↔</span><h3>Henüz işlem bulunmuyor.</h3><p>İlk para transferiniz burada görüntülenecek.</p></div>
        @endforelse
    </section>
@endsection
