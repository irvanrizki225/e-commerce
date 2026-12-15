<x-layouts.admin title="Kelola Produk">
    <form class="catalog-toolbar mb-18" method="GET" action="{{ route('admin.products.index') }}">
        <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari nama produk…"
               aria-label="Cari produk"
               class="toolbar-input">
        <select name="kategori" onchange="this.form.submit()" aria-label="Filter kategori"
                class="toolbar-select">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->slug }}" @selected($filters['kategori'] === $category->slug)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <select name="status" onchange="this.form.submit()" aria-label="Filter status"
                class="toolbar-select">
            <option value="">Semua Status</option>
            <option value="aktif" @selected($filters['status'] === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($filters['status'] === 'nonaktif')>Nonaktif</option>
            <option value="stok-menipis" @selected($filters['status'] === 'stok-menipis')>Stok Menipis</option>
        </select>
        <button class="btn solid" type="submit">Cari</button>

    </form>

    <div class="panel panel-table">
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Produk</th><th>Kategori</th><th>Harga</th><th>Stok</th>
                        <th>Terjual</th><th>Status</th><th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <div class="admin-product-cell">
                                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                                    <span>
                                        <b>{{ $product->name }}</b>
                                        <small>SKU {{ $product->sku }} · ★ {{ number_format($product->rating, 1, ',', '.') }}</small>
                                    </span>
                                </div>
                            </td>
                            <td>{{ $product->category->name }}</td>
                            <td>
                                <b class="price-red">{{ $product->formatted_price }}</b>
                                @if ($product->discount_percent > 0)
                                    <br><small class="old-price-sm">{{ $product->formatted_old_price }}</small>
                                    <span class="hemat-badge">-{{ $product->discount_percent }}%</span>
                                @endif
                            </td>
                            <td class="{{ $product->stock <= 10 ? 'stock-low' : '' }}">{{ $product->stock }}</td>
                            <td>{{ number_format($product->sold, 0, ',', '.') }}</td>
                            <td>
                                <span class="status-badge {{ $product->is_active ? 'ok' : 'off' }}">
                                    {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <div class="admin-actions">
                                    <a class="btn ghost btn-sm" href="{{ route('products.show', $product) }}" target="_blank" rel="noopener">Lihat</a>
                                    <a class="btn solid btn-sm" href="{{ route('admin.products.edit', $product) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.products.toggle-active', $product) }}">
                                        @csrf
                                        <button class="btn ghost btn-sm" type="submit">
                                            {{ $product->is_active ? 'Sembunyikan' : 'Tampilkan' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                          data-confirm="Hapus produk {{ $product->name }}? Tindakan ini tidak bisa dibatalkan.">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn danger btn-sm" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="empty-cell">
                            <b>Produk tidak ditemukan</b>
                            Coba kata kunci atau filter lain, atau tambahkan produk baru.
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-ui.pagination :paginator="$products" />
</x-layouts.admin>
