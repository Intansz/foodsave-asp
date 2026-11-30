<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pesanan saya</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="p-3">Kode</th>
                            <th class="p-3">Mitra</th>
                            <th class="p-3">Lokasi pickup</th>
                            <th class="p-3">Total</th>
                            <th class="p-3">Status</th>
                            <th class="p-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $o)
                            <tr class="border-t">
                                <td class="p-3">{{ $o->order_code }}</td>
                                <td class="p-3">{{ $o->merchant->business_name }}</td>
                                <td class="p-3">
                                    @foreach ($o->items->map(fn($i) => $i->product->location)->unique('location_id') as $loc)
                                        <div>{{ $loc->address }}, {{ $loc->city }}</div>
                                    @endforeach
                                </td>
                                <td class="p-3">Rp {{ number_format($o->total_amount, 0, ',', '.') }}</td>
                                <td class="p-3">{{ $o->order_status }}</td>
                                <td class="p-3"><a class="text-indigo-600"
                                        href="{{ route('konsumen.orders.show', $o->order_id) }}">Detail</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-500">Belum ada pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
