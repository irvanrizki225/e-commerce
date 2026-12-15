<x-layouts.admin title="Tambah Pengguna">
    <x-admin.user-form :user="$user"
                       :action="route('admin.users.store')"
                       submit-label="Simpan Pengguna" />
</x-layouts.admin>
