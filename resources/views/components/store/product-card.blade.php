@props(['product'])
@inject('wishlist', 'App\Services\WishlistService')
<article class="card">
    <a class="thumb" href="{{ route('products.show', $product) }}" aria-label="{{ $product->name }}">
        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}" loading="lazy">
        @if ($product->discount_percent > 0)
            <span class="disc">-{{ $product->discount_percent }}%</span>
        @endif
    </a>

    <form method="POST" action="{{ route('wishlist.toggle', $product) }}" style="margin:0">
        @csrf
        <button class="wish {{ $wishlist->contains($product->id) ? 'on' : '' }}" type="submit"
                aria-label="Wishlist {{ $product->name }}" style="position:absolute;top:10px;right:10px;z-index:2">
            {{ $wishlist->contains($product->id) ? '♥' : '♡' }}
        </button>
    </form>

    <div class="body">
        <span class="cat-name">{{ $product->category->name }}</span>
        <h3><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>

        @if ($product->discount_percent > 0)
            <span class="old">{{ $product->formatted_old_price }}</span>
        @endif
        <span class="price">{{ $product->formatted_price }}</span>

        @if ($product->savings > 0)
            <span class="hemat">Hemat {{ \App\Support\Money::format($product->savings) }}</span>
        @endif

        <x-ui.rating :rating="$product->rating" :sold="$product->sold" />

        <form method="POST" action="{{ route('cart.store', $product) }}">
            @csrf
            <button class="add" type="submit" @disabled(! $product->in_stock)>
                {{ $product->in_stock ? '+ Keranjang' : 'Stok Habis' }}
            </button>
        </form>
    </div>
</article>
