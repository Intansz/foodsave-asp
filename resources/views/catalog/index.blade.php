<x-app-layout>
    @php
        $adaFilter = collect(['q', 'category', 'province', 'city', 'min_price', 'max_price'])->contains(
            fn($k) => request()->filled($k),
        );
        $pesanKosong =
            request()->filled('city') || request()->filled('province')
                ? 'Belum ada produk atau mitra di wilayah ini.'
                : ($adaFilter
                    ? 'Coba ubah kata kunci atau reset filter.'
                    : 'Belum ada produk yang tersedia saat ini.');
    @endphp

    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-ink">Jelajahi Makanan</h1>
            <p class="mt-1 text-sm text-ink-soft">{{ $products->total() }} makanan tersedia</p>
        </div>

        <form method="GET" action="{{ route('catalog.index') }}">
            <div class="flex items-center gap-3 rounded-card bg-white p-2 pl-4 shadow-card">
                <svg class="h-5 w-5 shrink-0 text-ink-soft" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    stroke-width="2" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path stroke-linecap="round" d="m20 20-3.5-3.5" />
                </svg>
                <label for="q" class="sr-only">Cari makanan</label>
                <input id="q" name="q" value="{{ request('q') }}" placeholder="Cari makanan"
                    class="min-w-0 flex-1 border-0 bg-transparent p-0 text-ink placeholder:text-ink-soft focus:ring-0">
                <x-ui.button>Cari</x-ui.button>
            </div>

            <div class="mt-6 grid gap-6 lg:grid-cols-[18rem_1fr]">
                <aside class="h-fit rounded-card bg-white p-5 shadow-card">
                    <h2 class="text-lg font-semibold text-ink">Filter</h2>

                    <div class="mt-4 space-y-4">
                        <x-ui.field label="Kategori" name="category">
                            <x-ui.select id="category" name="category">
                                <option value="">Semua kategori</option>
                                @foreach ($categories as $c)
                                    <option value="{{ $c->category_id }}" @selected(request('category') == $c->category_id)>
                                        {{ $c->category_name }}</option>
                                @endforeach
                            </x-ui.select>
                        </x-ui.field>

                        <x-ui.field label="Provinsi" name="province">
                            <x-ui.select id="province" name="province">
                                <option value="">Semua provinsi</option>
                                @foreach ($provinces as $prov)
                                    <option value="{{ $prov }}" @selected(request('province') === $prov)>{{ $prov }}
                                    </option>
                                @endforeach
                            </x-ui.select>
                        </x-ui.field>

                        <x-ui.field label="Kota" name="city">
                            <x-ui.select id="city" name="city">
                                <option value="">Semua kota</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}
                                    </option>
                                @endforeach
                            </x-ui.select>
                        </x-ui.field>

                        <div class="grid grid-cols-2 gap-3">
                            <x-ui.field label="Harga min (Rp)" name="min_price">
                                <x-ui.input id="min_price" type="number" name="min_price" min="0"
                                    :value="request('min_price')" />
                            </x-ui.field>
                            <x-ui.field label="Harga maks (Rp)" name="max_price">
                                <x-ui.input id="max_price" type="number" name="max_price" min="0"
                                    :value="request('max_price')" />
                            </x-ui.field>
                        </div>
                    </div>

                    <div class="mt-5 flex gap-2">
                        <x-ui.button class="flex-1">Terapkan</x-ui.button>
                        <x-ui.button :href="route('catalog.index')" variant="secondary" class="flex-1">Reset</x-ui.button>
                    </div>
                </aside>

                <section>
                    @if ($products->count())
                        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                            @foreach ($products as $p)
                                <x-product-card :product="$p" />
                            @endforeach
                        </div>
                        <div class="mt-6">{{ $products->links() }}</div>
                    @else
                        <x-ui.empty title="Makanan tidak ditemukan" :message="$pesanKosong">
                            @if ($adaFilter)
                                <x-ui.button :href="route('catalog.index')">Reset filter</x-ui.button>
                            @endif
                        </x-ui.empty>
                    @endif
                </section>
            </div>
        </form>
    </div>
</x-app-layout>
