@props(['products'])
<section class="flash" id="flash">
    <div class="head">
        <h2>⚡ Flash Sale</h2>
        <div class="count" aria-label="Hitung mundur flash sale">
            <span id="cdH">00</span>:<span id="cdM">00</span>:<span id="cdS">00</span>
        </div>
        <span class="note">Berakhir tengah malam ini</span>
    </div>
    <div class="grid">
        @foreach ($products as $product)
            <x-store.product-card :product="$product" />
        @endforeach
    </div>
</section>
