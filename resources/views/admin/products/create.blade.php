<x-layouts.admin title="Tambah Produk">
    <x-admin.product-form :product="$product" :categories="$categories"
                          :action="route('admin.products.store')"
                          submit-label="Simpan Produk" />
</x-layouts.admin>
