<x-app-layout>
    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-ink">Verifikasi Mitra</h1>
            <p class="mt-1 text-sm text-ink-soft">Tinjau dan kelola mitra yang mendaftar</p>
        </div>

        <div class="mb-4 flex flex-wrap gap-2">
            @foreach ([null => 'Semua', 'menunggu' => 'Menunggu', 'terverifikasi' => 'Terverifikasi', 'ditolak' => 'Ditolak'] as $key => $label)
                <a href="{{ route('admin.merchants.index', $key ? ['status' => $key] : []) }}"
                    class="rounded-full px-4 py-1.5 text-sm font-semibold {{ ($status ?? null) === $key ? 'bg-brand text-white' : 'bg-white text-ink-soft hover:bg-brand-soft' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <x-ui.card class="p-5 sm:p-6">
            @if ($merchants->isEmpty())
                <x-ui.empty title="Tidak ada mitra" message="Belum ada mitra pada filter ini." />
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="text-ink-soft">
                            <tr>
                                <th class="py-2 pr-4 font-medium">Usaha</th>
                                <th class="py-2 pr-4 font-medium">Pemilik</th>
                                <th class="py-2 pr-4 font-medium">Kota</th>
                                <th class="py-2 pr-4 font-medium">Verifikasi</th>
                                <th class="py-2 pr-4 font-medium">Akun</th>
                                <th class="py-2 font-medium">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($merchants as $m)
                                <tr class="border-t border-gray-200">
                                    <td class="py-3 pr-4 font-semibold text-ink">{{ $m->business_name }}</td>
                                    <td class="py-3 pr-4">{{ $m->user->name }}</td>
                                    <td class="py-3 pr-4">{{ $m->locations->first()?->city ?? '-' }}</td>
                                    <td class="py-3 pr-4"><x-ui.badge :status="$m->verification_status" /></td>
                                    <td class="py-3 pr-4"><x-ui.badge :status="$m->user->status" /></td>
                                    <td class="py-3">
                                        <x-ui.button size="sm" variant="secondary"
                                            :href="route('admin.merchants.show', $m->merchant_id)">Tinjau</x-ui.button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-ui.card>

        <div class="mt-4">{{ $merchants->links() }}</div>
    </div>
</x-app-layout>
