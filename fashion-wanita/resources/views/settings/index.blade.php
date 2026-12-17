@extends('layouts.app')

@section('title', 'Pengaturan')
@section('breadcrumb', 'Pengaturan')

@section('content')
    <div class="module-heading"><div><p class="eyebrow">STORE PROFILE <span></span> PREFERENCES</p><h1>Pengaturan toko</h1><p class="page-subtitle">Informasi ini digunakan pada kasir dan struk transaksi.</p></div></div>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif

    <form class="panel settings-form" method="POST" action="{{ route('settings.update') }}">
        @csrf @method('PUT')
        <div class="settings-section">
            <span class="settings-icon"><svg aria-hidden="true"><use href="#icon-settings"/></svg></span>
            <div><p class="panel-kicker">STORE INFORMATION</p><h2>Informasi butik</h2><p>Data identitas usaha untuk tampilan dan bukti pembayaran.</p></div>
        </div>
        <div class="form-grid settings-grid">
            <label class="form-field"><span>Nama toko <b>*</b></span><input name="store_name" value="{{ old('store_name', $settings['store_name'] ?? 'Lunara Studio') }}" required maxlength="150"></label>
            <label class="form-field"><span>Nomor telepon</span><input name="store_phone" value="{{ old('store_phone', $settings['store_phone'] ?? '') }}" maxlength="40"></label>
            <label class="form-field form-field-wide"><span>Alamat toko</span><textarea name="store_address" rows="3" maxlength="1200">{{ old('store_address', $settings['store_address'] ?? '') }}</textarea></label>
        </div>
        <div class="settings-section settings-section-spaced">
            <span class="settings-icon settings-icon-sand"><svg aria-hidden="true"><use href="#icon-chart"/></svg></span>
            <div><p class="panel-kicker">GENERAL</p><h2>Mata uang & pajak</h2><p>Pajak dihitung pada transaksi baru. Perubahan tidak mengubah transaksi lama.</p></div>
        </div>
        <div class="form-grid settings-grid">
            <label class="form-field"><span>Mata uang</span><select name="currency"><option value="IDR" selected>Rupiah (IDR)</option></select></label>
            <label class="form-field"><span>Tarif pajak (%)</span><input type="number" name="tax_rate" min="0" max="100" step="0.01" value="{{ old('tax_rate', $settings['tax_rate'] ?? '0') }}" required></label>
        </div>
        <div class="form-actions"><button class="button button-primary" type="submit">Simpan pengaturan</button></div>
    </form>
@endsection
