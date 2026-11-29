<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Produk saya</h2>
            <a href="{{ route('mitra.products.create') }}"
                class="text-sm bg-gray-800 text-white px-4 py-2 rounded-md">Tambah produk</a>
        </div>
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
                            <th class="p-3">Produk</th>
                            <th class="p-3">Kategori</th>
                            <th class="p-3">Harga</th>
                            <th class="p-3">Stok</th>
                            <th class="p-3">Batas ambil</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($products as $p)
                            <tr class="border-t">
                                <td class="p-3">{{ $p->product_name }}</td>
                                <td class="p-3">{{ $p->category->category_name }}</td>
                                <td class="p-3"><s>{{ number_format($p->normal_price, 0, ',', '.') }}</s>
                                    {{ number_format($p->discount_price, 0, ',', '.') }}</td>
                                <td class="p-3">{{ $p->stock }}</td>
                                <td class="p-3">{{ $p->pickup_deadline->format('d M Y H:i') }}</td>
                                <td class="p-3">{{ $p->status }}</td>
                                <td class="p-3 flex gap-3">
                                    <a class="text-indigo-600"
                                        href="{{ route('mitra.products.edit', $p->product_id) }}">Ubah</a>
                                    @if ($p->status === 'aktif')
                                        <form method="POST"
                                            action="{{ route('mitra.products.destroy', $p->product_id) }}"
                                            onsubmit="return confirm('Nonaktifkan produk ini?')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-600">Nonaktifkan</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-gray-500">Belum ada produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $products->links() }}</div>
        </div>
    </div>
</x-app-layout>
