@props(['title' => 'Panel Admin'])
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="color-scheme" content="light">
    <link rel="icon" href="data:,">
    <title>{{ $title }} — Admin {{ config('store.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="admin-body">
    <div class="admin-shell">
        <aside class="admin-sidebar" id="adminSidebar">
            <a class="logo" href="{{ route('admin.dashboard') }}">
                {{ Str::before(config('store.name'), 'Ku') }}<span>{{ Str::after(config('store.name'), 'Bangun') }}</span>
                <small>PANEL ADMIN</small>
            </a>

            <nav class="admin-nav" aria-label="Menu admin">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'on' : '' }}">
                    <x-ui.icon name="grid" size="20" /> Dashboard
                </a>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'on' : '' }}">
                    <x-ui.icon name="bag" size="20" /> Produk
                </a>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'on' : '' }}">
                    <x-ui.icon name="tag" size="20" /> Kategori
                </a>
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'on' : '' }}">
                    <x-ui.icon name="receipt" size="20" /> Pesanan
                </a>
                <a href="{{ route('admin.reports.sales') }}" class="{{ request()->routeIs('admin.reports.*') ? 'on' : '' }}">
                    <x-ui.icon name="chart" size="20" /> Laporan Penjualan
                </a>
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'on' : '' }}">
                    <x-ui.icon name="users" size="20" /> Pengguna
                </a>
                <a href="{{ route('home') }}">
                    <x-ui.icon name="store" size="20" /> Lihat Toko
                </a>
            </nav>

            <div class="admin-user">
                <span class="avatar">{{ Str::upper(Str::substr(auth()->user()->name, 0, 1)) }}</span>
                <span>
                    <b>{{ auth()->user()->name }}</b>
                    <small>{{ auth()->user()->email }}</small>
                </span>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn ghost block" type="submit"><x-ui.icon name="logout" size="18" /> Keluar</button>
            </form>
        </aside>

        <div class="admin-backdrop" id="adminBackdrop"></div>

        <div class="admin-main">
            <header class="admin-topbar">
                <button class="icon-btn admin-menu-btn" type="button" data-admin-menu
                        aria-label="Buka menu admin" aria-expanded="false" aria-controls="adminSidebar"><x-ui.icon name="menu" /></button>
                <h1>{{ $title }}</h1>
                <span class="spacer"></span>
                @if (request()->routeIs('admin.dashboard', 'admin.products.*'))
                    <a class="btn solid" href="{{ route('admin.products.create') }}">+ Tambah Produk</a>
                @elseif (request()->routeIs('admin.users.*'))
                    <a class="btn solid" href="{{ route('admin.users.create') }}">+ Tambah Pengguna</a>
                @elseif (request()->routeIs('admin.categories.*'))
                    <a class="btn solid" href="{{ route('admin.categories.create') }}">+ Tambah Kategori</a>
                @endif
            </header>

            @if (session('success') || session('error'))
                <x-ui.alert :type="session('success') ? 'success' : 'error'">
                    {{ session('success') ?? session('error') }}
                </x-ui.alert>
            @endif

            {{ $slot }}
        </div>
    </div>

    <x-ui.confirm-dialog />
    <div class="toast" id="toast" role="status" aria-live="polite"
         data-toast="{{ session('success') ?? session('error') ?? '' }}"></div>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
