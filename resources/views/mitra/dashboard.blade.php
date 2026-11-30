<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard mitra</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg text-gray-900">
                Halo, {{ auth()->user()->name }}. Usaha: <b>{{ $merchant->business_name }}</b>.
                Status verifikasi: <b>{{ $merchant->verification_status }}</b>.
            </div>

            @if ($merchant->verification_status === 'menunggu')
                <div class="p-3 bg-yellow-100 text-yellow-800 rounded">Akun Anda menunggu verifikasi admin. Anda belum
                    dapat mengelola produk.</div>
            @elseif ($merchant->verification_status === 'ditolak')
                <div class="p-3 bg-red-100 text-red-800 rounded">Pendaftaran mitra ditolak. Hubungi admin FoodSave.</div>
            @endif

            @if ($stats)
                <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
                    <div class="bg-white p-4 shadow-sm sm:rounded-lg">
                        <div class="text-2xl font-bold">{{ $stats['produk_tersedia'] }}</div>
                        <div class="text-sm text-gray-500">Produk tersedia</div>
                    </div>
                    <div class="bg-white p-4 shadow-sm sm:rounded-lg">
                        <div class="text-2xl font-bold">{{ $stats['total_stok'] }}</div>
                        <div class="text-sm text-gray-500">Stok tersedia</div>
                    </div>
                    <div class="bg-white p-4 shadow-sm sm:rounded-lg">
                        <div class="text-2xl font-bold">{{ $stats['pesanan_baru'] }}</div>
                        <div class="text-sm text-gray-500">Pesanan baru</div>
                    </div>
                    <div class="bg-white p-4 shadow-sm sm:rounded-lg">
                        <div class="text-2xl font-bold">{{ $stats['pesanan_proses'] }}</div>
                        <div class="text-sm text-gray-500">Sedang disiapkan</div>
                    </div>
                    <div class="bg-white p-4 shadow-sm sm:rounded-lg">
                        <div class="text-2xl font-bold">{{ $stats['pesanan_selesai'] }}</div>
                        <div class="text-sm text-gray-500">Pesanan selesai</div>
                    </div>
                </div>
                <div class="flex gap-4 text-sm">
                    <a class="text-indigo-600" href="{{ route('mitra.products.index') }}">Kelola produk</a>
                    <a class="text-indigo-600" href="{{ route('mitra.orders.index') }}">Pesanan masuk</a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
