<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard mitra</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm sm:rounded-lg text-gray-900">
                Halo, {{ auth()->user()->name }}. Anda masuk sebagai <b>mitra</b>.
                @php $vs = auth()->user()->merchant?->verification_status; @endphp
                @if ($vs === 'menunggu')
                    <div class="mt-4 p-3 bg-yellow-100 text-yellow-800 rounded">Akun Anda menunggu verifikasi admin. Anda
                        belum dapat mengelola produk.</div>
                @elseif ($vs === 'ditolak')
                    <div class="mt-4 p-3 bg-red-100 text-red-800 rounded">Pendaftaran mitra ditolak. Hubungi admin
                        FoodSave.</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
