@props([
    'type' => 'success',
    'title' => 'Thông báo'
])

<div @class([
    'alert',
    'alert-success' => $type === 'success',
    'alert-warning' => $type === 'warning',
])>
    <strong>{{ $title }}:</strong>
    {{ $slot }}
</div>