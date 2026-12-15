<x-layouts.app title="Pesanan Berhasil">
    <div class="success-page panel">
        <span class="ic">✓</span>
        <h1>Pesanan Berhasil Dibuat!</h1>
        <p>
            Terima kasih, {{ $order->customer_name }}. Pesanan Anda sedang kami proses dan
            konfirmasi pembayaran akan dikirim ke {{ $order->customer_email }}.
        </p>
        <div class="order-id">Nomor Pesanan: {{ $order->number }}</div>

        <div class="success-detail">
            @foreach ($order->items as $item)
                <div class="row">
                    <span>{{ $item->product_name }} × {{ $item->quantity }}</span>
                    <span>{{ \App\Support\Money::format($item->subtotal) }}</span>
                </div>
            @endforeach
            <div class="row">
                <span>Ongkos kirim</span>
                <span>{{ $order->shipping_fee === 0 ? 'GRATIS' : \App\Support\Money::format($order->shipping_fee) }}</span>
            </div>
            <div class="row"><span>Metode pembayaran</span><span>{{ $order->payment_label }}</span></div>
            <div class="row total"><span>Total Bayar</span><span>{{ $order->formatted_total }}</span></div>
        </div>

        <div class="success-actions">
            <a class="btn solid" href="{{ route('products.index') }}">Belanja Lagi</a>
            @auth
                <a class="btn ghost" href="{{ route('account') }}">Lihat Pesanan Saya</a>
            @endauth
            <a class="btn ghost" href="{{ route('home') }}">Ke Beranda</a>
        </div>
    </div>
</x-layouts.app>
