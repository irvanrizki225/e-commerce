@props(['name' => 'quantity', 'value' => 1, 'max' => 999])
<div class="qty-picker" data-qty-picker>
    <button type="button" data-qty-minus aria-label="Kurangi jumlah">−</button>
    <input type="number" name="{{ $name }}" value="{{ $value }}" min="1" max="{{ $max }}"
           aria-label="Jumlah" inputmode="numeric">
    <button type="button" data-qty-plus aria-label="Tambah jumlah">+</button>
</div>
