<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pesanan masuk</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th class="px-4 py-3">Pemesan</th>
                            <th class="px-4 py-3">Isi</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($orders as $o)
                            <tr class="border-t">
                                <td class="px-4 py-3"><a class="text-indigo-600"
                                        href="{{ route('mitra.orders.show', $o->order_id) }}">{{ $o->order_code }}</a>
                                </td>
                                <td class="px-4 py-3">{{ $o->user->name }}</td>
                                <td class="px-4 py-3">
                                    @foreach ($o->items as $i)
                                        {{ $i->product->product_name }} × {{ $i->quantity }}@if (!$loop->last)
                                            ,
                                        @endif
                                    @endforeach
                                </td>
                                <td class="px-4 py-3">Rp {{ number_format($o->total_amount, 0, ',', '.') }}</td>
                                <td class="px-4 py-3">{{ $o->order_status }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        @if ($o->order_status === 'dipesan')
                                            <form method="POST"
                                                action="{{ route('mitra.orders.update', $o->order_id) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="action" value="next">
                                                <button class="px-3 py-1 bg-indigo-600 text-white rounded">Tandai
                                                    disiapkan</button>
                                            </form>
                                        @elseif ($o->order_status === 'disiapkan')
                                            <form method="POST"
                                                action="{{ route('mitra.orders.update', $o->order_id) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="action" value="next">
                                                <button class="px-3 py-1 bg-green-600 text-white rounded">Tandai
                                                    selesai</button>
                                            </form>
                                        @endif
                                        @if (in_array($o->order_status, ['dipesan', 'disiapkan']))
                                            <form method="POST"
                                                action="{{ route('mitra.orders.update', $o->order_id) }}"
                                                onsubmit="return confirm('Batalkan pesanan ini?')">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="action" value="cancel">
                                                <button
                                                    class="px-3 py-1 bg-red-600 text-white rounded">Batalkan</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada pesanan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $orders->links() }}</div>
            </div>
        </div>
    </x-app-layout>
