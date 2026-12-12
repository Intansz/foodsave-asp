<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\FeePayment;
use App\Models\Merchant;
use App\Models\ServiceFee;
use App\Services\TagihanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SettlementController extends Controller
{
    public function index(TagihanService $tagihan)
    {
        $urut = ['menunggu_verifikasi' => 0, 'terlambat' => 1, 'ditolak' => 2, 'belum_dibayar' => 3, 'berjalan' => 4, 'disettle' => 5];

        $baris = Merchant::where('verification_status', 'terverifikasi')->get()
            ->flatMap(fn(Merchant $m) => $tagihan->rekap($m)->map(fn($t) => $t + [
                'mitra' => $m->business_name,
                'merchant_id' => $m->merchant_id,
                'urut' => $urut[$t['status']],
            ])->values())
            ->sortBy([['urut', 'asc'], ['periode', 'desc']])
            ->values();

        $jumlahMitra = fn($c) => $c->pluck('merchant_id')->unique()->count();
        $menunggu = $baris->where('status', 'menunggu_verifikasi');
        $terlambat = $baris->where('status', 'terlambat');
        $belumSettle = $baris->filter(fn($b) => ($b['belum'] + $b['menunggu']) > 0);

        $ringkas = [
            'belum_total' => $belumSettle->sum(fn($b) => $b['belum'] + $b['menunggu']),
            'belum_mitra' => $jumlahMitra($belumSettle),
            'menunggu_mitra' => $jumlahMitra($menunggu),
            'menunggu_nominal' => $menunggu->sum('menunggu'),
            'terlambat_mitra' => $jumlahMitra($terlambat),
            'terlambat_nominal' => $terlambat->sum('belum'),
            'settle_bulan_ini' => (float) FeePayment::where('status', FeePayment::DITERIMA)
                ->whereBetween('verified_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->sum('amount'),
        ];

        return view('admin.settlement.index', compact('baris', 'ringkas'));
    }

    public function show(FeePayment $payment)
    {
        $payment->load(['merchant', 'verifier', 'serviceFees.order']);

        return view('admin.settlement.show', ['p' => $payment]);
    }

    /** Menampilkan berkas bukti dari disk privat; hanya admin yang bisa mengakses route ini. */
    public function bukti(FeePayment $payment)
    {
        abort_unless(Storage::disk('local')->exists($payment->proof_path), 404);

        return Storage::disk('local')->response($payment->proof_path);
    }

    public function update(Request $request, FeePayment $payment)
    {
        $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'note' => ['required_if:action,reject', 'nullable', 'string', 'max:255'],
        ], [
            'note.required_if' => 'Alasan penolakan wajib diisi.',
            'note.max' => 'Alasan penolakan maksimal 255 karakter.',
        ]);

        DB::transaction(function () use ($request, $payment) {
            $p = FeePayment::with('merchant')->lockForUpdate()->findOrFail($payment->payment_id);
            abort_unless($p->status === FeePayment::MENUNGGU, 422, 'Bukti pembayaran ini sudah diproses.');

            $sekarang = now();
            $adminId = $request->user()->user_id;

            if ($request->input('action') === 'approve') {
                $p->update(['status' => FeePayment::DITERIMA, 'verified_by' => $adminId, 'verified_at' => $sekarang]);
                ServiceFee::where('payment_id', $p->payment_id)
                    ->update(['fee_status' => 'diselesaikan', 'settled_at' => $sekarang]);
                $aksi = 'menerima';
            } else {
                $p->update([
                    'status' => FeePayment::DITOLAK,
                    'verified_by' => $adminId,
                    'verified_at' => $sekarang,
                    'note' => $request->input('note'),
                ]);
                // Biaya dilepas dari pembayaran ini agar mitra dapat mengunggah bukti baru.
                ServiceFee::where('payment_id', $p->payment_id)->update(['payment_id' => null]);
                $aksi = 'menolak';
            }

            ActivityLog::create([
                'user_id' => $adminId,
                'activity_type' => ($aksi === 'menerima' ? 'approve' : 'reject') . '_fee_payment',
                'description' => "Admin {$aksi} bukti pembayaran fee {$p->merchant->business_name} periode {$p->periode}",
            ]);
        });

        return redirect()->route('admin.settlement.index')
            ->with('success', 'Bukti pembayaran diproses.');
    }
}
