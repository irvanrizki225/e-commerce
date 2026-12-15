<x-layouts.auth title="Masuk">
    <div class="auth-layout">
        <div class="auth-visual">
            <img src="{{ asset('images/hero/hero-1.jpg') }}" alt="Interior rumah modern">
            <div class="shade"></div>
            <div class="txt">
                <h2>Selamat datang kembali di {{ config('store.name') }}</h2>
                <p>Masuk untuk melacak pesanan, memakai voucher member, dan checkout lebih cepat.</p>
                <ul>
                    <li>✓ Gratis ongkir belanja di atas Rp500 ribu</li>
                    <li>✓ Cicilan 0% hingga 12 bulan</li>
                    <li>✓ Garansi resmi semua produk</li>
                </ul>
            </div>
        </div>

        <div class="auth-form">
            <h1>Masuk</h1>
            <p class="sub">Gunakan email dan kata sandi akun {{ config('store.name') }} Anda.</p>

            @if (app()->environment('local'))
                <div class="demo-box">
                    <b>Akun demo (hanya tampil di lokal)</b> — pelanggan <code>demo@bangunku.id</code> / <code>password</code> · admin <code>admin@bangunku.id</code> / <code>password</code>.
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <x-ui.form-input name="email" label="Email" type="email" required
                                 placeholder="email@contoh.id" autocomplete="email" />
                <x-ui.form-input name="password" label="Kata sandi" type="password" required
                                 placeholder="••••••••" autocomplete="current-password" />

                <div class="auth-row">
                    <label class="check-row">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        Ingat saya
                    </label>
                    <a href="#" data-toast="Fitur lupa kata sandi: hubungkan ke route password.request bawaan Laravel."
                       style="color:var(--navy);font-weight:800;font-size:14px">Lupa kata sandi?</a>
                </div>

                <button class="btn solid block btn-lg" type="submit">Masuk</button>
            </form>

            <p class="auth-switch">
                Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
            </p>
        </div>
    </div>
</x-layouts.auth>
