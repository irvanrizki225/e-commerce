<x-layouts.admin title="Tambah Kategori">
    <x-admin.category-form :category="$category"
                           :action="route('admin.categories.store')"
                           submit-label="Simpan Kategori" />
</x-layouts.admin>
