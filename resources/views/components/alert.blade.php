@props(['type' => 'info'])

@php
    if ($type === 'success') {
        $style = 'background:#d1fae5; color:#065f46;';
    } elseif ($type === 'danger') {
        $style = 'background:#fee2e2; color:#991b1b;';
    } else {
        $style = 'background:#bfdbfe; color:#1e3a8a;';
    }
@endphp

<div style="padding:10px; border-radius:6px; {{ $style }}; margin-bottom:10px;">
    {{ $slot }}
</div>
