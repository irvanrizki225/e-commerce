@props(['product', 'categories', 'action', 'method' => 'POST', 'submitLabel' => 'Simpan Produk'])
<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="admin-form-grid">
        <div class="panel">
            <h2>Informasi Produk</h2>
            <div class="form-grid">
                <x-ui.form-input name="name" label="Nama produk" required span2
                                 :value="$product->name" placeholder="cth. Semen Portland Komposit 40 Kg" />
                <x-ui.form-select name="category_id" label="Kategori" required
                                  placeholder="— Pilih kategori —"
                                  :options="$categories->pluck('name', 'id')->all()"
                                  :value="$product->category_id" />
                <x-ui.form-input name="sku" label="SKU (kosongkan = otomatis)"
                                 :value="$product->sku" placeholder="BK-0001" />
                <x-ui.form-input name="slug" label="Slug URL (kosongkan = otomatis)" span2
                                 :value="$product->slug" placeholder="semen-portland-komposit-40-kg" />
                <x-ui.form-input name="description" label="Deskripsi" type="textarea" span2
                                 :value="$product->description" placeholder="Jelaskan keunggulan dan kegunaan produk…" />
                <x-ui.form-input name="specs_text" label="Spesifikasi (satu per baris, format Kunci: Nilai)" type="textarea" span2
                                 :value="collect($product->specs ?? [])->map(fn ($v, $k) => $k.': '.$v)->implode(PHP_EOL)"
                                 placeholder="Garansi: Garansi resmi 1 tahun" />
            </div>
        </div>

        <div class="form-side">
            <div class="panel">
                <h2>Harga & Stok</h2>
                <x-ui.form-input name="price" label="Harga jual (Rp)" required inputmode="numeric"
                                 :value="$product->price ? number_format($product->price, 0, ',', '.') : null"
                                 placeholder="58.500" />
                <x-ui.form-input name="old_price" label="Harga coret (Rp, opsional)" inputmode="numeric"
                                 :value="$product->old_price ? number_format($product->old_price, 0, ',', '.') : null"
                                 placeholder="72.000" />
                <div class="form-grid">
                    <x-ui.form-input name="stock" label="Stok" type="number" required min="0"
                                     :value="$product->stock" />
                    <x-ui.form-input name="rating" label="Rating (0–5)" type="number" min="0" max="5" step="0.1"
                                     :value="$product->rating" />
                </div>
                <label class="check-row" style="margin-top:6px">
                    <input type="checkbox" name="is_active" value="1"
                           @checked(old('is_active', $product->is_active))>
                    Tampilkan di toko (aktif)
                </label>
            </div>

            <div class="panel">
                <h2>Gambar Produk</h2>
                @if ($product->image)
                    <img class="admin-image-preview" data-image-preview
                         src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                @else
                    <img class="admin-image-preview" data-image-preview hidden alt="Pratinjau gambar">
                @endif
                <x-ui.form-input name="image" label="Unggah gambar (jpg/png/webp, maks 4 MB)" type="file"
                                 accept="image/jpeg,image/png,image/webp" data-preview-input />
            </div>

            <button class="btn solid block btn-lg" type="submit">
                {{ $submitLabel }}
            </button>
            <a class="btn ghost block" href="{{ route('admin.products.index') }}">Batal</a>
        </div>
    </div>
</form>
