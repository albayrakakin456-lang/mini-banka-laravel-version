@extends('layouts.app')

@section('title', 'Para Gönder')

@section('content')
    <div class="page-heading">
        <span class="eyebrow">Para transferi</span>
        <h1>Para gönder</h1>
        <p>Alıcının IBAN bilgisini ve göndermek istediğiniz tutarı girin.</p>
    </div>

    <div class="two-column-layout">
        <section class="card form-card">
            <form class="form-stack" action="{{ route('transfer.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="name">Alıcı Adı</label>
                    <input id="name" class="form-input @error('name') input-error @enderror" type="text" name="name" value="{{ old('name') }}" placeholder="Alıcının adı" autocomplete="off">
                    @error('name')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-group">
                    <label for="description">Açıklama</label>
                    <textarea id="description" class="form-input form-textarea @error('description') input-error @enderror" name="description" maxlength="255" rows="4" placeholder="Örn: Yemek parası">{{ old('description') }}</textarea>
                    @error('description')<p class="field-error">{{ $message }}</p>@enderror
                    <small class="form-hint">İsteğe bağlıdır. En fazla 255 karakter yazabilirsiniz.</small>
                </div>

                <div class="form-group">
                    <label for="iban">Alıcı IBAN</label>
                    <input id="iban" class="form-input iban-input @error('iban') input-error @enderror" type="text" name="iban" maxlength="31" value="{{ old('iban') }}" placeholder="TR00 0000 0000 0000 0000 0000 00" autocomplete="off" autofocus>
                    @error('iban')<p class="field-error">{{ $message }}</p>@enderror
                    <small class="form-hint">IBAN içindeki boşluklar otomatik olarak yok sayılır.</small>
                </div>

                <div class="form-group">
                    <label for="amount">Gönderilecek tutar</label>
                    <div class="money-input">
                        <input id="amount" class="form-input @error('amount') input-error @enderror" type="number" name="amount" min="0.01" step="0.01" value="{{ old('amount') }}" placeholder="0,00">
                        <span>TL</span>
                    </div>
                    @error('amount')<p class="field-error">{{ $message }}</p>@enderror
                </div>

                <div class="form-actions">
                    <button class="button button-primary" type="submit">Transferi Tamamla</button>
                    <a class="button button-secondary" href="{{ route('panel') }}">Panele Dön</a>
                </div>
            </form>
        </section>

        <aside class="balance-summary">
            <span>Mevcut bakiyeniz</span>
            <strong>{{ number_format((float) Auth::user()->balance, 2, ',', '.') }} TL</strong>
            <p>Transfer tamamlandığında yeni bakiyeniz ana sayfada gösterilir.</p>
        </aside>
    </div>
@endsection
