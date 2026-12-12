<x-app-layout>
    @php $rupiah = fn($n) => 'Rp' . number_format($n, 0, ',', '.'); @endphp

    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-ink">Settlement</h1>
            <p class="mt-1 text-sm text-ink-soft">Kelola service fee mitra yang belum disettle</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-ui.card class="p-5">
                <p class="text-sm text-ink-soft">Total service fee belum di-settle</p>
                <p class="mt-1 text-xl font-bold text-ink">{{ $rupiah($ringkas['belum_total']) }}</p>
                <p class="mt-1 text-xs text-ink-soft">Dari {{ $ringkas['belum_mitra'] }} mitra</p>
            </x-ui.card>
            <x-ui.card class="p-5">
                <p class="text-sm text-ink-soft">Menunggu verifikasi</p>
                <p class="mt-1 text-xl font-bold text-info">{{ $ringkas['menunggu_mitra'] }} mitra</p>
                <p class="mt-1 text-xs text-ink-soft">{{ $rupiah($ringkas['menunggu_nominal']) }} bukti sudah diunggah
                </p>
            </x-ui.card>
            <x-ui.card class="p-5">
                <p class="text-sm text-ink-soft">Terlambat</p>
                <p class="mt-1 text-xl font-bold text-danger">{{ $ringkas['terlambat_mitra'] }} mitra</p>
                <p class="mt-1 text-xs text-ink-soft">{{ $rupiah($ringkas['terlambat_nominal']) }} lewat jatuh tempo</p>
            </x-ui.card>
            <x-ui.card class="p-5">
                <p class="text-sm text-ink-soft">Di-settle bulan ini</p>
                <p class="mt-1 text-xl font-bold text-brand">{{ $rupiah($ringkas['settle_bulan_ini']) }}</p>
            </x-ui.card>
        </div>

        <x-ui.card class="mt-6 p-5 sm:p-6">
            @if ($baris->isEmpty())
                <x-ui.empty title="Tidak ada service fee yang belum disettle" />
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="text-ink-soft">
                            <tr>
                                <th class="py-2 pr-4 font-medium">Mitra</th>
                                <th class="py-2 pr-4 font-medium">Periode</th>
                                <th class="py-2 pr-4 font-medium">Pesanan</th>
                                <th class="py-2 pr-4 font-medium">Service Fee</th>
                                <th class="py-2 pr-4 font-medium">Jatuh Tempo</th>
                                <th class="py-2 pr-4 font-medium">Status</th>
                                <th class="py-2 font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($baris as $b)
                                <tr class="border-t border-gray-200">
                                    <td class="py-3 pr-4 font-semibold text-ink">{{ $b['mitra'] }}</td>
                                    <td class="py-3 pr-4">{{ $b['rentang'] }}</td>
                                    <td class="py-3 pr-4">{{ $b['pesanan'] }}</td>
                                    <td class="py-3 pr-4 font-semibold text-ink">{{ $rupiah($b['total_fee']) }}</td>
                                    <td class="py-3 pr-4">{{ $b['jatuh_tempo_teks'] }}</td>
                                    <td class="py-3 pr-4"><x-ui.badge :status="$b['status']" /></td>
                                    <td class="py-3">
                                        @if ($b['payment_id_menunggu'])
                                            <x-ui.button size="sm" :href="route('admin.settlement.show', $b['payment_id_menunggu'])">Verifikasi</x-ui.button>
                                        @else
                                            <span class="text-ink-soft">&mdash;</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-ui.card>
    </div>
</x-app-layout>
