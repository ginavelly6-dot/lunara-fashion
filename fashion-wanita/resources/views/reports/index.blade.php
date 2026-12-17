@extends('layouts.app')

@section('title', 'Laporan')
@section('breadcrumb', 'Laporan')

@section('content')
    @php $maxRevenue = max(1, (float) $daily->max('revenue')); @endphp
    <div class="module-heading">
        <div><p class="eyebrow">BUSINESS INTELLIGENCE <span></span> REPORTS</p><h1>Laporan</h1><p class="page-subtitle">Ringkasan penjualan dan inventori berdasarkan data transaksi tersimpan.</p></div>
        <a class="button button-subtle" href="{{ route('reports.export', ['from' => $from, 'to' => $to]) }}">Unduh CSV</a>
    </div>
    <form class="panel report-filter" method="GET" action="{{ route('reports.index') }}">
        <label class="form-field"><span>Dari tanggal</span><input type="date" name="from" value="{{ $from }}" required></label>
        <label class="form-field"><span>Sampai tanggal</span><input type="date" name="to" value="{{ $to }}" required></label>
        <button class="button button-primary" type="submit">Tampilkan laporan</button>
        <button class="button button-subtle" type="button" onclick="window.print()">Cetak</button>
    </form>

    <section class="catalog-summary" aria-label="Ringkasan laporan">
        <article class="summary-card"><span class="summary-icon summary-rose"><svg aria-hidden="true"><use href="#icon-chart"/></svg></span><div><small>Pendapatan bersih</small><strong>Rp {{ number_format((float) $revenue, 0, ',', '.') }}</strong><span>Setelah diskon dan pajak</span></div></article>
        <article class="summary-card"><span class="summary-icon summary-sand"><svg aria-hidden="true"><use href="#icon-receipt"/></svg></span><div><small>Transaksi selesai</small><strong>{{ number_format($salesCount) }} <i>transaksi</i></strong><span>Dalam rentang tanggal</span></div></article>
        <article class="summary-card"><span class="summary-icon summary-peach"><svg aria-hidden="true"><use href="#icon-box"/></svg></span><div><small>Unit terjual</small><strong>{{ number_format($unitsSold) }} <i>pcs</i></strong><span>Jumlah item terjual</span></div></article>
        <article class="summary-card"><span class="summary-icon summary-lavender"><svg aria-hidden="true"><use href="#icon-layers"/></svg></span><div><small>Stok saat ini</small><strong>{{ number_format($stockUnits) }} <i>pcs</i></strong><span>{{ number_format($lowStockCount) }} variasi perlu restock</span></div></article>
    </section>

    <section class="report-grid">
        <article class="panel report-panel report-chart-panel">
            <div class="panel-heading"><div><p class="panel-kicker">REVENUE TREND</p><h2>Penjualan harian</h2></div><span class="report-date-label">{{ \Illuminate\Support\Carbon::parse($from)->format('d M Y') }} – {{ \Illuminate\Support\Carbon::parse($to)->format('d M Y') }}</span></div>
            @if ($daily->isNotEmpty())
                <div class="report-chart" role="img" aria-label="Grafik pendapatan penjualan harian">
                    @foreach ($daily as $day)
                        <div class="report-bar-column" title="{{ $day->day }}: Rp {{ number_format((float) $day->revenue, 0, ',', '.') }}">
                            <span class="report-bar-value">{{ number_format((float) $day->revenue / 1000, 0) }}k</span>
                            <div class="report-bar-track"><span style="height: {{ max(4, ((float) $day->revenue / $maxRevenue) * 100) }}%"></span></div>
                            <small>{{ \Illuminate\Support\Carbon::parse($day->day)->format('d/m') }}</small>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="report-empty"><span class="empty-chart-icon"><svg aria-hidden="true"><use href="#icon-chart"/></svg></span><strong>Belum ada transaksi pada periode ini</strong><p>Grafik akan terisi setelah transaksi kasir tersimpan.</p></div>
            @endif
        </article>
        <article class="panel report-panel">
            <div class="panel-heading"><div><p class="panel-kicker">PURCHASING</p><h2>Pembelian diterima</h2></div></div>
            <div class="report-highlight"><span>Nilai PO diterima pada periode</span><strong>Rp {{ number_format((float) $purchaseValue, 0, ',', '.') }}</strong><small>Diambil dari purchase order berstatus diterima.</small></div>
            <div class="report-highlight report-highlight-soft"><span>Rata-rata transaksi</span><strong>Rp {{ number_format((float) $averageSale, 0, ',', '.') }}</strong><small>Rata-rata nilai per transaksi selesai.</small></div>
        </article>
        <article class="panel report-panel">
            <div class="panel-heading"><div><p class="panel-kicker">BEST SELLERS</p><h2>Produk terlaris</h2></div></div>
            @forelse ($topProducts as $product)
                <div class="report-rank-row"><span class="report-rank">{{ $loop->iteration }}</span><span class="report-rank-name"><strong>{{ $product->product_name }}</strong><small>{{ $product->sku }} · {{ number_format($product->units) }} pcs</small></span><strong>Rp {{ number_format((float) $product->revenue, 0, ',', '.') }}</strong></div>
            @empty
                <div class="report-empty report-empty-small"><strong>Belum ada produk terjual</strong><p>Data produk terlaris muncul setelah checkout.</p></div>
            @endforelse
        </article>
        <article class="panel report-panel">
            <div class="panel-heading"><div><p class="panel-kicker">SALES MIX</p><h2>Penjualan per kategori</h2></div></div>
            @forelse ($categories as $category)
                <div class="report-rank-row"><span class="report-category-dot"></span><span class="report-rank-name"><strong>{{ $category->category_name }}</strong><small>{{ number_format($category->units) }} pcs terjual</small></span><strong>Rp {{ number_format((float) $category->revenue, 0, ',', '.') }}</strong></div>
            @empty
                <div class="report-empty report-empty-small"><strong>Belum ada data kategori</strong><p>Data penjualan kategori muncul setelah checkout.</p></div>
            @endforelse
        </article>
        <article class="panel report-panel">
            <div class="panel-heading"><div><p class="panel-kicker">BRAND PERFORMANCE</p><h2>Penjualan per brand</h2></div></div>
            @forelse ($brands as $brand)
                <div class="report-rank-row"><span class="report-category-dot"></span><span class="report-rank-name"><strong>{{ $brand->brand_name }}</strong><small>{{ number_format($brand->units) }} pcs terjual</small></span><strong>Rp {{ number_format((float) $brand->revenue, 0, ',', '.') }}</strong></div>
            @empty
                <div class="report-empty report-empty-small"><strong>Belum ada data brand</strong><p>Data brand muncul setelah checkout.</p></div>
            @endforelse
        </article>
        <article class="panel report-panel">
            <div class="panel-heading"><div><p class="panel-kicker">SIZE & COLOR</p><h2>Penjualan per ukuran</h2></div></div>
            @forelse ($sizes as $size)
                <div class="report-rank-row"><span class="report-category-dot"></span><span class="report-rank-name"><strong>{{ $size->size }}</strong><small>{{ number_format($size->units) }} pcs terjual</small></span><strong>Rp {{ number_format((float) $size->revenue, 0, ',', '.') }}</strong></div>
            @empty
                <div class="report-empty report-empty-small"><strong>Belum ada data ukuran</strong><p>Data ukuran muncul setelah checkout.</p></div>
            @endforelse
        </article>
        <article class="panel report-panel">
            <div class="panel-heading"><div><p class="panel-kicker">COLOR PERFORMANCE</p><h2>Penjualan per warna</h2></div></div>
            @forelse ($colors as $color)
                <div class="report-rank-row"><span class="report-category-dot"></span><span class="report-rank-name"><strong>{{ $color->color }}</strong><small>{{ number_format($color->units) }} pcs terjual</small></span><strong>Rp {{ number_format((float) $color->revenue, 0, ',', '.') }}</strong></div>
            @empty
                <div class="report-empty report-empty-small"><strong>Belum ada data warna</strong><p>Data warna muncul setelah checkout.</p></div>
            @endforelse
        </article>
    </section>
@endsection
