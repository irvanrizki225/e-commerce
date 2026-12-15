@props(['icon' => '🔍', 'title', 'message' => null])
<div class="empty">
    <span class="empty-icon">{{ $icon }}</span>
    <b>{{ $title }}</b>
    @if ($message)
        <p class="mb-18" style="margin-top:0">{{ $message }}</p>
    @endif
    {{ $slot }}
</div>
