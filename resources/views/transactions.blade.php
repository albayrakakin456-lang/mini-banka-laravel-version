@extends('layouts.app')

@section('title', 'İşlem Geçmişi')

@section('content')
    <div class="page-heading">
        <span class="eyebrow">Hesap hareketleri</span>
        <h1>İşlem geçmişi</h1>
        <p>Gönderdiğiniz ve aldığınız tüm para transferlerini inceleyin.</p>
    </div>

    <section class="card filter-card">
        <form class="filter-form" action="{{ route('transactions.index') }}" method="GET">
            <div class="form-group">
                <label for="start_date">Başlangıç tarihi</label>
                <input id="start_date" class="form-input @error('start_date') input-error @enderror" type="date" name="start_date" value="{{ request('start_date') }}">
                @error('start_date')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <div class="form-group">
                <label for="end_date">Bitiş tarihi</label>
                <input id="end_date" class="form-input @error('end_date') input-error @enderror" type="date" name="end_date" value="{{ request('end_date') }}">
                @error('end_date')<p class="field-error">{{ $message }}</p>@enderror
            </div>
            <button class="button button-primary" type="submit">Filtrele</button>
            @if(request()->filled('start_date') || request()->filled('end_date'))
                <a class="button button-secondary" href="{{ route('transactions.index') }}">Temizle</a>
            @endif
        </form>
    </section>

    <section class="card table-card">
        <div class="card-header">
            <div><span class="eyebrow">Kayıtlar</span><h2>Tüm işlemler</h2></div>
            <span class="record-count">{{ $transactions->count() }} işlem</span>
        </div>

        @if($transactions->isEmpty())
            <div class="empty-state"><span>↔</span><h3>Henüz işlem bulunmuyor.</h3><p>Seçtiğiniz tarih aralığında bir hesap hareketi yok.</p></div>
        @else
            <div class="table-responsive">
                <table>
                    <thead><tr><th>İşlem</th><th>Kişi</th><th>Tarih</th><th class="align-right">Tutar</th></tr></thead>
                    <tbody>
                    @foreach($transactions as $transaction)
                        @php($isSent = $transaction->sender_id === Auth::id())
                        <tr>
                            <td><span class="transaction-type {{ $isSent ? 'sent' : 'received' }}">{{ $isSent ? 'Gönderildi' : 'Alındı' }}</span></td>
                            <td><strong>{{ $isSent ? $transaction->receiver->name : $transaction->sender->name }}</strong><small>{{ $isSent ? 'Alıcı' : 'Gönderen' }}</small></td>
                            <td>{{ $transaction->created_at->format('d.m.Y H:i') }}</td>
                            <td class="align-right transaction-amount {{ $isSent ? 'negative' : 'positive' }}">{{ $isSent ? '−' : '+' }}{{ number_format((float) $transaction->amount, 2, ',', '.') }} TL</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
