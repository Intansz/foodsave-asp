<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Makanan surplus</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($products as $p)
                    <a href="{{ route('catalog.show', $p->product_id) }}"
                        class="bg-white shadow-sm sm:rounded-lg p-4 block">
                        <div class="h-40 bg-gray-100 rounded mb-3 overflow-hidden">
                            @if ($p->photo_url)
                                <img src="{{ asset('storage/' . $p->photo_url) }}" alt="{{ $p->product_name }}"
                                    class="w-full h-full object-cover">
                            @endif
                        </div>
                        <div class="font-semibold">{{ $p->product_name }}</div>
                        <div class="text-sm text-gray-500">{{ $p->location->merchant->business_name }},
                            {{ $p->location->city }}</div>
                        <div class="mt-2"><s class="text-gray-400">Rp
                                {{ number_format($p->normal_price, 0, ',', '.') }}</s> <b>Rp
                                {{ number_format($p->discount_price, 0, ',', '.') }}</b></div>
                        <div class="text-sm text-gray-500">Sisa {{ $p->stock }} · ambil sebelum
                            {{ $p->pickup_deadline->format('H:i') }}</div>
                    </a>
                @empty
                    <p class="text-gray-500">Belum ada produk yang tersedia saat ini.</p>
                @endforelse
            </div>
            <div class="mt-6">{{ $products->links() }}</div>
        </div>
    </div>
</x-app-layout>
