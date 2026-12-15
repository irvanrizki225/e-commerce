@props(['user', 'action', 'method' => 'POST', 'submitLabel' => 'Simpan Pengguna'])
@php $isSelf = $user->exists && $user->is(auth()->user()); @endphp

<form method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="admin-form-grid">
        <div class="panel">
            <h2>Informasi Pengguna</h2>
            <x-ui.form-input name="name" label="Nama lengkap" required
                             :value="$user->name" placeholder="Nama pengguna" autocomplete="name" />
            <x-ui.form-input name="email" label="Email" type="email" required
                             :value="$user->email" placeholder="email@contoh.id" autocomplete="email" />
            <div class="form-grid">
                <x-ui.form-input name="password" type="password"
                                 :label="$user->exists ? 'Kata sandi baru (kosongkan bila tidak diganti)' : 'Kata sandi'"
                                 :required="! $user->exists"
                                 placeholder="Minimal 8 karakter" autocomplete="new-password" />
                <x-ui.form-input name="password_confirmation" label="Ulangi kata sandi" type="password"
                                 :required="! $user->exists"
                                 placeholder="Ulangi kata sandi" autocomplete="new-password" />
            </div>
        </div>

        <div class="form-side">
            <div class="panel">
                <h2>Peran & Status</h2>

                @if ($isSelf)
                    <div class="demo-box">
                        Ini akun Anda sendiri. Peran dan status akun sendiri terkunci
                        agar Anda tidak kehilangan akses admin.
                    </div>
                @endif

                <x-ui.form-select name="is_admin" label="Peran" required
                                  :options="[0 => 'Pelanggan', 1 => 'Administrator']"
                                  :value="$user->is_admin ? 1 : 0"
                                  :disabled="$isSelf" />
                <label class="check-row" style="margin-top:4px">
                    <input type="checkbox" name="is_active" value="1"
                           @checked(old('is_active', $user->is_active)) @disabled($isSelf)>
                    Akun aktif (bisa masuk)
                </label>
                <p style="color:var(--muted);font-size:13px;line-height:1.6;margin:12px 0 0">
                    Administrator dapat mengakses panel admin. Akun nonaktif tidak
                    bisa masuk, tetapi riwayat pesanannya tetap tersimpan.
                </p>
            </div>

            <button class="btn solid block btn-lg" type="submit">
                {{ $submitLabel }}
            </button>
            <a class="btn ghost block" href="{{ route('admin.users.index') }}">Batal</a>
        </div>
    </div>
</form>
