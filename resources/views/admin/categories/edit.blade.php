<x-layouts.admin title="Ubah Kategori">
    <x-admin.category-form :category="$category"
                           :action="route('admin.categories.update', $category)"
                           method="PUT" submit-label="Simpan Perubahan" />
</x-layouts.admin>
