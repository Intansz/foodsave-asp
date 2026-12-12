<x-app-layout>
    @php $rupiah = fn($n) => 'Rp' . number_format($n, 0, ',', '.'); @endphp

    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-ink">Dashboard Admin</h1>
            <p class="mt-1 text-sm text-ink-soft">Ringkasan aktivitas FoodSave</p>
        </div>

        <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
            <x-ui.card>
                <p class="text-sm text-ink-soft">Total Mitra</p>
                <p class="mt-1 text-2xl font-bold text-ink">{{ $stats['mitra_total'] }}</p>
                <p class="mt-1 text-xs text-ink-soft">Semua mitra terdaftar</p>
            </x-ui.card>
            <a href="{{ route('admin.merchants.index', ['status' => 'menunggu']) }}" class="block">
                <x-ui.card class="h-full">
                    <p class="text-sm text-ink-soft">Menunggu Verifikasi</p>
                    <p class="mt-1 text-2xl font-bold text-ink">{{ $stats['mitra_menunggu'] }}</p>
                    <p class="mt-1 text-xs text-ink-soft">Perlu ditinjau</p>
                </x-ui.card>
            </a>
            <x-ui.card>
                <p class="text-sm text-ink-soft">Total Produk</p>
                <p class="mt-1 text-2xl font-bold text-ink">{{ $stats['produk_tersedia'] }}</p>
                <p class="mt-1 text-xs text-ink-soft">Produk aktif dari semua mitra</p>
            </x-ui.card>
            <x-ui.card>
                <p class="text-sm text-ink-soft">Total Pesanan</p>
                <p class="mt-1 text-2xl font-bold text-ink">{{ $stats['pesanan_total'] }}</p>
                <p class="mt-1 text-xs text-ink-soft">Semua transaksi pesanan</p>
            </x-ui.card>
        </div>

        <x-ui.card class="mt-6 p-5">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <p class="text-sm font-semibold text-ink-soft">Service Fee Belum Disettle</p>
                    <p class="mt-1 text-2xl font-bold text-ink">{{ $rupiah($stats['fee_belum']) }}</p>
                    <p class="mt-1 text-xs text-ink-soft">Total fee yang masih menunggu settlement</p>
                </div>
                <x-ui.button variant="secondary" :href="route('admin.settlement.index')">Kelola Settlement</x-ui.button>
            </div>
        </x-ui.card>

        <div class="mb-4 mt-8 flex items-end justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-ink">Daftar Mitra</h2>
                <p class="mt-1 text-sm text-ink-soft">Kelola status verifikasi mitra FoodSave</p>
            </div>
            <a href="{{ route('admin.merchants.index') }}"
                class="text-sm font-semibold text-brand hover:text-brand-dark">Lihat semua</a>
        </div>

        <div class="space-y-3">
            @forelse ($mitra as $m)
                <x-ui.card class="p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <a href="{{ route('admin.merchants.show', $m->merchant_id) }}"
                                class="font-semibold text-ink hover:text-brand">{{ $m->business_name }}</a>
                            <p class="text-sm text-ink-soft">{{ $m->user->email }}</p>
                            <p class="text-sm text-ink-soft">{{ $m->locations->first()?->city ?? '-' }}</p>
                            @if ($m->verification_status === 'menunggu')
                                <p class="mt-1 text-xs text-ink-soft">Mendaftar
                                    {{ $m->created_at?->locale('id')->translatedFormat('j F Y') }}</p>
                            @endif
                        </div>
                        <x-ui.badge :status="$m->verification_status" />
                    </div>

                    @if ($m->verification_status === 'menunggu')
                        <div class="mt-4 flex flex-wrap justify-end gap-2">
                            <form method="POST" action="{{ route('admin.merchants.update', $m->merchant_id) }}"
                                onsubmit="return confirm('Tolak mitra ini?')">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="action" value="reject">
                                <x-ui.button variant="danger" size="sm">Tolak</x-ui.button>
                            </form>
                            <form method="POST" action="{{ route('admin.merchants.update', $m->merchant_id) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="action" value="approve">
                                <x-ui.button size="sm">Verifikasi</x-ui.button>
                            </form>
                        </div>
                    @endif
                </x-ui.card>
            @empty
                <x-ui.empty title="Belum ada mitra" message="Mitra yang mendaftar akan muncul di sini." />
            @endforelse
        </div>
    </div>
</x-app-layout>
