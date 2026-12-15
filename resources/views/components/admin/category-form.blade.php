@props(['category', 'action', 'method' => 'POST', 'submitLabel' => 'Simpan Kategori'])
<form method="POST" action="{{ $action }}" enctype="multipart/form-data">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="admin-form-grid">
        <div class="panel">
            <h2>Informasi Kategori</h2>
            <x-ui.form-input name="name" label="Nama kategori" required
                             :value="$category->name" placeholder="cth. Kamar Mandi" />
            <x-ui.form-input name="note" label="Keterangan singkat"
                             :value="$category->note" placeholder="cth. Sanitary & shower" />
            <div class="form-grid">
                <x-ui.form-input name="slug" label="Slug URL (kosongkan = otomatis)"
                                 :value="$category->slug" placeholder="kamar-mandi" />
                <x-ui.form-input name="sort_order" label="Urutan tampil" type="number" min="0"
                                 :value="$category->sort_order ?? 0" />
            </div>
        </div>

        <div class="form-side">
            <div class="panel">
                <h2>Gambar Kategori</h2>
                @if ($category->image)
                    <img class="admin-image-preview" data-image-preview
                         src="{{ asset($category->image) }}" alt="{{ $category->name }}">
                @else
                    <img class="admin-image-preview" data-image-preview hidden alt="Pratinjau gambar">
                @endif
                <x-ui.form-input name="image" label="Unggah gambar (jpg/png/webp, maks 4 MB)" type="file"
                                 accept="image/jpeg,image/png,image/webp" data-preview-input />
            </div>

            <button class="btn solid block btn-lg" type="submit">
                {{ $submitLabel }}
            </button>
            <a class="btn ghost block" href="{{ route('admin.categories.index') }}">Batal</a>
        </div>
    </div>
</form>
