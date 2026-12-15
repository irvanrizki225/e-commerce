<x-layouts.admin title="Ubah Produk">
    <x-admin.product-form :product="$product" :categories="$categories"
                          :action="route('admin.products.update', $product)"
                          method="PUT" submit-label="Simpan Perubahan" />
</x-layouts.admin>
