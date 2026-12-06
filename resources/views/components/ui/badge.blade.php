@props(['status'])
@php
    $map = [
        'dipesan' => ['Dipesan', 'bg-warn-soft text-warn'],
        'disiapkan' => ['Disiapkan', 'bg-info-soft text-info'],
        'selesai' => ['Selesai', 'bg-brand-soft text-brand'],
        'dibatalkan' => ['Dibatalkan', 'bg-gray-200 text-gray-700'],
        'menunggu' => ['Menunggu Verifikasi', 'bg-info-soft text-info'],
        'terverifikasi' => ['Terverifikasi', 'bg-brand-soft text-brand'],
        'ditolak' => ['Ditolak', 'bg-danger-soft text-danger'],
        'aktif' => ['Aktif', 'bg-brand-soft text-brand'],
        'nonaktif' => ['Nonaktif', 'bg-gray-200 text-gray-700'],
    ];
    [$label, $cls] = $map[$status] ?? [ucfirst($status), 'bg-gray-100 text-gray-700'];
@endphp
<span
    {{ $attributes->merge(['class' => "inline-flex rounded-full px-3 py-1 text-xs font-semibold $cls"]) }}>{{ $label }}</span>
