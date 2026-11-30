<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * VIEW v_rekap_komisi_mitra: rekap pesanan selesai per mitra per bulan sebagai dasar
 * penagihan biaya layanan (Bab 2.3.2 dan 2.3.4, US-08 dan US-11).
 *
 * Sumber utama adalah orders berstatus 'selesai' (pesanan batal tidak dikenai komisi).
 * service_fees digabung dengan LEFT JOIN:
 *   - jika baris biaya layanan sudah ada, nominal dan status lunasnya dipakai;
 *   - jika belum ada (aplikasi belum membuatnya), komisi diperkirakan dengan tarif
 *     default 5% dan pesanan itu dihitung di kolom pesanan_tanpa_biaya, supaya admin
 *     tahu ada biaya layanan yang belum tercatat.
 *
 * Tarif 5,00 di bawah harus sama dengan default service_fees.commission_rate.
 * Jika CEO mengubah tarif, ubah keduanya lewat migration baru.
 */
return new class extends Migration
{
    public function up(): void
    {
        $periode = DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', o.order_date)"
            : "DATE_FORMAT(o.order_date, '%Y-%m')";

        DB::statement('DROP VIEW IF EXISTS v_rekap_komisi_mitra');
        DB::statement(<<<SQL
            CREATE VIEW v_rekap_komisi_mitra AS
            SELECT
                m.merchant_id,
                m.business_name,
                {$periode} AS periode,
                COUNT(o.order_id) AS jumlah_pesanan_selesai,
                SUM(o.total_amount) AS total_penjualan,
                SUM(COALESCE(f.fee_amount, ROUND(o.total_amount * 5.00 / 100, 2))) AS total_komisi,
                SUM(CASE WHEN f.fee_status = 'diselesaikan' THEN f.fee_amount ELSE 0 END) AS komisi_lunas,
                SUM(COALESCE(f.fee_amount, ROUND(o.total_amount * 5.00 / 100, 2)))
                    - SUM(CASE WHEN f.fee_status = 'diselesaikan' THEN f.fee_amount ELSE 0 END) AS komisi_belum_lunas,
                SUM(o.total_amount) - SUM(COALESCE(f.fee_amount, ROUND(o.total_amount * 5.00 / 100, 2))) AS hak_bersih_mitra,
                SUM(CASE WHEN f.fee_id IS NULL THEN 1 ELSE 0 END) AS pesanan_tanpa_biaya
            FROM orders o
            JOIN merchants m ON m.merchant_id = o.merchant_id
            LEFT JOIN service_fees f ON f.order_id = o.order_id
            WHERE o.order_status = 'selesai'
            GROUP BY m.merchant_id, m.business_name, {$periode}
            SQL);
    }

    public function down(): void
    {
        DB::statement('DROP VIEW IF EXISTS v_rekap_komisi_mitra');
    }
};
