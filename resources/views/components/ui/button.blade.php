@props(['variant' => 'primary', 'size' => 'md', 'href' => null])
@php
    $base =
        'inline-flex items-center justify-center rounded-btn font-semibold transition focus:outline-none focus:ring-2 focus:ring-brand focus:ring-offset-2 disabled:opacity-50';
    $variants = [
        'primary' => 'bg-brand text-white hover:bg-brand-dark',
        'secondary' => 'bg-white text-brand border border-brand hover:bg-brand-soft',
        'danger' => 'bg-white text-danger border border-danger hover:bg-danger-soft',
    ];
    $sizes = ['sm' => 'px-3 py-1.5 text-sm', 'md' => 'px-5 py-2.5 text-sm'];
    $class = "$base {$variants[$variant]} {$sizes[$size]}";
@endphp
@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $class]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'submit', 'class' => $class]) }}>{{ $slot }}</button>
@endif
