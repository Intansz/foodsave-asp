<x-app-layout>
    @php
        $mendesak = $tagihan->sortKeys()->first(fn($t) => $t['bisa_bayar']);
        $rupiah = fn($n) => 'Rp' . number_format($n, 0, ',', '.');
        $bank = config('foodsave.bank');
    @endphp

    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-ink">Tagihan</h1>
            <p class="mt-1 text-sm text-ink-soft">Bayar Service Fee FoodSave dan unggah bukti transfernya</p>
        </div>

        @if ($mendesak)
            <div class="flex flex-wrap items-center justify-between gap-4 rounded-card bg-sand p-5">
                <div>
                    <p class="font-semibold text-ink">Service Fee Periode {{ $mendesak['rentang'] }}</p>
                    <p class="mt-1 text-sm text-ink-soft">Jatuh tempo {{ $mendesak['jatuh_tempo_teks'] }} &middot;
                        {{ $mendesak['pesanan'] }} pesanan</p>
                </div>
                <div class="sm:text-right">
                    <p class="text-sm text-ink-soft">Service fee belum dibayar</p>
                    <p class="text-2xl font-bold text-brand">{{ $rupiah($mendesak['belum']) }}</p>
                </div>
                <x-ui.button :href="route('mitra.tagihan.show', $mendesak['periode'])">Bayar &amp; Unggah Bukti</x-ui.button>
            </div>
        @endif

        <x-ui.card class="mt-6 p-5 sm:p-6">
            <h2 class="text-lg font-semibold text-ink">Cara Membayar Service Fee</h2>
            <ol class="mt-4 space-y-4 text-sm text-ink-soft">
                <li>
                    <p class="font-semibold text-ink">1. Transfer ke rekening FoodSave</p>
                    <p class="mt-1">Transfer nominal service fee sesuai tagihan ke rekening berikut. Pastikan nominal
                        sesuai jumlah tagihan.</p>
                    <dl class="mt-2 grid max-w-sm grid-cols-[7rem_1fr] gap-y-1 rounded-lg border border-gray-200 p-3">
                        <dt>Bank</dt>
                        <dd class="font-semibold text-ink">{{ $bank['nama'] }}</dd>
                        <dt>No. Rekening</dt>
                        <dd class="font-semibold text-ink">{{ $bank['rekening'] }}</dd>
                        <dt>Atas Nama</dt>
                        <dd class="font-semibold text-ink">{{ $bank['atas_nama'] }}</dd>
                    </dl>
                </li>
                <li>
                    <p class="font-semibold text-ink">2. Unggah bukti transfer</p>
                    <p class="mt-1">Setelah pembayaran berhasil, unggah foto atau tangkapan layar bukti transfer pada
                        halaman tagihan dengan menekan tombol Bayar &amp; Unggah Bukti (JPG atau PNG, maksimal 2 MB).
                    </p>
                </li>
            </ol>
        </x-ui.card>

        <x-ui.card class="mt-6 p-5 sm:p-6">
            <h2 class="text-lg font-semibold text-ink">Daftar Tagihan</h2>

            @if ($tagihan->isEmpty())
                <div class="mt-4">
                    <x-ui.empty title="Belum ada tagihan" message="Tagihan muncul setelah ada pesanan yang selesai." />
                </div>
            @else
                <div class="mt-4 overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="text-ink-soft">
                            <tr>
                                <th class="py-2 pr-4 font-medium">Periode</th>
                                <th class="py-2 pr-4 font-medium">Pesanan</th>
                                <th class="py-2 pr-4 font-medium">Service Fee</th>
                                <th class="py-2 pr-4 font-medium">Jatuh Tempo</th>
                                <th class="py-2 pr-4 font-medium">Status</th>
                                <th class="py-2 font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tagihan as $t)
                                <tr class="border-t border-gray-200">
                                    <td class="py-3 pr-4">{{ $t['rentang'] }}</td>
                                    <td class="py-3 pr-4">{{ $t['pesanan'] }}</td>
                                    <td class="py-3 pr-4 font-semibold text-ink">{{ $rupiah($t['total_fee']) }}</td>
                                    <td class="py-3 pr-4">{{ $t['jatuh_tempo_teks'] }}</td>
                                    <td class="py-3 pr-4"><x-ui.badge :status="$t['status']" /></td>
                                    <td class="py-3">
                                        @if ($t['bisa_bayar'])
                                            <x-ui.button size="sm" :href="route('mitra.tagihan.show', $t['periode'])">Bayar &amp; Unggah
                                                Bukti</x-ui.button>
                                        @else
                                            <a href="{{ route('mitra.tagihan.show', $t['periode']) }}"
                                                class="font-semibold text-brand hover:underline">Lihat</a>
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
