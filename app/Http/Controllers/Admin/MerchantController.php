<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Merchant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\ActivityLog;

class MerchantController extends Controller
{
    private const STATUSES = ['menunggu', 'terverifikasi', 'ditolak'];

    public function index(Request $request)
    {
        $status = $request->input('status');

        $merchants = Merchant::with(['user', 'locations'])
            ->when(
                in_array($status, self::STATUSES, true),
                fn($q) => $q->where('verification_status', $status)
            )
            ->orderByRaw("verification_status = 'menunggu' desc")
            ->orderByDesc('merchant_id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.merchants.index', compact('merchants', 'status'));
    }

    public function show(string $merchant)
    {
        $m = Merchant::with(['user', 'locations'])->findOrFail($merchant);
        $productCount = $m->products()->count();

        return view('admin.merchants.show', ['merchant' => $m, 'productCount' => $productCount]);
    }

    public function update(Request $request, string $merchant)
    {
        $request->validate(['action' => ['required', 'in:approve,reject,deactivate,activate']]);

        DB::transaction(function () use ($request, $merchant) {
            $m = Merchant::with('user')->lockForUpdate()->findOrFail($merchant);
            $action = $request->input('action');

            match ($action) {
                'approve'    => $m->update(['verification_status' => 'terverifikasi']),
                'reject'     => $m->update(['verification_status' => 'ditolak']),
                'deactivate' => $m->user->update(['status' => 'nonaktif']),
                'activate'   => $m->user->update(['status' => 'aktif']),
            };

            $label = [
                'approve'    => 'menyetujui',
                'reject'     => 'menolak',
                'deactivate' => 'menonaktifkan',
                'activate'   => 'mengaktifkan kembali',
            ][$action];

            // Dicatat dalam transaksi yang sama: kalau perubahan status batal, log ikut batal.
            ActivityLog::create([
                'user_id'       => $request->user()->user_id,
                'activity_type' => $action . '_merchant',
                'description'   => "Admin {$label} mitra {$m->business_name}",
            ]);
        });

        return back()->with('success', 'Status akun mitra diperbarui.');
    }
}
