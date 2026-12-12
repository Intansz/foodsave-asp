<x-app-layout>
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-ink">Produk saya</h1>
                <p class="mt-1 text-sm text-ink-soft">{{ auth()->user()->merchant?->business_name }}</p>
            </div>
            <x-ui.button :href="route('mitra.products.create')">+ Tambah produk</x-ui.button>
        </div>

        @if ($products->count())
            <div class="space-y-4">
                @foreach ($products as $p)
                    <x-ui.card class="flex flex-col gap-4 sm:flex-row sm:items-center">
                        <x-product-photo :product="$p" class="h-20 w-28 shrink-0 rounded-lg" />

                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-ink">{{ $p->product_name }}</p>
                            <p class="mt-0.5 text-sm text-ink-soft">
                                <span
                                    class="font-semibold text-brand">Rp{{ number_format($p->discount_price, 0, ',', '.') }}</span>
                                <span class="line-through">Rp{{ number_format($p->normal_price, 0, ',', '.') }}</span>
                                &middot; Stok {{ $p->stock }}
                            </p>
                            <p class="mt-0.5 text-xs text-ink-soft">{{ $p->category->category_name }} &middot; Ambil
                                sebelum {{ $p->pickup_deadline->format('d/m/Y H.i') }}</p>

                            <div class="mt-2 flex items-center gap-4 text-sm">
                                <a href="{{ route('mitra.products.edit', $p->product_id) }}"
                                    class="font-semibold text-brand hover:underline">Edit produk</a>
                                @if ($p->status === 'aktif')
                                    <form method="POST" action="{{ route('mitra.products.destroy', $p->product_id) }}"
                                        onsubmit="return confirm('Nonaktifkan produk ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="font-semibold text-danger hover:underline">Nonaktifkan</button>
                                    </form>
                                @endif
                            </div>
                        </div>

                        <x-ui.badge :status="$p->status" class="self-start" />
                    </x-ui.card>
                @endforeach
            </div>
            <div class="mt-6">{{ $products->links() }}</div>
        @else
            <x-ui.empty title="Belum ada produk" message="Tambahkan produk surplus pertamamu agar tampil di katalog.">
                <x-ui.button :href="route('mitra.products.create')">+ Tambah produk</x-ui.button>
            </x-ui.empty>
        @endif
    </div>
</x-app-layout>
