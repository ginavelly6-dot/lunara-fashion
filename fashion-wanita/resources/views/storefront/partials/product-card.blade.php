@php($stockCount = (int) ($product->variants_sum_stock ?? 0))
<article class="shop-product-card">
    <a class="shop-product-image" href="{{ route('shop.show', $product) }}">
        <img src="{{ $product->image_path ? asset('storage/'.$product->image_path) : asset('images/product-placeholder.svg') }}" alt="{{ $product->name }}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/product-placeholder.svg') }}'">
        @if ($stockCount < 1)
            <span class="product-stock-label">Segera hadir</span>
        @endif
        <span class="product-view-mark" aria-hidden="true">↗</span>
    </a>
    <div class="shop-product-meta">
        <span>{{ $product->category?->name ?? 'Koleksi LUNARA' }}@if($product->brand) <i>·</i> {{ $product->brand->name }}@endif</span>
        <a href="{{ route('shop.show', $product) }}"><h3>{{ $product->name }}</h3></a>
        <div class="shop-product-foot">
            <strong>Rp {{ number_format((float) $product->selling_price, 0, ',', '.') }}</strong>
            @if ($stockCount > 0)
                <small>Tersedia</small>
            @else
                <small class="out-of-stock">Stok habis</small>
            @endif
        </div>
    </div>
</article>
