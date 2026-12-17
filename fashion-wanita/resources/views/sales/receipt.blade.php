@extends('layouts.app')

@section('title', 'Struk '.$sale->invoice_number)
@section('breadcrumb', 'Struk')

@section('content')
    <div class="module-heading receipt-actions"><div><p class="eyebrow">SALES <span></span> RECEIPT</p><h1>Struk pembayaran</h1><p class="page-subtitle">Invoice {{ $sale->invoice_number }}</p></div><div class="row-actions"><a class="button button-subtle" href="{{ route('sales.show', $sale) }}">Detail transaksi</a><button class="button button-primary" type="button" onclick="window.print()">Cetak struk</button></div></div>
    <article class="receipt-paper">
        <header class="receipt-brand"><span class="receipt-logo">L</span><div><h2>{{ \App\Models\Setting::where('name', 'store_name')->value('value') ?: 'Lunara Studio' }}</h2><p>{{ \App\Models\Setting::where('name', 'store_address')->value('value') }}</p><p>{{ \App\Models\Setting::where('name', 'store_phone')->value('value') }}</p></div></header>
        <div class="receipt-divider"></div>
        <div class="receipt-info"><span>Invoice<strong>{{ $sale->invoice_number }}</strong></span><span>Tanggal<strong>{{ $sale->sold_at->format('d/m/Y H:i') }}</strong></span><span>Kasir<strong>{{ $sale->cashier_name }}</strong></span><span>Pelanggan<strong>{{ $sale->customer_name ?: 'Walk-in' }}</strong></span></div>
        <div class="receipt-divider"></div>
        @foreach ($sale->items as $item)
            <div class="receipt-item"><div><strong>{{ $item->product_name }}</strong><small>{{ $item->size }} / {{ $item->color }} · {{ $item->quantity }} × Rp {{ number_format((float) $item->unit_price, 0, ',', '.') }}</small></div><strong>Rp {{ number_format((float) $item->line_total, 0, ',', '.') }}</strong></div>
        @endforeach
        <div class="receipt-divider"></div>
        <div class="receipt-amount"><span>Subtotal</span><strong>Rp {{ number_format((float) $sale->subtotal, 0, ',', '.') }}</strong></div>
        <div class="receipt-amount"><span>Diskon</span><strong>− Rp {{ number_format((float) $sale->discount_amount, 0, ',', '.') }}</strong></div>
        <div class="receipt-amount"><span>Pajak</span><strong>Rp {{ number_format((float) $sale->tax_amount, 0, ',', '.') }}</strong></div>
        <div class="receipt-amount receipt-grand-total"><span>TOTAL</span><strong>Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</strong></div>
        <div class="receipt-amount"><span>Pembayaran</span><strong>{{ strtoupper($sale->payment_method) }}</strong></div>
        @if ($sale->payment_method === 'cash')
            <div class="receipt-amount"><span>Uang diterima</span><strong>Rp {{ number_format((float) $sale->amount_received, 0, ',', '.') }}</strong></div>
            <div class="receipt-amount"><span>Kembalian</span><strong>Rp {{ number_format((float) $sale->change_amount, 0, ',', '.') }}</strong></div>
        @endif
        <p class="receipt-thanks">Terima kasih telah berbelanja di Lunara Studio.</p>
    </article>
@endsection
