@props(['active'])

@php
    $classes = $active 
                ? 'nav-link active text-white'
                : 'nav-link text-white text-opacity-75 hover:text-opacity-100';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
