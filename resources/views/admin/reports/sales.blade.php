<x-layouts.admin title="Laporan Penjualan">
    @php
        $query = array_filter([
            'periode' => $period,
            'dari' => $period === 'kustom' ? $from->toDateString() : null,
            'sampai' => $period === 'kustom' ? $to->toDateString() : null,
        ]);
    @endphp

    <form class="catalog-toolbar mb-18" method="GET" action="{{ route('admin.reports.sales') }}">
        <div class="period-tabs">
            @foreach ($periods as $value => $label)
                <a href="{{ route('admin.reports.sales', ['periode' => $value]) }}"
                   class="{{ $period === $value ? 'on' : '' }}">{{ $label }}</a>
            @endforeach
        </div>
        <span class="spacer" style="flex:1"></span>
        <input type="date" name="dari" value="{{ $from->toDateString() }}" aria-label="Tanggal mulai"
               class="toolbar-date">
        <span class="muted-note" style="font-weight:700">–</span>
        <input type="date" name="sampai" value="{{ $to->toDateString() }}" aria-label="Tanggal selesai"
               class="toolbar-date">
        <input type="hidden" name="periode" value="kustom">
        <button class="btn solid" type="submit">Terapkan</button>
        <a class="btn danger" href="{{ route('admin.reports.sales.export', $query) }}"><x-ui.icon name="download" size="17" /> Ekspor CSV</a>
    </form>

    <p class="muted-note mb-18" style="margin-top:0">
        Periode <b style="color:var(--ink)">{{ $from->translatedFormat('d M Y') }} – {{ $to->translatedFormat('d M Y') }}</b>.
        Pendapatan menghitung pesanan yang tidak dibatalkan (termasuk menunggu pembayaran).
    </p>

    <div class="stat-grid">
        <x-admin.stat-card icon="wallet" label="Pendapatan" :value="\App\Support\Money::format($summary['revenue'])" />
        <x-admin.stat-card icon="receipt" label="Pesanan" :value="number_format($summary['orders'], 0, ',', '.')"
                           :hint="$summary['cancelled'].' dibatalkan'" />
        <x-admin.stat-card icon="package" label="Item Terjual" :value="number_format($summary['items'], 0, ',', '.')" />
        <x-admin.stat-card icon="cart" label="Rata-rata per Pesanan" :value="\App\Support\Money::format($summary['average'])" />
        <x-admin.stat-card icon="truck" label="Ongkir Terkumpul" :value="\App\Support\Money::format($summary['shipping'])" />
    </div>

    <div class="panel mb-22">
        <h2>Pendapatan Harian</h2>
        <x-admin.bar-chart :series="$daily" />
    </div>

    <div class="admin-grid">
        <div class="panel">
            <h2>Produk Terlaris</h2>
            @forelse ($topProducts as $i => $product)
                <div class="rank-row">
                    <span class="rank-num">{{ $i + 1 }}</span>
                    <span class="rank-main"><b>{{ $product->name }}</b>
                        <small>{{ number_format($product->quantity, 0, ',', '.') }} item terjual</small></span>
                    <b>{{ \App\Support\Money::format($product->revenue) }}</b>
                </div>
            @empty
                <p class="report-note">Belum ada produk terjual pada periode ini.</p>
            @endforelse
        </div>

        <div class="panel">
            <h2>Kategori Terlaris</h2>
            @forelse ($topCategories as $i => $category)
                <div class="rank-row">
                    <span class="rank-num">{{ $i + 1 }}</span>
                    <span class="rank-main"><b>{{ $category->name }}</b>
                        <small>{{ number_format($category->quantity, 0, ',', '.') }} item terjual</small></span>
                    <b>{{ \App\Support\Money::format($category->revenue) }}</b>
                </div>
            @empty
                <p class="report-note">Belum ada kategori terjual pada periode ini.</p>
            @endforelse
        </div>

        <div class="panel">
            <h2>Rincian per Status</h2>
            @foreach ($byStatus as $row)
                <div class="rank-row">
                    <span class="rank-main"><b>{{ $row->label }}</b>
                        <small>{{ number_format($row->orders, 0, ',', '.') }} pesanan</small></span>
                    <b>{{ \App\Support\Money::format($row->revenue) }}</b>
                </div>
            @endforeach
        </div>

        <div class="panel">
            <h2>Rincian per Metode Pembayaran</h2>
            @forelse ($byPayment as $row)
                <div class="rank-row">
                    <span class="rank-main"><b>{{ $row->label }}</b>
                        <small>{{ number_format($row->orders, 0, ',', '.') }} pesanan</small></span>
                    <b>{{ \App\Support\Money::format($row->revenue) }}</b>
                </div>
            @empty
                <p class="report-note">Belum ada penjualan pada periode ini.</p>
            @endforelse
        </div>
    </div>

    <div class="panel panel-table mt-22">
        <h2>Pesanan Terakhir pada Periode Ini</h2>
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr><th>Nomor</th><th>Tanggal</th><th>Pelanggan</th><th>Item</th>
                        <th>Status</th><th class="text-right">Total</th></tr>
                </thead>
                <tbody>
                    @forelse ($recentOrders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}" class="link-navy">{{ $order->number }}</a></td>
                            <td>{{ $order->created_at->translatedFormat('d M Y H:i') }}</td>
                            <td>{{ $order->customer_name }}</td>
                            <td>{{ $order->items_count }}</td>
                            <td><x-ui.status-badge :status="$order->status" :label="$statuses[$order->status] ?? $order->status" /></td>
                            <td class="text-right"><b>{{ $order->formatted_total }}</b></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty-cell">
                            <b>Belum ada pesanan</b>
                            Tidak ada pesanan pada periode yang dipilih.
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.admin>
