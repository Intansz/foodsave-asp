<x-app-layout>
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('mitra.orders.index') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-brand hover:underline">&larr; Semua
            pesanan</a>

        <div class="mt-6 flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="text-sm text-ink-soft">Nomor pesanan</p>
                <h1 class="text-2xl font-bold text-ink">{{ $order->order_code }}</h1>
            </div>
            <x-ui.badge :status="$order->order_status" />
        </div>

        <x-ui.card class="mt-6 p-5">
            <p class="text-sm text-ink-soft">Pemesan</p>
            <p class="font-semibold text-ink">{{ $order->user->name }}</p>
            @if ($order->user->phone)
                <p class="mt-1 text-sm text-ink-soft">HP <a href="tel:{{ $order->user->phone }}"
                        class="font-semibold text-brand hover:underline">{{ $order->user->phone }}</a></p>
            @endif
        </x-ui.card>

        <x-ui.card class="mt-4 p-5">
            <ul class="divide-y divide-gray-200">
                @foreach ($order->items as $item)
                    <li class="py-3 first:pt-0">
                        <div class="flex justify-between gap-4">
                            <span class="text-ink">{{ $item->product->product_name }} &times;
                                {{ $item->quantity }}</span>
                            <span
                                class="font-semibold text-ink">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                        <p class="mt-1 text-sm text-ink-soft">Pengambilan: {{ $item->product->location->address }},
                            {{ $item->product->location->city }}</p>
                    </li>
                @endforeach
            </ul>
            <div class="mt-2 flex justify-between border-t border-gray-200 pt-4">
                <span class="font-semibold text-ink">Total</span>
                <span
                    class="text-lg font-bold text-brand">Rp{{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </x-ui.card>

        <div class="mt-6">
            @include('mitra.orders._actions', ['o' => $order])
        </div>

        <div class="mt-6 rounded-card bg-brand-soft px-4 py-3 text-sm text-ink-soft">
            Konsumen membayar <b>langsung kepada Anda</b> saat pengambilan.
        </div>
    </div>
</x-app-layout>
