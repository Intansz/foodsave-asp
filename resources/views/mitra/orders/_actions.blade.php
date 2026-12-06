@php
    $labelNext =
        [
            'dipesan' => 'Konfirmasi pesanan',
            'disiapkan' => 'Tandai siap diambil',
            'siap_diambil' => 'Tandai selesai',
        ][$o->order_status] ?? null;
    $bisaBatal = in_array($o->order_status, ['dipesan', 'disiapkan'], true);
@endphp

@if ($labelNext || $bisaBatal)
    <div class="flex flex-wrap gap-3">
        @if ($labelNext)
            <form method="POST" action="{{ route('mitra.orders.update', $o->order_id) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="action" value="next">
                <x-ui.button>{{ $labelNext }}</x-ui.button>
            </form>
        @endif
        @if ($bisaBatal)
            <form method="POST" action="{{ route('mitra.orders.update', $o->order_id) }}"
                onsubmit="return confirm('Batalkan pesanan ini?')">
                @csrf
                @method('PATCH')
                <input type="hidden" name="action" value="cancel">
                <x-ui.button variant="danger">Batalkan Pesanan</x-ui.button>
            </form>
        @endif
    </div>
@endif
