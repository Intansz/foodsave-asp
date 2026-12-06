<x-app-layout>
    @php
        $deadline = $product->pickup_deadline;
        $hari = $deadline->isToday() ? 'Hari ini' : ($deadline->isTomorrow() ? 'Besok' : $deadline->format('d/m/Y'));
        $adalahKonsumen = auth()->check() && auth()->user()->hasRole('konsumen');
    @endphp

    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('catalog.index') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-brand-dark hover:underline">&larr; Kembali
            ke makanan</a>

        <div class="mt-6 grid gap-8 md:grid-cols-2">
            <x-product-photo :product="$product" class="aspect-[4/3] w-full rounded-card" />

            <div>
                <p class="text-sm font-semibold text-brand-dark">{{ $product->category->category_name }}</p>
                <h1 class="mt-1 text-3xl font-bold text-ink">{{ $product->product_name }}</h1>
                <p class="mt-1 text-sm text-ink-soft">{{ $product->location->merchant->business_name }} &middot;
                    {{ $product->location->city }}</p>

                <p class="mt-4 flex items-baseline gap-3">
                    <span
                        class="text-3xl font-bold text-brand-dark">Rp{{ number_format($product->discount_price, 0, ',', '.') }}</span>
                    <span
                        class="text-ink-soft line-through">Rp{{ number_format($product->normal_price, 0, ',', '.') }}</span>
                </p>

                <div class="mt-5 grid grid-cols-2 gap-3">
                    <x-ui.card>
                        <p class="text-sm text-ink-soft">Stok tersedia</p>
                        <span
                            class="mt-2 inline-flex rounded-full bg-sand px-3 py-1 text-sm font-semibold text-warn">Sisa
                            {{ $product->stock }}</span>
                    </x-ui.card>
                    <x-ui.card>
                        <p class="text-sm text-ink-soft">Waktu pengambilan</p>
                        <p class="mt-2 font-semibold text-ink">{{ $hari }}, sebelum
                            {{ $deadline->format('H.i') }}</p>
                    </x-ui.card>
                </div>

                @if (filled($product->description))
                    <h2 class="mt-6 text-lg font-semibold text-ink">Deskripsi makanan</h2>
                    <p class="mt-1 text-ink-soft">{{ $product->description }}</p>
                @endif

                <div class="mt-5 rounded-card bg-brand-soft px-4 py-3 text-sm text-ink-soft">
                    Bayar <b>langsung kepada mitra</b> saat pengambilan. Status pesanan diperbarui oleh mitra.
                </div>

                @if ($adalahKonsumen)
                    <form method="POST" action="{{ route('konsumen.orders.store', $product->product_id) }}"
                        class="mt-6" x-data="{ qty: 1, max: {{ (int) $product->stock }}, price: {{ (int) $product->discount_price }} }">
                        @csrf
                        <input type="hidden" name="quantity" value="1" :value="qty">
                        <div class="flex flex-wrap items-center gap-3">
                            <div class="inline-flex items-center rounded-btn border border-gray-300 bg-white">
                                <button type="button" @click="qty = Math.max(1, qty - 1)"
                                    class="px-4 py-2 text-lg font-semibold text-ink"
                                    aria-label="Kurangi jumlah">-</button>
                                <span class="w-8 text-center font-semibold text-ink" x-text="qty">1</span>
                                <button type="button" @click="qty = Math.min(max, qty + 1)"
                                    class="px-4 py-2 text-lg font-semibold text-ink"
                                    aria-label="Tambah jumlah">+</button>
                            </div>
                            <x-ui.button class="flex-1">Pesan Sekarang &middot; Rp<span
                                    x-text="(qty * price).toLocaleString('id-ID')">{{ number_format($product->discount_price, 0, ',', '.') }}</span></x-ui.button>
                        </div>
                        @error('quantity')
                            <p class="mt-2 text-sm text-danger">{{ $message }}</p>
                        @enderror
                    </form>
                @elseif (!auth()->check())
                    <div class="mt-6 flex flex-wrap items-center gap-3">
                        <x-ui.button :href="route('login')">Masuk untuk memesan</x-ui.button>
                        <p class="text-sm text-ink-soft">Belum punya akun? <a
                                class="font-semibold text-brand-dark hover:underline"
                                href="{{ route('register') }}">Daftar</a></p>
                    </div>
                @else
                    <p class="mt-6 text-sm text-ink-soft">Masuk sebagai konsumen untuk memesan.</p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
