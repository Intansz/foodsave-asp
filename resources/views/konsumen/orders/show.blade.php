<x-app-layout>
    @php
        $lokasi = $order->items->map(fn($i) => $i->product->location)->filter()->unique('location_id');
        $batas = $order->items->map(fn($i) => $i->product->pickup_deadline)->filter()->sort()->first();
    @endphp

    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('konsumen.orders.index') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-brand hover:text-brand-dark">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6" />
            </svg>
            Semua pesanan
        </a>

        <div class="mt-6 flex items-end justify-between gap-4">
            <div class="min-w-0">
                <p class="text-sm text-ink-soft">Nomor pesanan</p>
                <h1 class="break-all text-2xl font-bold text-ink sm:text-3xl">{{ $order->order_code }}</h1>
            </div>
            <x-ui.badge :status="$order->order_status" class="shrink-0 px-4 py-1.5 text-sm" />
        </div>

        <x-ui.card class="mt-6 p-5 sm:p-6">
            <h2 class="text-lg font-semibold text-ink">Status pesanan</h2>
            <div class="mt-5">
                <x-ui.stepper :status="$order->order_status" />
            </div>
        </x-ui.card>

        <x-ui.card class="mt-6 p-0">
            <div class="p-5 sm:p-6">
                <p class="text-sm text-ink-soft">Mitra</p>
                <h2 class="text-lg font-semibold text-ink">{{ $order->merchant->business_name }}</h2>
                <ul class="mt-4 space-y-2">
                    @foreach ($order->items as $item)
                        <li class="flex justify-between gap-4 text-ink">
                            <span>{{ $item->quantity }}x {{ $item->product->product_name }}</span>
                            <span>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="flex items-center justify-between border-t border-gray-200 p-5 sm:p-6">
                <span class="font-semibold text-ink">Total</span>
                <span
                    class="text-xl font-bold text-brand">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </x-ui.card>

        <x-ui.card class="mt-6 flex items-start gap-4 p-5 sm:p-6">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-btn bg-brand-soft text-brand">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11Z" />
                    <circle cx="12" cy="10" r="2.5" />
                </svg>
            </span>
            <div class="min-w-0">
                <h2 class="text-lg font-semibold text-ink">Lokasi pengambilan</h2>
                @foreach ($lokasi as $loc)
                    <p class="text-ink-soft">{{ $loc->address }}, {{ $loc->city }}</p>
                @endforeach
                @if ($batas)
                    <p class="mt-1 text-sm text-ink-soft">Ambil sebelum {{ $batas->translatedFormat('d M Y H:i') }}</p>
                @endif
            </div>
        </x-ui.card>

        <div class="mt-6 flex items-center gap-4 rounded-card bg-brand-soft p-4 text-sm text-ink-soft">
            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-btn bg-white text-brand">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"
                    aria-hidden="true">
                    <rect x="3" y="6" width="18" height="13" rx="2" />
                    <path stroke-linecap="round" d="M3 10h18M16 14.5h2" />
                </svg>
            </span>
            <p>Bayar <b class="text-ink">langsung kepada mitra</b> saat pengambilan. Status pesanan diperbarui oleh
                mitra.</p>
        </div>
    </div>
</x-app-layout>
