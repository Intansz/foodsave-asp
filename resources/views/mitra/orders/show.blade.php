<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pesanan {{ $order->order_code }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-3">
                <p>Pemesan: <b>{{ $order->user->name }}</b> · HP {{ $order->user->phone ?? '-' }}</p>
                <p>Status: <x-ui.badge :status="$order->order_status" /></p>
                <ul class="divide-y">
                    @foreach ($order->items as $item)
                        <li class="py-2">
                            <div class="flex justify-between">
                                <span>{{ $item->product->product_name }} × {{ $item->quantity }}</span>
                                <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="text-sm text-gray-500">Pickup: {{ $item->product->location->address }},
                                {{ $item->product->location->city }}</div>
                        </li>
                    @endforeach
                </ul>
                <p class="text-right font-semibold">Total Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
                <a href="{{ route('mitra.orders.index') }}" class="text-sm text-gray-600">Kembali ke daftar</a>
            </div>
        </div>
    </div>
</x-app-layout>
