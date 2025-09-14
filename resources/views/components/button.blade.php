@props(['type' => 'primary'])

@php
    $classes = $type === 'danger' ? 'btn btn-danger' : 'btn btn-primary';
@endphp

<button {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>
