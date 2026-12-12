<x-app-layout>
    @php
        $kelompok = fn($o) => match ($o->order_status) {
            'selesai' => 'selesai',
            'dibatalkan' => 'dibatalkan',
            default => 'berlangsung',
        };
        $hitung = $orders->countBy($kelompok);
        $daftarTab = [
            'semua' => 'Semua',
            'berlangsung' => 'Berlangsung',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];
    @endphp

    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8" x-data="{ tab: 'semua' }">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-ink">Pesanan Saya</h1>
            <p class="mt-1 text-sm text-ink-soft">Lihat riwayat dan status pesanan kamu</p>
        </div>

        @if ($orders->isEmpty())
            <x-ui.empty title="Belum ada pesanan" message="Pesanan yang kamu buat akan muncul di sini.">
                <x-ui.button :href="route('catalog.index')">Jelajahi makanan</x-ui.button>
            </x-ui.empty>
        @else
            <div class="mb-6 inline-flex max-w-full gap-1 overflow-x-auto rounded-card bg-white p-1.5 shadow-card"
                role="tablist">
                @foreach ($daftarTab as $kunci => $nama)
                    <button type="button" role="tab" @click="tab = '{{ $kunci }}'"
                        :aria-selected="tab === '{{ $kunci }}'"
                        :class="tab === '{{ $kunci }}' ? 'bg-brand text-white' : 'text-ink hover:bg-brand-soft'"
                        class="shrink-0 rounded-btn px-5 py-2 text-sm font-semibold transition">{{ $nama }}</button>
                @endforeach
            </div>

            <div class="space-y-4">
                @foreach ($orders as $o)
                    <x-ui.card class="p-5 sm:p-6" x-show="tab === 'semua' || tab === '{{ $kelompok($o) }}'">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm text-ink-soft">{{ $o->order_code }}</p>
                                <h2 class="truncate text-lg font-semibold text-ink">{{ $o->merchant->business_name }}
                                </h2>
                            </div>
                            <x-ui.badge :status="$o->order_status" class="shrink-0" />
                        </div>

                        <ul class="mt-4 space-y-1 text-sm text-ink-soft">
                            @foreach ($o->items as $item)
                                <li>{{ $item->quantity }}x {{ $item->product->product_name }}</li>
                            @endforeach
                        </ul>

                        <div class="mt-5 flex items-end justify-between gap-3">
                            <div>
                                <p class="text-xs text-ink-soft">Total Pesanan</p>
                                <p class="text-xl font-bold text-brand">
                                    Rp{{ number_format($o->total_amount, 0, ',', '.') }}</p>
                            </div>
                            <a href="{{ route('konsumen.orders.show', $o->order_id) }}"
                                class="inline-flex items-center gap-1.5 text-sm font-semibold text-ink hover:text-brand">
                                Lihat detail
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                    stroke-width="2" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6 6 6-6 6" />
                                </svg>
                            </a>
                        </div>
                    </x-ui.card>
                @endforeach

                @foreach (['berlangsung' => 'berlangsung', 'selesai' => 'selesai', 'dibatalkan' => 'dibatalkan'] as $kunci => $nama)
                    @if ($hitung->get($kunci, 0) === 0)
                        <div x-show="tab === '{{ $kunci }}'" style="display: none">
                            <x-ui.empty title="Tidak ada pesanan {{ $nama }}" />
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
