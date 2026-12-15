@props(['status', 'label' => null])
<span {{ $attributes->merge(['class' => 'status-badge st-'.$status]) }}>
    {{ $label ?? \Illuminate\Support\Str::title(str_replace('-', ' ', $status)) }}
</span>
