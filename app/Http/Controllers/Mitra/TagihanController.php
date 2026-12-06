<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\FeePayment;
use App\Models\Merchant;
use App\Models\ServiceFee;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class TagihanController extends Controller
{
    private function merchant(): Merchant
    {
        $merchant = request()->user()->merchant;
        abort_unless($merchant && $merchant->verification_status === 'terverifikasi', 403);
        return $merchant;
    }

    /** Rekap tagihan per periode (YYYY-MM), dihitung dari service_fees milik mitra ini. */
    private function rekap(Merchant $merchant): Collection
    {
        $fees = $merchant->serviceFees()->with(['order', 'payment'])->get();
        $pembayaran = $merchant->feePayments()->get()->groupBy('periode');
        $sekarang = now();

        return $fees
            ->groupBy(fn(ServiceFee $f) => Carbon::parse($f->order->order_date)->format('Y-m'))
            ->map(function (Collection $grup, string $periode) use ($pembayaran, $sekarang) {
                $awal = Carbon::parse($periode . '-01')->startOfDay();
                $akhir = $awal->copy()->endOfMonth();
                $jatuhTempo = $awal->copy()->addMonth()->day((int) config('foodsave.due_day', 7))->startOfDay();

                $lunas = (float) $grup->where('fee_status', 'diselesaikan')->sum('fee_amount');
                $menunggu = (float) $grup
                    ->filter(fn($f) => $f->fee_status !== 'diselesaikan' && $f->payment?->status === FeePayment::MENUNGGU)
                    ->sum('fee_amount');
                $belum = (float) $grup
                    ->filter(fn($f) => $f->fee_status !== 'diselesaikan' && $f->payment_id === null)
                    ->sum('fee_amount');

                $terakhir = $pembayaran->get($periode)?->sortByDesc('payment_id')->first();

                $status = match (true) {
                    $menunggu > 0 => 'menunggu_verifikasi',
                    $belum <= 0 => 'disettle',
                    $akhir->isFuture() => 'berjalan',
                    $terakhir?->status === FeePayment::DITOLAK => 'ditolak',
                    $sekarang->greaterThanOrEqualTo($jatuhTempo) => 'terlambat',
                    default => 'belum_dibayar',
                };

                return [
                    'periode' => $periode,
                    'rentang' => $awal->day . ' – ' . $akhir->copy()->locale('id')->translatedFormat('j F Y'),
                    'jatuh_tempo_teks' => $jatuhTempo->copy()->locale('id')->translatedFormat('j F Y'),
                    'pesanan' => $grup->count(),
                    'penjualan' => (float) $grup->sum('base_amount'),
                    'total_fee' => (float) $grup->sum('fee_amount'),
                    'lunas' => $lunas,
                    'menunggu' => $menunggu,
                    'belum' => $belum,
                    'status' => $status,
                    'alasan' => $status === 'ditolak' ? $terakhir?->note : null,
                    'bisa_bayar' => in_array($status, ['belum_dibayar', 'terlambat', 'ditolak'], true),
                ];
            })
            ->sortKeysDesc();
    }

    public function index()
    {
        $tagihan = $this->rekap($this->merchant());

        return view('mitra.tagihan.index', compact('tagihan'));
    }

    public function show(string $periode)
    {
        $t = $this->rekap($this->merchant())->get($periode);
        abort_unless($t, 404);

        return view('mitra.tagihan.show', ['t' => $t]);
    }

    public function store(Request $request, string $periode)
    {
        $merchant = $this->merchant();

        $request->validate([
            'bukti' => ['required', 'file', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'bukti.required' => 'Pilih berkas bukti pembayaran.',
            'bukti.file' => 'Bukti pembayaran harus berupa berkas.',
            'bukti.uploaded' => 'Berkas gagal diunggah. Pastikan ukurannya maksimal 2 MB.',
            'bukti.mimes' => 'Bukti pembayaran harus berformat JPG atau PNG.',
            'bukti.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);

        // Disk "local" = storage/app/private (tidak bisa diakses langsung lewat URL).
        $path = $request->file('bukti')->store('bukti-fee', 'local');

        try {
            DB::transaction(function () use ($merchant, $periode, $path) {
                $fees = $merchant->serviceFees()
                    ->whereNull('payment_id')
                    ->where('fee_status', 'belum_diselesaikan')
                    ->with('order')
                    ->lockForUpdate()
                    ->get()
                    ->filter(fn(ServiceFee $f) => Carbon::parse($f->order->order_date)->format('Y-m') === $periode);

                if ($fees->isEmpty()) {
                    throw ValidationException::withMessages(['bukti' => 'Tidak ada tagihan yang perlu dibayar untuk periode ini.']);
                }
                if (Carbon::parse($periode . '-01')->endOfMonth()->isFuture()) {
                    throw ValidationException::withMessages(['bukti' => 'Periode ini belum berakhir, tagihan belum bisa dibayar.']);
                }

                $payment = FeePayment::create([
                    'merchant_id' => $merchant->merchant_id,
                    'periode' => $periode,
                    'amount' => round((float) $fees->sum('fee_amount'), 2),
                    'proof_path' => $path,
                    'status' => FeePayment::MENUNGGU,
                ]);

                ServiceFee::whereIn('fee_id', $fees->pluck('fee_id'))->update(['payment_id' => $payment->payment_id]);
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($path);
            throw $e;
        }

        return redirect()->route('mitra.tagihan.index')
            ->with('success', 'Bukti pembayaran terkirim. Menunggu verifikasi admin.');
    }
}
