<x-app-layout>
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-ink">Dashboard Mitra</h1>
                <p class="mt-1 text-sm text-ink-soft">{{ $merchant->business_name }}</p>
            </div>
            <x-ui.badge :status="$merchant->verification_status" />
        </div>

        @if ($merchant->verification_status === 'menunggu')
            <div role="status"
                class="mb-6 rounded-card border border-warn/20 bg-warn-soft px-4 py-3 text-sm font-medium text-warn">Akun
                Anda menunggu verifikasi admin. Anda belum dapat mengelola produk.</div>
        @elseif ($merchant->verification_status === 'ditolak')
            <div role="alert"
                class="mb-6 rounded-card border border-danger/20 bg-danger-soft px-4 py-3 text-sm font-medium text-danger">
                Pendaftaran mitra ditolak. Hubungi admin FoodSave.</div>
        @endif

        @if ($stats)
            @php
                $kartu = [
                    ['Produk tersedia', $stats['produk_tersedia'], 'Sedang ditampilkan'],
                    ['Stok tersedia', $stats['total_stok'], 'Dari produk yang tampil'],
                    ['Menunggu konfirmasi', $stats['pesanan_baru'], 'Perlu diproses'],
                    ['Pesanan berjalan', $stats['pesanan_proses'], 'Belum selesai'],
                    ['Pesanan selesai', $stats['pesanan_selesai'], 'Sudah selesai'],
                ];
            @endphp
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-5">
                @foreach ($kartu as [$label, $nilai, $ket])
                    <x-ui.card>
                        <p class="text-sm text-ink-soft">{{ $label }}</p>
                        <p class="mt-2 text-3xl font-bold text-ink">{{ $nilai }}</p>
                        <p class="mt-1 text-xs text-ink-soft">{{ $ket }}</p>
                    </x-ui.card>
                @endforeach
            </div>

            <div class="mt-6 flex flex-wrap justify-end gap-3">
                <x-ui.button :href="route('mitra.orders.index')" variant="secondary">Pesanan masuk</x-ui.button>
                <x-ui.button :href="route('mitra.products.index')" variant="secondary">Kelola produk</x-ui.button>
                <x-ui.button :href="route('mitra.products.create')">+ Tambah produk</x-ui.button>
            </div>
        @endif
    </div>
</x-app-layout>
