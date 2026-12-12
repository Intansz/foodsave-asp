<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ServiceFee;

class OrderController extends Controller
{
    private const NEXT = ['dipesan' => 'disiapkan', 'disiapkan' => 'siap_diambil', 'siap_diambil' => 'selesai'];

    private function merchant(): Merchant
    {
        $merchant = request()->user()->merchant;
        abort_unless($merchant && $merchant->verification_status === 'terverifikasi', 403);
        return $merchant;
    }

    public function index()
    {
        $orders = $this->merchant()->orders()
            ->with(['user', 'items.product'])
            ->orderByDesc('order_id')
            ->paginate(10);

        return view('mitra.orders.index', compact('orders'));
    }

    public function show(string $order)
    {
        $o = $this->merchant()->orders()
            ->whereKey($order)
            ->with(['user', 'items.product.location'])
            ->firstOrFail();   // pesanan mitra lain menghasilkan 404

        return view('mitra.orders.show', ['order' => $o]);
    }

    public function update(Request $request, string $order)
    {
        $merchant = $this->merchant();
        $request->validate(['action' => ['required', 'in:next,cancel']]);

        DB::transaction(function () use ($merchant, $order, $request) {
            // Dicari lewat mitra ini; pesanan mitra lain menghasilkan 404.
            $o = $merchant->orders()->whereKey($order)->lockForUpdate()->firstOrFail();

            if ($request->input('action') === 'next') {
                abort_unless(isset(self::NEXT[$o->order_status]), 422, 'Status pesanan tidak bisa dilanjutkan.');
                $new = self::NEXT[$o->order_status];
                $o->update(['order_status' => $new]);

                if ($new === 'selesai') {
                    // Tarif komisi dibaca dari config/foodsave.php, satu tempat untuk seluruh kode aplikasi.
                    $rate = (float) config('foodsave.commission_rate');

                    ServiceFee::firstOrCreate(
                        ['order_id' => $o->order_id],
                        [
                            'merchant_id'     => $o->merchant_id,
                            'base_amount'     => $o->total_amount,
                            'commission_rate' => $rate,
                            'fee_amount'      => round($o->total_amount * $rate / 100, 2),
                            'fee_status'      => 'belum_diselesaikan',
                        ]
                    );
                }
            } else {
                abort_unless(in_array($o->order_status, ['dipesan', 'disiapkan'], true), 422, 'Pesanan tidak bisa dibatalkan.');
                foreach ($o->items as $item) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
                $o->update(['order_status' => 'dibatalkan']);
            }
        });

        return back()->with('success', 'Status pesanan diperbarui.');
    }
}
