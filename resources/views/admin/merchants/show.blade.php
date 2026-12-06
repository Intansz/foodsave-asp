<x-app-layout>
    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6 lg:px-8">
        <a href="{{ route('admin.merchants.index') }}"
            class="inline-flex items-center gap-2 text-sm font-semibold text-brand hover:text-brand-dark">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6-6-6 6 6 6" />
            </svg>
            Verifikasi Mitra
        </a>

        <div class="mt-6 flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-ink">{{ $merchant->business_name }}</h1>
                <p class="mt-1 text-sm text-ink-soft">
                    Terdaftar {{ $merchant->created_at?->locale('id')->translatedFormat('j F Y') }}
                    &middot; {{ $productCount }} produk
                </p>
            </div>
            <div class="flex gap-2">
                <x-ui.badge :status="$merchant->verification_status" />
                <x-ui.badge :status="$merchant->user->status" />
            </div>
        </div>

        <x-ui.card class="mt-6 p-5 sm:p-6">
            <h2 class="text-lg font-semibold text-ink">Data Pemilik</h2>
            <dl class="mt-4 grid grid-cols-[auto_1fr] gap-x-6 gap-y-2 text-sm">
                <dt class="text-ink-soft">Nama</dt>
                <dd class="text-ink">{{ $merchant->user->name }}</dd>
                <dt class="text-ink-soft">Email</dt>
                <dd class="break-all text-ink">{{ $merchant->user->email }}</dd>
            </dl>
        </x-ui.card>

        <x-ui.card class="mt-6 p-5 sm:p-6">
            <h2 class="text-lg font-semibold text-ink">Lokasi</h2>
            <ul class="mt-3 space-y-2 text-sm text-ink">
                @forelse ($merchant->locations as $l)
                    <li>{{ $l->address }}, {{ $l->city }}, {{ $l->province }}</li>
                @empty
                    <li class="text-ink-soft">Belum ada lokasi.</li>
                @endforelse
            </ul>
        </x-ui.card>

        <x-ui.card class="mt-6 p-5 sm:p-6">
            <h2 class="text-lg font-semibold text-ink">Tindakan</h2>
            <div class="mt-4 flex flex-wrap gap-3">
                @if ($merchant->verification_status !== 'terverifikasi')
                    <form method="POST" action="{{ route('admin.merchants.update', $merchant->merchant_id) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="action" value="approve">
                        <x-ui.button>Verifikasi</x-ui.button>
                    </form>
                @endif
                @if ($merchant->verification_status !== 'ditolak')
                    <form method="POST" action="{{ route('admin.merchants.update', $merchant->merchant_id) }}"
                        onsubmit="return confirm('Tolak mitra ini?')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="action" value="reject">
                        <x-ui.button variant="secondary">Tolak</x-ui.button>
                    </form>
                @endif
                @if ($merchant->user->status === 'aktif')
                    <form method="POST" action="{{ route('admin.merchants.update', $merchant->merchant_id) }}"
                        onsubmit="return confirm('Nonaktifkan akun mitra ini?')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="action" value="deactivate">
                        <x-ui.button variant="danger">Nonaktifkan</x-ui.button>
                    </form>
                @else
                    <form method="POST" action="{{ route('admin.merchants.update', $merchant->merchant_id) }}">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="action" value="activate">
                        <x-ui.button>Aktifkan Kembali</x-ui.button>
                    </form>
                @endif
            </div>
        </x-ui.card>
    </div>
</x-app-layout>
