@props(['type' => 'error', 'message'])

<div class="{{ $type === 'success' ? 'success' : 'error' }}">
    {{ $message }}
</div>
