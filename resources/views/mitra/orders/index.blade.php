<x-app-layout>
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-ink">Pesanan masuk</h1>
                <p class="mt-1 text-sm text-ink-soft">{{ auth()->user()->merchant?->business_name }}</p>
            </div>
            <x-ui.button :href="route('mitra.products.index')" variant="secondary">Produk saya</x-ui.button>
        </div>

        @if ($orders->count())
            <div class="space-y-4">
                @foreach ($orders as $o)
                    <x-ui.card class="p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <a href="{{ route('mitra.orders.show', $o->order_id) }}"
                                    class="font-semibold text-ink hover:underline">Pesanan {{ $o->order_code }}</a>
                                <p class="text-sm text-ink-soft">{{ $o->user->name }}</p>
                            </div>
                            <x-ui.badge :status="$o->order_status" />
                        </div>

                        <ul class="mt-3 space-y-1 text-sm text-ink-soft">
                            @foreach ($o->items as $i)
                                <li>{{ $i->product->product_name }} &times; {{ $i->quantity }}</li>
                            @endforeach
                        </ul>

                        <div class="mt-4 border-t border-gray-200 pt-4">
                            <p class="text-sm text-ink-soft">Total Pesanan</p>
                            <p class="font-semibold text-ink">Rp{{ number_format($o->total_amount, 0, ',', '.') }}</p>
                        </div>

                        <div class="mt-4">
                            @include('mitra.orders._actions', ['o' => $o])
                        </div>
                    </x-ui.card>
                @endforeach
            </div>
            <div class="mt-6">{{ $orders->links() }}</div>
        @else
            <x-ui.empty title="Belum ada pesanan" message="Pesanan dari konsumen akan muncul di sini." />
        @endif
    </div>
</x-app-layout>
