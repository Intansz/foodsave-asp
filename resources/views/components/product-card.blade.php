@props(['product'])
@php
    $deadline = $product->pickup_deadline;
    $hari = $deadline->isToday() ? 'Hari ini' : ($deadline->isTomorrow() ? 'Besok' : $deadline->format('d/m/Y'));
@endphp
<a href="{{ route('catalog.show', $product->product_id) }}"
    class="group block overflow-hidden rounded-card bg-white shadow-card transition hover:shadow-md focus:outline-none focus:ring-2 focus:ring-brand">
    <x-product-photo :product="$product" class="h-44 w-full" />
    <div class="p-4">
        <h3 class="font-semibold text-ink">{{ $product->product_name }}</h3>
        <p class="mt-1 text-sm text-ink-soft">{{ $product->location->merchant->business_name }} &middot;
            {{ $product->location->city }}</p>
        <p class="mt-3 flex items-baseline gap-2">
            <span
                class="text-lg font-bold text-brand-dark">Rp{{ number_format($product->discount_price, 0, ',', '.') }}</span>
            <span
                class="text-sm text-ink-soft line-through">Rp{{ number_format($product->normal_price, 0, ',', '.') }}</span>
        </p>
        <div class="mt-3 flex items-center justify-between gap-2 text-sm">
            <span class="rounded-full bg-sand px-3 py-1 font-semibold text-warn">Sisa {{ $product->stock }}</span>
            <span class="text-ink-soft">{{ $hari }}, sebelum {{ $deadline->format('H.i') }}</span>
        </div>
    </div>
</a>
