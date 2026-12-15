@props(['icon', 'label', 'value', 'hint' => null, 'href' => null])
@if ($href)
    <a class="stat-card" href="{{ $href }}">
        <span class="ic">{{ $icon }}</span>
        <span><b>{{ $value }}</b><small>{{ $label }}</small>
        @if ($hint)<em>{{ $hint }}</em>@endif</span>
    </a>
@else
    <div class="stat-card">
        <span class="ic">{{ $icon }}</span>
        <span><b>{{ $value }}</b><small>{{ $label }}</small>
        @if ($hint)<em>{{ $hint }}</em>@endif</span>
    </div>
@endif
