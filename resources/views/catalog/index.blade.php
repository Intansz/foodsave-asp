<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Makanan surplus</h2>
    </x-slot>
    <div class="py-12">
        <form method="GET" action="{{ route('catalog.index') }}"
            class="bg-white p-4 shadow-sm sm:rounded-lg mb-6 grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-7 gap-3">
            <input name="q" value="{{ request('q') }}" placeholder="Cari makanan" class="border-gray-300 rounded-md">
            <select name="category" class="border-gray-300 rounded-md">
                <option value="">Semua kategori</option>
                @foreach ($categories as $c)
                    <option value="{{ $c->category_id }}" @selected(request('category') == $c->category_id)>{{ $c->category_name }}</option>
                @endforeach
            </select>
            <select name="province" class="border-gray-300 rounded-md">
                <option value="">Semua provinsi</option>
                @foreach ($provinces as $prov)
                    <option value="{{ $prov }}" @selected(request('province') === $prov)>{{ $prov }}</option>
                @endforeach
            </select>
            <select name="city" class="border-gray-300 rounded-md">
                <option value="">Semua kota</option>
                @foreach ($cities as $city)
                    <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>
                @endforeach
            </select>
            <input name="min_price" type="number" value="{{ request('min_price') }}" placeholder="Harga min (Rp)"
                class="border-gray-300 rounded-md">
            <input name="max_price" type="number" value="{{ request('max_price') }}" placeholder="Harga maks (Rp)"
                class="border-gray-300 rounded-md">
            <x-primary-button>Cari</x-primary-button>
        </form>
        @if ($errors->has('min_price') || $errors->has('max_price'))
            <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">
                {{ $errors->first('max_price') ?: $errors->first('min_price') }}
            </div>
        @endif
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
                    <p class="text-gray-500">
                        @if (request()->filled('city') || request()->filled('province'))
                            Belum ada produk atau mitra di wilayah ini.
                        @else
                            Belum ada produk yang tersedia saat ini.
                        @endif
                    </p>
                @endforelse
            </div>
            <div class="mt-6">{{ $products->links() }}</div>
        </div>
    </div>
</x-app-layout>
