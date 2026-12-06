<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $merchant = $request->user()->merchant;
        abort_unless($merchant, 403);

        $stats = null;
        if ($merchant->verification_status === 'terverifikasi') {
            // Produk yang benar-benar sedang dijual: aktif, stok ada, belum lewat batas ambil.
            $tersedia = fn() => Product::tersedia()
                ->whereHas('location', fn($l) => $l->where('merchant_id', $merchant->merchant_id));

            $stats = [
                'produk_tersedia' => $tersedia()->count(),
                'total_stok'      => (int) $tersedia()->sum('stock'),
                'pesanan_baru'    => $merchant->orders()->where('order_status', 'dipesan')->count(),
                'pesanan_proses'  => $merchant->orders()->whereIn('order_status', ['disiapkan', 'siap_diambil'])->count(),
                'pesanan_selesai' => $merchant->orders()->where('order_status', 'selesai')->count(),
            ];
        }

        return view('mitra.dashboard', compact('merchant', 'stats'));
    }
}
