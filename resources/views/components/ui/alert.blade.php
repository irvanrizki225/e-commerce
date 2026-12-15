@props(['type' => 'success'])
<div class="alert {{ $type }}" role="status">
    <span>{{ $type === 'success' ? '✅' : '⚠️' }}</span>
    <span>{{ $slot }}</span>
</div>
