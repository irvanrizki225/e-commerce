<x-layouts.admin title="Pesanan">
    <form class="catalog-toolbar mb-18" method="GET" action="{{ route('admin.orders.index') }}">
        <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari nomor pesanan / nama / email…"
               aria-label="Cari pesanan"
               class="toolbar-input">
        <select name="status" onchange="this.form.submit()" aria-label="Filter status"
                class="toolbar-select">
            <option value="">Semua Status</option>
            @foreach ($statuses as $value => $label)
                <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn solid" type="submit">Cari</button>
    </form>

    <div class="panel panel-table">
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr><th>Nomor Pesanan</th><th>Pelanggan</th><th>Item</th><th>Total</th><th>Pembayaran</th><th>Status</th><th class="text-right">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($orders as $order)
                        <tr>
                            <td>
                                <b class="link-navy">{{ $order->number }}</b>
                                <br><small class="small-muted">{{ $order->created_at->translatedFormat('d M Y, H:i') }}</small>
                            </td>
                            <td>{{ $order->customer_name }}<br><small class="small-muted">{{ $order->customer_email }}</small></td>
                            <td>{{ $order->items_count }}</td>
                            <td><b>{{ $order->formatted_total }}</b></td>
                            <td>{{ $order->payment_label }}</td>
                            <td><x-ui.status-badge :status="$order->status" :label="$statuses[$order->status] ?? $order->status" /></td>
                            <td>
                                <div class="admin-actions">
                                    <a class="btn solid btn-sm" href="{{ route('admin.orders.show', $order) }}">Detail</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-cell">
                            <b>Belum ada pesanan</b>
                            Pesanan dari pelanggan akan tampil di sini.
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-ui.pagination :paginator="$orders" />
</x-layouts.admin>
