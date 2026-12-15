<section id="brand">
    <x-ui.section-heading title="Promo Partner" />
    <div class="brands">
        @foreach (config('store.brands') as $brand)
            <span>{{ $brand }}</span>
        @endforeach
    </div>
</section>
