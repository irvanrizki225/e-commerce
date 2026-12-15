<div class="quick">
    <a href="{{ route('products.index', ['promo' => 1]) }}">
        <span class="num">3</span><span>Voucher Saya</span>
    </a>
    <a href="{{ route('account') }}">
        <x-ui.icon name="receipt" size="28" /><span>Pesanan Saya</span>
    </a>
    <a href="{{ route('account') }}">
        <x-ui.icon name="package" size="28" /><span>Lacak Pesanan</span>
    </a>
</div>
