<x-layouts.app title="Keranjang Belanja">
    <div class="page">
        <x-ui.breadcrumb :items="['Beranda' => route('home'), 'Keranjang' => null]" />
        <div class="page-head">
            <h1>Keranjang Belanja</h1>
            <p>{{ $cart->count() }} barang siap checkout.</p>
        </div>

        @if ($cart->isEmpty())
            <x-ui.empty-state icon="🛒" title="Keranjang masih kosong"
                              message="Yuk, mulai belanja kebutuhan renovasi Anda.">
                <a class="btn solid" href="{{ route('products.index') }}">Lihat Produk</a>
            </x-ui.empty-state>
        @else
            <div class="cart-layout">
                <div class="panel">
                    @foreach ($cart->items() as $line)
                        <div class="cart-line">
                            <a href="{{ route('products.show', $line['product']) }}">
                                <img src="{{ asset($line['product']->image) }}" alt="{{ $line['product']->name }}">
                            </a>
                            <div>
                                <h3><a href="{{ route('products.show', $line['product']) }}">{{ $line['product']->name }}</a></h3>
                                <span class="unit">{{ $line['product']->formatted_price }} / item</span>
                                <div class="actions">
                                    <form method="POST" action="{{ route('cart.update', $line['product']) }}"
                                          data-auto-submit>
                                        @csrf
                                        @method('PATCH')
                                        <x-ui.qty-picker :value="$line['quantity']" :max="max(1, $line['product']->stock)" />
                                        <noscript><button class="btn ghost" type="submit">Perbarui</button></noscript>
                                    </form>
                                    <form method="POST" action="{{ route('cart.destroy', $line['product']) }}"
                                          data-confirm="Hapus {{ $line['product']->name }} dari keranjang?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="remove" type="submit"><x-ui.icon name="trash" size="15" /> Hapus</button>
                                    </form>
                                </div>
                            </div>
                            <span class="line-total">{{ \App\Support\Money::format($line['subtotal']) }}</span>
                        </div>
                    @endforeach
                </div>

                <x-cart.summary :cart="$cart" />
            </div>
        @endif
    </div>
</x-layouts.app>
