<!-- Current: "bg-gray-900 text-white", Default: "text-gray-300 hover:bg-white/5 hover:text-white" -->
{{-- rounded-md px-3 py-2 text-sm font-medium --}}
@props(['href', 'current' => false, 'ariaCurrent' => false])

@php
    // $classes = $current ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-white/5 hover:text-white';
    $classes = '';
    if ($current == true) {
        $classes = 'bg-gray-900 text-white';
        $ariaCurrent = 'page';
    } else {
        $classes = 'text-gray-300 hover:bg-white/5 hover:text-white';
    }
@endphp

<a href="{{ $href }}"
    {{ $attributes->merge(['class' => 'rounded-md px-3 py-2 text-sm font-medium ' . $classes, 'aria-current' => $ariaCurrent]) }}>
    {{ $slot }}
</a>
