<x-layouts.admin title="Kelola Pengguna">
    <form class="catalog-toolbar mb-18" method="GET" action="{{ route('admin.users.index') }}">
        <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cari nama atau email…"
               aria-label="Cari pengguna"
               class="toolbar-input">
        <select name="peran" onchange="this.form.submit()" aria-label="Filter peran"
                class="toolbar-select">
            <option value="">Semua Peran</option>
            <option value="admin" @selected($filters['peran'] === 'admin')>Administrator</option>
            <option value="pelanggan" @selected($filters['peran'] === 'pelanggan')>Pelanggan</option>
        </select>
        <select name="status" onchange="this.form.submit()" aria-label="Filter status"
                class="toolbar-select">
            <option value="">Semua Status</option>
            <option value="aktif" @selected($filters['status'] === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($filters['status'] === 'nonaktif')>Nonaktif</option>
        </select>
        <button class="btn solid" type="submit">Cari</button>

    </form>

    <div class="panel panel-table">
        <div class="table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Pengguna</th><th>Peran</th><th>Status</th><th>Pesanan</th>
                        <th>Bergabung</th><th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="admin-product-cell">
                                    <span class="user-avatar">{{ Str::upper(Str::substr($user->name, 0, 1)) }}</span>
                                    <span>
                                        <b>{{ $user->name }}
                                            @if ($user->is(auth()->user()))
                                                <span class="status-badge">Anda</span>
                                            @endif
                                        </b>
                                        <small>{{ $user->email }}</small>
                                    </span>
                                </div>
                            </td>
                            <td>
                                <span class="status-badge {{ $user->is_admin ? 'admin-role' : '' }}">
                                    {{ $user->is_admin ? 'Administrator' : 'Pelanggan' }}
                                </span>
                            </td>
                            <td>
                                <span class="status-badge {{ $user->is_active ? 'ok' : 'off' }}">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>{{ $user->orders_count }}</td>
                            <td>{{ $user->created_at->translatedFormat('d M Y') }}</td>
                            <td>
                                <div class="admin-actions">
                                    <a class="btn solid btn-sm" href="{{ route('admin.users.edit', $user) }}">Ubah</a>
                                    @unless ($user->is(auth()->user()))
                                        <form method="POST" action="{{ route('admin.users.toggle-active', $user) }}"
                                              @if ($user->is_active) data-confirm="Nonaktifkan akun {{ $user->name }}? Pengguna tidak akan bisa masuk." @endif>
                                            @csrf
                                            <button class="btn ghost btn-sm" type="submit">
                                                {{ $user->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                              data-confirm="Hapus pengguna {{ $user->name }}? Tindakan ini tidak bisa dibatalkan.">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn danger btn-sm" type="submit">Hapus</button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty-cell">
                            <b>Pengguna tidak ditemukan</b>
                            Coba kata kunci atau filter lain.
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <x-ui.pagination :paginator="$users" />
</x-layouts.admin>
