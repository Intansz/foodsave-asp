<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $merchant = $request->user()->merchant;
        abort_unless($merchant, 403);

        $stats = null;
        if ($merchant->verification_status === 'terverifikasi') {
            $stats = [
                'produk_aktif'    => $merchant->products()->where('products.status', 'aktif')->count(),
                'total_stok'      => (int) $merchant->products()->where('products.status', 'aktif')->sum('products.stock'),
                'pesanan_baru'    => $merchant->orders()->where('order_status', 'dipesan')->count(),
                'pesanan_proses'  => $merchant->orders()->where('order_status', 'disiapkan')->count(),
                'pesanan_selesai' => $merchant->orders()->where('order_status', 'selesai')->count(),
            ];
        }

        return view('mitra.dashboard', compact('merchant', 'stats'));
    }
}
