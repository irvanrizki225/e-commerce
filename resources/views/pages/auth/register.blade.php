<x-layouts.auth title="Daftar">
    <div class="auth-layout">
        <div class="auth-visual">
            <img src="{{ asset('images/hero/hero-2.jpg') }}" alt="Kamar mandi modern">
            <div class="shade"></div>
            <div class="txt">
                <h2>Jadi member {{ config('store.name') }}</h2>
                <p>Daftar gratis dan nikmati promo khusus member, poin belanja, dan prioritas stok material proyek.</p>
                <ul>
                    <li>✓ Voucher selamat datang untuk member baru</li>
                    <li>✓ Harga spesial kontraktor & developer</li>
                    <li>✓ Konsultasi renovasi gratis</li>
                </ul>
            </div>
        </div>

        <div class="auth-form">
            <h1>Daftar Akun</h1>
            <p class="sub">Isi data di bawah ini, akun langsung aktif tanpa verifikasi email.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <x-ui.form-input name="name" label="Nama lengkap" required
                                 placeholder="Nama Anda" autocomplete="name" />
                <x-ui.form-input name="email" label="Email" type="email" required
                                 placeholder="email@contoh.id" autocomplete="email" />
                <x-ui.form-input name="password" label="Kata sandi" type="password" required
                                 placeholder="Minimal 8 karakter" autocomplete="new-password" />
                <x-ui.form-input name="password_confirmation" label="Ulangi kata sandi" type="password" required
                                 placeholder="Ulangi kata sandi" autocomplete="new-password" />

                <button class="btn solid block btn-lg" type="submit" style="margin-top:8px">
                    Daftar Sekarang
                </button>
                <p class="muted-note" style="font-size:13px;text-align:center">
                    Dengan mendaftar, Anda menyetujui syarat &amp; ketentuan serta kebijakan privasi {{ config('store.name') }}.
                </p>
            </form>

            <p class="auth-switch">
                Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
            </p>
        </div>
    </div>
</x-layouts.auth>
