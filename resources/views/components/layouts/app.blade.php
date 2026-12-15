@props(['title' => null, 'description' => null])
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="color-scheme" content="light">
    <meta name="description" content="{{ $description ?? config('store.name').' — supermarket bahan bangunan: semen, cat, keramik, sanitary, perkakas, dan elektronik rumah.' }}">
    <link rel="icon" href="data:,">
    <title>{{ $title ? $title.' — '.config('store.name') : config('store.name').' — Supermarket Bahan Bangunan' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <x-store.topbar />
    <x-store.header :cart-count="$cartCount" :wishlist-count="$wishlistCount" :current-store="$currentStore" />

    <main class="wrap">
        @if (session('success') || session('error'))
            <x-ui.alert :type="session('success') ? 'success' : 'error'">
                {{ session('success') ?? session('error') }}
            </x-ui.alert>
        @endif

        {{ $slot }}
    </main>

    <x-store.footer :categories="$navCategories" />
    <x-store.bottom-nav :cart-count="$cartCount" />

    <x-ui.confirm-dialog />
    <div class="toast" id="toast" role="status" aria-live="polite"
         data-toast="{{ session('success') ?? session('error') ?? '' }}"></div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
