<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Verifikasi mitra</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif

            <div class="mb-4 flex gap-4 text-sm">
                <a href="{{ route('admin.merchants.index') }}"
                    class="{{ $status ? 'text-gray-500' : 'font-bold' }}">Semua</a>
                @foreach (['menunggu', 'terverifikasi', 'ditolak'] as $s)
                    <a href="{{ route('admin.merchants.index', ['status' => $s]) }}"
                        class="{{ $status === $s ? 'font-bold' : 'text-gray-500' }}">{{ ucfirst($s) }}</a>
                @endforeach
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left">
                        <tr>
                            <th class="p-3">Usaha</th>
                            <th class="p-3">Pemilik</th>
                            <th class="p-3">Kota</th>
                            <th class="p-3">Verifikasi</th>
                            <th class="p-3">Akun</th>
                            <th class="p-3"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($merchants as $m)
                            <tr class="border-t">
                                <td class="p-3">{{ $m->business_name }}</td>
                                <td class="p-3">{{ $m->user->name }}</td>
                                <td class="p-3">{{ $m->locations->first()?->city }}</td>
                                <td class="p-3">{{ $m->verification_status }}</td>
                                <td class="p-3">{{ $m->user->status }}</td>
                                <td class="p-3">
                                    <a class="text-indigo-600"
                                        href="{{ route('admin.merchants.show', $m->merchant_id) }}">Tinjau</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-500">Tidak ada mitra.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $merchants->links() }}</div>
        </div>
    </div>
</x-app-layout>
