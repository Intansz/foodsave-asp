<?php

namespace App\Services;

use App\Models\FeePayment;
use App\Models\Merchant;
use App\Models\ServiceFee;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

/** Menghitung rekap tagihan service fee per periode (YYYY-MM) untuk satu mitra. */
class TagihanService
{
    public function rekap(Merchant $merchant): Collection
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
                $menungguId = $grup->map(fn($f) => $f->payment)
                    ->filter(fn($p) => $p && $p->status === FeePayment::MENUNGGU)
                    ->first()?->payment_id;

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
                    'payment_id_menunggu' => $menungguId,
                    'alasan' => $status === 'ditolak' ? $terakhir?->note : null,
                    'bisa_bayar' => in_array($status, ['belum_dibayar', 'terlambat', 'ditolak'], true),
                ];
            })
            ->sortKeysDesc();
    }
}
