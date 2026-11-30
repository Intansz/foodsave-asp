<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pesanan {{ $order->order_code }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-3">
                <p>Mitra: <b>{{ $order->merchant->business_name }}</b></p>
                <p>Status: <b>{{ $order->order_status }}</b></p>
                <ul class="divide-y">
                    @foreach ($order->items as $item)
                        <li class="py-2">
                            <div class="flex justify-between">
                                <span>{{ $item->product->product_name }} × {{ $item->quantity }}</span>
                                <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="text-sm text-gray-500">
                                Ambil di {{ $item->product->location->address }}, {{ $item->product->location->city }}
                                sebelum {{ $item->product->pickup_deadline->format('d M Y H:i') }}
                            </div>
                        </li>
                    @endforeach
                </ul>
                <p class="text-right font-semibold">Total Rp {{ number_format($order->total_amount, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
