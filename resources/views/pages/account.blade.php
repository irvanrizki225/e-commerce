<x-layouts.app title="Akun Saya">
    <div class="page">
        <x-ui.breadcrumb :items="['Beranda' => route('home'), 'Akun Saya' => null]" />
        <div class="page-head">
            <h1>Halo, {{ $user->name }} 👋</h1>
            <p>Kelola profil dan pantau pesanan Anda.</p>
        </div>

        <div class="account-grid">
            <div class="panel">
                <h2>Profil</h2>
                <div class="row"><span>Nama</span><b>{{ $user->name }}</b></div>
                <div class="row"><span>Email</span><b>{{ $user->email }}</b></div>
                <div class="row"><span>Member sejak</span><b>{{ $user->created_at->translatedFormat('d F Y') }}</b></div>
                <div class="stack-sm mt-18">
                    @if ($user->is_admin)
                        <a class="btn solid block" href="{{ route('admin.dashboard') }}"><x-ui.icon name="grid" size="18" /> Panel Admin</a>
                    @endif
                    <a class="btn ghost block" href="{{ route('wishlist.index') }}"><x-ui.icon name="heart" size="18" /> Wishlist Saya</a>
                    <a class="btn ghost block" href="{{ route('cart.index') }}"><x-ui.icon name="cart" size="18" /> Keranjang Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn danger block" type="submit">Keluar</button>
                    </form>
                </div>
            </div>

            <div class="panel">
                <h2>Pesanan Terakhir</h2>
                @forelse ($orders as $order)
                    <div class="order-card">
                        <div class="head">
                            <span class="number">{{ $order->number }}</span>
                            <x-ui.status-badge :status="$order->status" />
                        </div>
                        <ul>
                            @foreach ($order->items as $item)
                                <li>{{ $item->product_name }} × {{ $item->quantity }} — {{ \App\Support\Money::format($item->subtotal) }}</li>
                            @endforeach
                        </ul>
                        <div class="row total">
                            <span>{{ $order->created_at->translatedFormat('d M Y, H:i') }} · {{ $order->payment_label }}</span>
                            <span>{{ $order->formatted_total }}</span>
                        </div>
                    </div>
                @empty
                    <x-ui.empty-state icon="🧾" title="Belum ada pesanan"
                                      message="Pesanan yang Anda buat akan tampil di sini.">
                        <a class="btn solid" href="{{ route('products.index') }}">Mulai Belanja</a>
                    </x-ui.empty-state>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts.app>
