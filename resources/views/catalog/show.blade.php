<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $product->product_name }}</h2>
    </x-slot>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-3">
                @if ($product->photo_url)
                    <img src="{{ asset('storage/' . $product->photo_url) }}" alt="{{ $product->product_name }}"
                        class="w-full max-h-72 object-cover rounded">
                @endif
                <p>{{ $product->description }}</p>
                <p class="text-sm text-gray-600">Kategori: {{ $product->category->category_name }}</p>
                <p class="text-sm text-gray-600">Mitra: {{ $product->location->merchant->business_name }},
                    {{ $product->location->address }}, {{ $product->location->city }}</p>
                <p><s class="text-gray-400">Rp {{ number_format($product->normal_price, 0, ',', '.') }}</s> <b
                        class="text-lg">Rp {{ number_format($product->discount_price, 0, ',', '.') }}</b></p>
                <p class="text-sm">Stok {{ $product->stock }} · ambil sebelum
                    {{ $product->pickup_deadline->format('d M Y H:i') }}</p>

                @if (auth()->check() && auth()->user()->hasRole('konsumen'))
                    <form method="POST" action="{{ route('konsumen.orders.store', $product->product_id) }}"
                        class="flex items-end gap-3 pt-3">
                        @csrf
                        <div>
                            <x-input-label for="quantity" value="Jumlah" />
                            <x-text-input id="quantity" name="quantity" type="number" min="1"
                                max="{{ $product->stock }}" value="1" class="mt-1 w-24" required />
                        </div>
                        <x-primary-button>Pesan</x-primary-button>
                    </form>
                    <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
                @else
                    @guest
                        <div class="flex flex-wrap items-center gap-3 pt-3">
                            <x-ui.button :href="route('login')">Masuk untuk memesan</x-ui.button>
                            <p class="text-sm text-gray-500">Belum punya akun? <a class="underline"
                                    href="{{ route('register') }}">Daftar</a></p>
                        </div>
                    @else
                        <p class="text-sm text-gray-500">Masuk sebagai konsumen untuk memesan.</p>
                    @endguest
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
