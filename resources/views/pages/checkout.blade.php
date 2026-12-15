<x-layouts.app title="Checkout">
    <div class="page">
        <x-ui.breadcrumb :items="[
            'Beranda' => route('home'),
            'Keranjang' => route('cart.index'),
            'Checkout' => null,
        ]" />
        <div class="page-head">
            <h1>Checkout</h1>
            <p>Lengkapi data pengiriman dan pilih metode pembayaran.</p>
        </div>

        <div class="steps" aria-label="Tahapan checkout">
            <span class="step done"><span class="num">✓</span> Keranjang</span>
            <span class="sep"></span>
            <span class="step on"><span class="num">2</span> Checkout</span>
            <span class="sep"></span>
            <span class="step"><span class="num">3</span> Selesai</span>
        </div>

        <form method="POST" action="{{ route('checkout.store') }}">
            @csrf
            <div class="cart-layout">
                <div class="stack">
                    <div class="panel">
                        <h2>Data Penerima</h2>
                        <div class="form-grid">
                            <x-ui.form-input name="customer_name" label="Nama lengkap" required
                                             :value="auth()->user()?->name" placeholder="Nama penerima" autocomplete="name" />
                            <x-ui.form-input name="customer_phone" label="Nomor WhatsApp" required
                                             placeholder="08xxxxxxxxxx" autocomplete="tel" />
                            <x-ui.form-input name="customer_email" label="Email" type="email" required span2
                                             :value="auth()->user()?->email" placeholder="email@contoh.id" autocomplete="email" />
                            <x-ui.form-input name="address" label="Alamat pengiriman" type="textarea" required span2
                                             placeholder="Jalan, nomor rumah, kecamatan, kota" />
                        </div>
                    </div>

                    <div class="panel">
                        <h2>Metode Pembayaran</h2>
                        <div class="payment-options">
                            @foreach (config('store.payment_methods') as $value => $label)
                                <label>
                                    <input type="radio" name="payment_method" value="{{ $value }}"
                                           @checked(old('payment_method', 'transfer') === $value)>
                                    {{ $label }}
                                </label>
                            @endforeach
                        </div>
                        @error('payment_method')
                            <span class="error-text" style="color:var(--red);font-weight:700;font-size:13px">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="checkout-side">
                    <x-cart.summary :cart="$cart" :show-checkout="false" />
                    <button class="btn danger block btn-lg mt-16" type="submit">
                        Buat Pesanan · {{ \App\Support\Money::format($cart->total()) }}
                    </button>
                    <p class="muted-note" style="font-size:13px;text-align:center">
                        Dengan membuat pesanan, Anda menyetujui syarat &amp; ketentuan {{ config('store.name') }}.
                    </p>
                </div>
            </div>
        </form>
    </div>
</x-layouts.app>
