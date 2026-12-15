<x-layouts.admin title="Ubah Pengguna">
    <x-admin.user-form :user="$user"
                       :action="route('admin.users.update', $user)"
                       method="PUT" submit-label="Simpan Perubahan" />
</x-layouts.admin>
