@props(['category'])
<a class="cat" href="{{ route('products.index', ['kategori' => $category->slug]) }}">
    <img src="{{ asset($category->image) }}" alt="{{ $category->name }}" loading="lazy">
    <small>{{ $category->note }}</small>
    <b>{{ $category->name }}</b>
</a>
