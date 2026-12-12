<x-app-layout>
    @php $rupiah = fn($n) => 'Rp' . number_format($n, 0, ',', '.'); @endphp

    <div class="mx-auto max-w-4xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('mitra.tagihan.index') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-brand hover:text-brand-dark">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6" />
            </svg>
            Tagihan
        </a>

        <div class="mt-6 flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-ink">Bayar Service Fee</h1>
                <p class="mt-1 text-sm text-ink-soft">Periode {{ $t['rentang'] }} &middot; Jatuh tempo
                    {{ $t['jatuh_tempo_teks'] }}</p>
            </div>
            <x-ui.badge :status="$t['status']" />
        </div>

        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <x-ui.card class="p-5 sm:p-6">
                <h2 class="text-lg font-semibold text-ink">Rincian Tagihan</h2>
                <div class="mt-4 rounded-lg bg-gray-100 p-4">
                    <p class="text-sm text-ink-soft">Total yang harus ditransfer</p>
                    <p class="text-2xl font-bold text-brand">{{ $rupiah($t['belum']) }}</p>
                </div>
                <dl class="mt-4 grid grid-cols-[1fr_auto] gap-y-2 text-sm">
                    <dt class="text-ink-soft">Periode</dt>
                    <dd class="text-right text-ink">{{ $t['rentang'] }}</dd>
                    <dt class="text-ink-soft">Jumlah Pesanan</dt>
                    <dd class="text-right text-ink">{{ $t['pesanan'] }} Pesanan</dd>
                    <dt class="text-ink-soft">Total Penjualan</dt>
                    <dd class="text-right text-ink">{{ $rupiah($t['penjualan']) }}</dd>
                    <dt class="text-ink-soft">Jatuh Tempo</dt>
                    <dd class="text-right text-ink">{{ $t['jatuh_tempo_teks'] }}</dd>
                </dl>
            </x-ui.card>

            <x-ui.card class="p-5 sm:p-6">
                <h2 class="text-lg font-semibold text-ink">Unggah Bukti Pembayaran</h2>

                @if ($t['bisa_bayar'])
                    @if ($t['alasan'])
                        <div class="mt-4 rounded-btn bg-danger-soft px-4 py-3 text-sm text-danger">
                            <b>Bukti sebelumnya ditolak:</b> {{ $t['alasan'] }}. Silakan unggah bukti yang baru.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('mitra.tagihan.store', $t['periode']) }}"
                        enctype="multipart/form-data" class="mt-4">
                        @csrf
                        <x-ui.field label="Bukti transfer" name="bukti" :required="true"
                            hint="Format JPG atau PNG, maksimal 2 MB.">
                            <input id="bukti" name="bukti" type="file" accept="image/png,image/jpeg" required
                                class="block w-full text-sm text-ink file:mr-4 file:rounded-btn file:border-0 file:bg-brand-soft file:px-4 file:py-2 file:font-semibold file:text-brand">
                        </x-ui.field>

                        <div class="mt-6 flex justify-end gap-3">
                            <x-ui.button :href="route('mitra.tagihan.index')" variant="secondary">Batal</x-ui.button>
                            <x-ui.button>Kirim Bukti Pembayaran</x-ui.button>
                        </div>
                    </form>
                @elseif ($t['status'] === 'menunggu_verifikasi')
                    <p class="mt-4 text-sm text-ink-soft">Bukti pembayaran sudah dikirim dan sedang menunggu
                        verifikasi admin.</p>
                @elseif ($t['status'] === 'disettle')
                    <p class="mt-4 text-sm text-ink-soft">Tagihan periode ini sudah disettle. Terima kasih!</p>
                @else
                    <p class="mt-4 text-sm text-ink-soft">Periode ini masih berjalan. Tagihan bisa dibayar setelah
                        bulannya berakhir.</p>
                @endif
            </x-ui.card>
        </div>
    </div>
</x-app-layout>
