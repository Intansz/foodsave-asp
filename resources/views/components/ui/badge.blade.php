@props(['status'])
@php
    $map = [
        'dipesan' => ['Menunggu Konfirmasi', 'bg-warn-soft text-warn', 'clock'],
        'disiapkan' => ['Dikonfirmasi', 'bg-info-soft text-info', null],
        'siap_diambil' => ['Siap Diambil', 'bg-brand-soft text-brand', null],
        'selesai' => ['Selesai', 'bg-brand-soft text-brand', 'check'],
        'dibatalkan' => ['Dibatalkan', 'bg-gray-200 text-gray-700', null],
        'menunggu' => ['Menunggu Verifikasi', 'bg-info-soft text-info', null],
        'terverifikasi' => ['Terverifikasi', 'bg-brand-soft text-brand', null],
        'ditolak' => ['Ditolak', 'bg-danger-soft text-danger', null],
        'aktif' => ['Aktif', 'bg-brand-soft text-brand', null],
        'nonaktif' => ['Nonaktif', 'bg-gray-200 text-gray-700', null],
        'belum_dibayar' => ['Belum dibayar', 'bg-warn-soft text-warn', null],
        'menunggu_verifikasi' => ['Menunggu Verifikasi', 'bg-info-soft text-info', null],
        'disettle' => ['Disettle', 'bg-brand-soft text-brand', null],
        'terlambat' => ['Terlambat', 'bg-danger-soft text-danger', null],
        'berjalan' => ['Berjalan', 'bg-gray-200 text-gray-700', null],
    ];
    [$label, $cls, $icon] = $map[$status] ?? [ucfirst($status), 'bg-gray-100 text-gray-700', null];
@endphp
<span
    {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold $cls"]) }}>
    @if ($icon === 'check')
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7" />
        </svg>
    @elseif ($icon === 'clock')
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path stroke-linecap="round" d="M12 7v5l3 2" />
        </svg>
    @endif
    {{ $label }}
</span>
