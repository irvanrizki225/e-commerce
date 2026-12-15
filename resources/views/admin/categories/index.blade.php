<x-layouts.admin title="Kelola Kategori">

    <div class="panel panel-table">
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr><th>Kategori</th><th>Keterangan</th><th>Produk</th><th>Urutan</th><th class="text-right">Aksi</th></tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td>
                                <div class="admin-product-cell">
                                    <img src="{{ asset($category->image) }}" alt="{{ $category->name }}">
                                    <span><b>{{ $category->name }}</b><small>/{{ $category->slug }}</small></span>
                                </div>
                            </td>
                            <td>{{ $category->note }}</td>
                            <td>{{ $category->products_count }}</td>
                            <td>{{ $category->sort_order }}</td>
                            <td>
                                <div class="admin-actions">
                                    <a class="btn ghost btn-sm" href="{{ route('products.index', ['kategori' => $category->slug]) }}" target="_blank" rel="noopener">Lihat</a>
                                    <a class="btn solid btn-sm" href="{{ route('admin.categories.edit', $category) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                          data-confirm="Hapus kategori {{ $category->name }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn danger btn-sm" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.admin>
