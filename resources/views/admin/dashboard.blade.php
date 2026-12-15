<x-layouts.admin title="Dashboard">
    <div class="stat-grid">
        <x-admin.stat-card icon="bag" label="Total Produk" :value="$stats['products']"
                           :hint="$stats['activeProducts'].' aktif di toko'"
                           :href="route('admin.products.index')" />
        <x-admin.stat-card icon="tag" label="Kategori" :value="$stats['categories']"
                           :href="route('admin.categories.index')" />
        <x-admin.stat-card icon="receipt" label="Total Pesanan" :value="$stats['orders']"
                           :href="route('admin.orders.index')" />
        <x-admin.stat-card icon="wallet" label="Pendapatan" :value="\App\Support\Money::format($stats['revenue'])"
                           hint="di luar pesanan dibatalkan" />
        <x-admin.stat-card icon="alert" label="Stok Menipis (≤10)" :value="$stats['lowStock']"
                           :href="route('admin.products.index', ['status' => 'stok-menipis'])" />
        <x-admin.stat-card icon="users" label="Pengguna" :value="$stats['users']"
                           :hint="$stats['admins'].' administrator aktif'"
                           :href="route('admin.users.index')" />
    </div>

    <div class="admin-two-col">
        <div class="panel">
            <div class="admin-panel-head">
                <h2>Pesanan Terakhir</h2>
                <a href="{{ route('admin.orders.index') }}">Lihat Semua ›</a>
            </div>
            @forelse ($recentOrders as $order)
                <div class="row">
                    <span>
                        <a href="{{ route('admin.orders.show', $order) }}" class="link-navy">
                            {{ $order->number }}
                        </a>
                        · {{ $order->customer_name }}
                    </span>
                    <span><x-ui.status-badge :status="$order->status" />
                    {{ $order->formatted_total }}</span>
                </div>
            @empty
                <p class="muted-note">Belum ada pesanan masuk. Pesanan dari toko akan tampil di sini.</p>
            @endforelse
        </div>

        <div class="panel">
            <div class="admin-panel-head">
                <h2>Produk Terlaris</h2>
                <a href="{{ route('admin.products.index') }}">Kelola Produk ›</a>
            </div>
            @foreach ($topProducts as $product)
                <div class="row">
                    <span>{{ $product->name }}</span>
                    <span>Terjual <b>{{ number_format($product->sold, 0, ',', '.') }}</b></span>
                </div>
            @endforeach

            @if ($lowStockProducts->isNotEmpty())
                <h2 class="mt-24">Perlu Restock</h2>
                @foreach ($lowStockProducts as $product)
                    <div class="row">
                        <span>{{ $product->name }}</span>
                        <span class="stock-low">Sisa {{ $product->stock }}</span>
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</x-layouts.admin>
