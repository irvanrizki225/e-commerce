<x-layouts.admin title="Detail Pesanan">
    <div class="admin-two-col">
        <div class="panel">
            <h2>{{ $order->number }}</h2>
            <div class="row"><span>Tanggal</span><b>{{ $order->created_at->translatedFormat('d F Y, H:i') }}</b></div>
            <div class="row"><span>Pelanggan</span><b>{{ $order->customer_name }}</b></div>
            <div class="row"><span>Email</span><b>{{ $order->customer_email }}</b></div>
            <div class="row"><span>WhatsApp</span><b>{{ $order->customer_phone }}</b></div>
            <div class="row"><span>Alamat</span><b style="text-align:right;max-width:60%">{{ $order->address }}</b></div>
            <div class="row"><span>Pembayaran</span><b>{{ $order->payment_label }}</b></div>

            <h2 class="mt-24">Item Pesanan</h2>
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
            <div class="row total"><span>Total Bayar</span><span>{{ $order->formatted_total }}</span></div>
        </div>

        <div class="panel">
            <h2>Ubah Status</h2>
            <p class="muted-note" style="margin-top:0">
                Status saat ini: <x-ui.status-badge :status="$order->status" :label="$statuses[$order->status] ?? $order->status" />
            </p>
            <form method="POST" action="{{ route('admin.orders.update-status', $order) }}">
                @csrf
                @method('PATCH')
                <x-ui.form-select name="status" label="Status pesanan" required
                                  :options="$statuses" :value="$order->status" />
                <button class="btn solid block btn-lg" type="submit">Simpan Status</button>
            </form>
            <a class="btn ghost block mt-12" href="{{ route('admin.orders.index') }}">Kembali ke Daftar Pesanan</a>
        </div>
    </div>
</x-layouts.admin>
