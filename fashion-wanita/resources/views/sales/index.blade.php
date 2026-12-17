@extends('layouts.app')

@section('title', 'Penjualan')
@section('breadcrumb', 'Penjualan')

@section('content')
    <div class="module-heading"><div><p class="eyebrow">SALES <span></span> TRANSACTIONS</p><h1>Penjualan</h1><p class="page-subtitle">Cari invoice, cek pembayaran, dan cetak ulang struk transaksi.</p></div><a class="button button-primary" href="{{ route('pos.index') }}"><svg aria-hidden="true"><use href="#icon-bag"/></svg> Buka kasir</a></div>
    @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="alert alert-error">{{ $errors->first() }}</div>@endif
    <section class="catalog-summary" aria-label="Ringkasan transaksi">
        <article class="summary-card"><span class="summary-icon summary-rose"><svg aria-hidden="true"><use href="#icon-receipt"/></svg></span><div><small>Transaksi terfilter</small><strong>{{ number_format($transactionCount) }} <i>invoice</i></strong><span>Sesuai rentang tanggal</span></div></article>
        <article class="summary-card"><span class="summary-icon summary-sand"><svg aria-hidden="true"><use href="#icon-chart"/></svg></span><div><small>Total penjualan</small><strong>Rp {{ number_format((float) $revenue, 0, ',', '.') }}</strong><span>Nilai transaksi terfilter</span></div></article>
    </section>
    <section class="panel catalog-panel">
        <div class="catalog-toolbar">
            <div><p class="panel-kicker">TRANSACTION HISTORY</p><h2>Riwayat transaksi <span class="result-count">{{ $sales->total() }}</span></h2></div>
            <form class="filter-form" method="GET" action="{{ route('sales.index') }}">
                <label class="table-search"><svg aria-hidden="true"><use href="#icon-search"/></svg><input name="q" value="{{ request('q') }}" placeholder="Cari invoice / nama..." aria-label="Cari transaksi"></label>
                <input type="date" name="from" value="{{ request('from') }}" aria-label="Dari tanggal">
                <input type="date" name="to" value="{{ request('to') }}" aria-label="Sampai tanggal">
                <select name="payment_method" aria-label="Metode pembayaran"><option value="">Semua pembayaran</option>@foreach ($payments as $key => $label)<option value="{{ $key }}" @selected(request('payment_method') === $key)>{{ $label }}</option>@endforeach</select>
                <button class="button button-subtle" type="submit">Filter</button>
            </form>
        </div>
        <div class="table-wrap">
            <table class="data-table supply-table">
                <thead><tr><th>INVOICE</th><th>TANGGAL</th><th>KASIR</th><th>PELANGGAN</th><th>ITEM</th><th>TOTAL</th><th>PEMBAYARAN</th><th></th></tr></thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr>
                            <td><strong class="table-main">{{ $sale->invoice_number }}</strong></td>
                            <td>{{ $sale->sold_at->format('d M Y, H:i') }}</td>
                            <td>{{ $sale->cashier_name }}</td>
                            <td>{{ $sale->customer_name ?: 'Walk-in' }}</td>
                            <td>{{ number_format($sale->total_items) }} pcs</td>
                            <td><strong>Rp {{ number_format((float) $sale->total_amount, 0, ',', '.') }}</strong></td>
                            <td><span class="status-pill status-active">{{ $payments[$sale->payment_method] ?? strtoupper($sale->payment_method) }}</span></td>
                            <td><div class="row-actions"><a class="text-action" href="{{ route('sales.show', $sale) }}">Detail</a><a class="text-action" href="{{ route('sales.receipt', $sale) }}">Struk</a></div></td>
                        </tr>
                    @empty
                        <tr><td colspan="8"><div class="table-empty"><strong>Belum ada transaksi</strong><p>Transaksi dari kasir akan muncul di sini.</p><a class="button button-primary button-small" href="{{ route('pos.index') }}">Mulai transaksi</a></div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="table-pagination"><span>Menampilkan {{ $sales->firstItem() ?? 0 }}–{{ $sales->lastItem() ?? 0 }} dari {{ $sales->total() }} transaksi</span>{{ $sales->links() }}</div>
    </section>
@endsection
