<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $merchant->business_name }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="bg-white p-6 shadow-sm sm:rounded-lg space-y-3">
                <p>Pemilik: <b>{{ $merchant->user->name }}</b> ({{ $merchant->user->email }})</p>
                <p>Status verifikasi: <b>{{ $merchant->verification_status }}</b></p>
                <p>Status akun: <b>{{ $merchant->user->status }}</b></p>
                <p>Terdaftar: {{ $merchant->created_at?->format('d M Y') }} · Jumlah produk: {{ $productCount }}</p>

                <div>
                    <div class="font-semibold">Lokasi</div>
                    <ul class="list-disc ml-5 text-sm">
                        @foreach ($merchant->locations as $l)
                            <li>{{ $l->address }}, {{ $l->city }}, {{ $l->province }}</li>
                        @endforeach
                    </ul>
                </div>

                <div class="flex flex-wrap gap-3 pt-3">
                    @if ($merchant->verification_status !== 'terverifikasi')
                        <form method="POST" action="{{ route('admin.merchants.update', $merchant->merchant_id) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="action" value="approve">
                            <x-primary-button>Setujui</x-primary-button>
                        </form>
                    @endif
                    @if ($merchant->verification_status !== 'ditolak')
                        <form method="POST" action="{{ route('admin.merchants.update', $merchant->merchant_id) }}"
                            onsubmit="return confirm('Tolak mitra ini?')">
                            @csrf @method('PATCH')
                            <input type="hidden" name="action" value="reject">
                            <x-secondary-button type="submit">Tolak</x-secondary-button>
                        </form>
                    @endif
                    @if ($merchant->user->status === 'aktif')
                        <form method="POST" action="{{ route('admin.merchants.update', $merchant->merchant_id) }}"
                            onsubmit="return confirm('Nonaktifkan akun mitra ini?')">
                            @csrf @method('PATCH')
                            <input type="hidden" name="action" value="deactivate">
                            <x-danger-button>Nonaktifkan</x-danger-button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.merchants.update', $merchant->merchant_id) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="action" value="activate">
                            <x-primary-button>Aktifkan kembali</x-primary-button>
                        </form>
                    @endif
                </div>

                <a href="{{ route('admin.merchants.index') }}" class="text-sm text-gray-600">Kembali ke daftar</a>
            </div>
        </div>
    </div>
</x-app-layout>
