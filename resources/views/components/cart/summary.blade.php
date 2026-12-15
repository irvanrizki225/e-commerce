@props(['cart', 'showCheckout' => true])
<div class="panel summary-panel">
    <h2>Ringkasan Belanja</h2>

    @if ($cart->amountToFreeShipping() > 0)
        <div class="free-shipping">
            <p>Belanja <b>{{ \App\Support\Money::format($cart->amountToFreeShipping()) }}</b> lagi untuk <b>gratis ongkir</b> 🚚</p>
            <div class="progress">
                <i style="width:{{ min(100, $cart->subtotal() / config('store.free_shipping_threshold') * 100) }}%"></i>
            </div>
        </div>
    @else
        <div class="free-shipping"><p>🎉 Anda dapat <b>gratis ongkir</b>!</p></div>
    @endif

    <div class="row"><span>Subtotal ({{ $cart->count() }} barang)</span><span>{{ \App\Support\Money::format($cart->subtotal()) }}</span></div>
    @if ($cart->savings() > 0)
        <div class="row"><span>Total hemat</span><span class="free">−{{ \App\Support\Money::format($cart->savings()) }}</span></div>
    @endif
    <div class="row">
        <span>Ongkos kirim</span>
        <span class="{{ $cart->shippingFee() === 0 ? 'free' : '' }}">
            {{ $cart->shippingFee() === 0 ? 'GRATIS' : \App\Support\Money::format($cart->shippingFee()) }}
        </span>
    </div>
    <div class="row total"><span>Total Bayar</span><span>{{ \App\Support\Money::format($cart->total()) }}</span></div>

    @if ($showCheckout)
        <a class="btn danger block btn-lg mt-16"
           href="{{ route('checkout.index') }}">Checkout Sekarang</a>
        <a class="btn ghost block mt-12" href="{{ route('products.index') }}">Lanjut Belanja</a>
    @endif
</div>
