<x-app-layout>
    @php
        $rupiah = fn($n) => 'Rp' . number_format($n, 0, ',', '.');
        $bulan = \Illuminate\Support\Carbon::parse($p->periode . '-01')
            ->locale('id')
            ->translatedFormat('F Y');
        $statusBadge = [
            'menunggu_verifikasi' => 'menunggu_verifikasi',
            'diterima' => 'disettle',
            'ditolak' => 'ditolak',
        ][$p->status];
    @endphp

    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('admin.settlement.index') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-brand hover:text-brand-dark">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6" />
            </svg>
            Settlement
        </a>

        <div class="mt-6 flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-ink">{{ $p->merchant->business_name }}</h1>
                <p class="mt-1 text-sm text-ink-soft">Periode {{ $bulan }}</p>
            </div>
            <x-ui.badge :status="$statusBadge" />
        </div>

        <div class="mt-6 grid gap-6 md:grid-cols-2">
            <div class="space-y-6">
                <x-ui.card class="p-5 sm:p-6">
                    <h2 class="text-lg font-semibold text-ink">Ringkasan Tagihan</h2>
                    <dl class="mt-4 grid grid-cols-[1fr_auto] gap-y-2 text-sm">
                        <dt class="text-ink-soft">Nominal yang ditransfer</dt>
                        <dd class="text-right text-lg font-bold text-brand">{{ $rupiah($p->amount) }}</dd>
                        <dt class="text-ink-soft">Bukti diunggah</dt>
                        <dd class="text-right text-ink">{{ $p->created_at->format('d/m/Y H.i') }}</dd>
                        @if ($p->verified_at)
                            <dt class="text-ink-soft">Diproses oleh</dt>
                            <dd class="text-right text-ink">{{ $p->verifier?->name }} &middot;
                                {{ $p->verified_at->format('d/m/Y H.i') }}</dd>
                        @endif
                    </dl>
                    @if ($p->status === 'ditolak')
                        <div class="mt-4 rounded-btn bg-danger-soft px-4 py-3 text-sm text-danger">
                            <b>Alasan penolakan:</b> {{ $p->note }}
                        </div>
                    @endif
                </x-ui.card>

                <x-ui.card class="p-5 sm:p-6">
                    <h2 class="text-lg font-semibold text-ink">Rincian Pesanan</h2>
                    @if ($p->serviceFees->isEmpty())
                        <p class="mt-3 text-sm text-ink-soft">Tidak ada pesanan yang tertaut (bukti ini sudah ditolak).
                        </p>
                    @else
                        <div class="mt-3 overflow-x-auto">
                            <table class="min-w-full text-left text-sm">
                                <thead class="text-ink-soft">
                                    <tr>
                                        <th class="py-2 pr-4 font-medium">No. Pesanan</th>
                                        <th class="py-2 pr-4 font-medium">Tanggal</th>
                                        <th class="py-2 font-medium">Service Fee</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($p->serviceFees as $f)
                                        <tr class="border-t border-gray-200">
                                            <td class="py-2 pr-4">{{ $f->order->order_code }}</td>
                                            <td class="py-2 pr-4">
                                                {{ \Illuminate\Support\Carbon::parse($f->order->order_date)->format('d/m/Y') }}
                                            </td>
                                            <td class="py-2 font-semibold text-ink">{{ $rupiah($f->fee_amount) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </x-ui.card>
            </div>

            <x-ui.card class="h-fit p-5 sm:p-6">
                <h2 class="text-lg font-semibold text-ink">Bukti Pembayaran</h2>
                <a href="{{ route('admin.settlement.bukti', $p->payment_id) }}" target="_blank" class="mt-4 block">
                    <img src="{{ route('admin.settlement.bukti', $p->payment_id) }}" alt="Bukti pembayaran"
                        class="max-h-96 w-full rounded-lg border border-gray-200 object-contain">
                </a>
                <p class="mt-1 text-xs text-ink-soft">Klik gambar untuk membuka ukuran penuh.</p>

                @if ($p->status === 'menunggu_verifikasi')
                    <form method="POST" action="{{ route('admin.settlement.update', $p->payment_id) }}" class="mt-5"
                        onsubmit="return confirm('Tandai tagihan ini sudah disettle?')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="action" value="approve">
                        <x-ui.button class="w-full">Verifikasi dan Tandai di-settle</x-ui.button>
                    </form>

                    <form method="POST" action="{{ route('admin.settlement.update', $p->payment_id) }}"
                        class="mt-4">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="action" value="reject">
                        <x-ui.field label="Alasan penolakan" name="note" :required="true">
                            <textarea id="note" name="note" rows="3" maxlength="255" required
                                class="block w-full rounded-btn border-gray-300 text-sm focus:border-brand focus:ring-brand">{{ old('note') }}</textarea>
                        </x-ui.field>
                        <x-ui.button variant="danger" class="mt-3 w-full">Tolak Bukti</x-ui.button>
                    </form>
                @endif
            </x-ui.card>
        </div>
    </div>
</x-app-layout>
