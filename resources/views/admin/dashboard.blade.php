<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard admin</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('admin.merchants.index', ['status' => 'menunggu']) }}"
                    class="bg-white p-4 shadow-sm sm:rounded-lg block">
                    <div class="text-2xl font-bold">{{ $stats['mitra_menunggu'] }}</div>
                    <div class="text-sm text-gray-500">Mitra menunggu verifikasi</div>
                </a>
                <div class="bg-white p-4 shadow-sm sm:rounded-lg">
                    <div class="text-2xl font-bold">{{ $stats['mitra_terverifikasi'] }}</div>
                    <div class="text-sm text-gray-500">Mitra terverifikasi</div>
                </div>
                <div class="bg-white p-4 shadow-sm sm:rounded-lg">
                    <div class="text-2xl font-bold">{{ $stats['mitra_ditolak'] }}</div>
                    <div class="text-sm text-gray-500">Mitra ditolak</div>
                </div>
                <div class="bg-white p-4 shadow-sm sm:rounded-lg">
                    <div class="bg-white p-4 shadow-sm sm:rounded-lg">
                        <div class="text-2xl font-bold">{{ $stats['produk_tersedia'] }}</div>
                        <div class="text-sm text-gray-500">Produk tersedia</div>
                    </div>
                </div>
                <div class="bg-white p-4 shadow-sm sm:rounded-lg">
                    <div class="text-2xl font-bold">{{ $stats['pesanan_total'] }}</div>
                    <div class="text-sm text-gray-500">Total pesanan</div>
                </div>
                <div class="bg-white p-4 shadow-sm sm:rounded-lg">
                    <div class="text-2xl font-bold">{{ $stats['pesanan_selesai'] }}</div>
                    <div class="text-sm text-gray-500">Pesanan selesai</div>
                </div>
                <div class="bg-white p-4 shadow-sm sm:rounded-lg col-span-2">
                    <div class="text-2xl font-bold">Rp {{ number_format($stats['komisi_belum'], 0, ',', '.') }}</div>
                    <div class="text-sm text-gray-500">Komisi belum diselesaikan</div>
                </div>
            </div>
            <div class="flex gap-4 text-sm">
                <a class="text-indigo-600" href="{{ route('admin.merchants.index') }}">Buka verifikasi mitra</a>
                <a class="text-indigo-600" href="{{ route('admin.settlement.index') }}">Kelola settlement</a>
            </div>
        </div>
    </div>
</x-app-layout>
