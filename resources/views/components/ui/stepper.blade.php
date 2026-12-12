@props(['status'])
@php
    $langkah = ['Menunggu Konfirmasi', 'Dikonfirmasi', 'Siap Diambil', 'Selesai'];
    // Langkah terakhir yang sudah dicapai, menurut status di database.
    // 'Siap Diambil' (3) belum punya status sendiri; tambahkan di sini bila statusnya dibuat.
    $dicapai = ['dipesan' => 1, 'disiapkan' => 2, 'siap_diambil' => 3, 'selesai' => 4][$status] ?? 0;
@endphp

@if ($status === 'dibatalkan')
    <div class="rounded-btn bg-danger-soft px-4 py-3 text-sm font-medium text-danger">
        Pesanan ini dibatalkan.
    </div>
@else
    <ol class="grid grid-cols-4 gap-2 sm:gap-3">
        @foreach ($langkah as $i => $nama)
            @php
                $no = $i + 1;
                $sudah = $no <= $dicapai;
                $sekarang = $no === $dicapai;
            @endphp
            <li @if ($sekarang) aria-current="step" @endif>
                <div class="h-2 rounded-full {{ $sudah ? 'bg-brand' : 'bg-gray-200' }}"></div>
                <p
                    class="mt-2 text-center text-xs sm:text-sm {{ $sekarang ? 'font-semibold text-brand' : ($sudah ? 'text-ink' : 'text-ink-soft') }}">
                    {{ $nama }}
                </p>
            </li>
        @endforeach
    </ol>
@endif
