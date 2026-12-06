@props(['product'])
<div {{ $attributes->merge(['class' => 'relative overflow-hidden bg-brand-soft']) }}>
    @if ($product->photo_url)
        <img src="{{ asset('storage/' . $product->photo_url) }}" alt="{{ $product->product_name }}"
            class="h-full w-full object-cover">
    @else
        <div class="flex h-full w-full items-center justify-center text-brand/40" role="img"
            aria-label="Foto belum tersedia">
            <svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"
                aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M20 4C10 4 5 10 5 17c0 1 .2 2 .5 3 .9.3 2 .5 3 .5C15 20.5 20 15 20 4z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M5.5 20C8 14 12 10 16 8" />
            </svg>
        </div>
    @endif
</div>
