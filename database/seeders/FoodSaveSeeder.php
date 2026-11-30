<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Mengisi data dummy dari database/seeders/data/dummy.json.
 * Semua akun memakai kata sandi uji: FoodSaveUji2026 (khusus pengembangan lokal).
 */
class FoodSaveSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(
            file_get_contents(database_path('seeders/data/dummy.json')),
            true, 512, JSON_THROW_ON_ERROR
        );

        $now = now();
        $passwordHash = Hash::make('FoodSaveUji2026'); // dihitung sekali, dipakai semua akun

        $this->insert('roles', $data['roles'], $now);
        $this->insert('categories', $data['categories'], $now);

        // created_hours_ago: akun dibuat sebelum aktivitas pertamanya (registrasi, verifikasi mitra, pesanan).
        $this->insert('users', array_map(function ($u) use ($passwordHash, $now) {
            $created = $now->copy()->subHours($u['created_hours_ago']);
            unset($u['created_hours_ago']);

            return $u + [
                'password_hash' => $passwordHash,
                'email_verified_at' => $created,
                'created_at' => $created,
                'updated_at' => $created,
            ];
        }, $data['users']), $now);

        // Profil mitra dibuat bersamaan dengan akunnya.
        $userCreated = array_column($data['users'], 'created_hours_ago', 'user_id');
        $this->insert('merchants', array_map(function ($m) use ($userCreated, $now) {
            $created = $now->copy()->subHours($userCreated[$m['user_id']]);

            return $m + ['created_at' => $created, 'updated_at' => $created];
        }, $data['merchants']), $now);
        $this->insert('merchant_locations', $data['merchant_locations'], $now);

        $this->insert('products', array_map(function ($p) use ($now) {
            $p['pickup_deadline'] = $now->copy()->addHours($p['pickup_hours']);
            unset($p['pickup_hours']);

            return $p;
        }, $data['products']), $now);

        $orderDates = [];
        $orders = array_map(function ($o) use ($now, &$orderDates) {
            $date = $now->copy()->subHours($o['ordered_hours_ago']);
            $orderDates[$o['order_id']] = $date;
            unset($o['ordered_hours_ago']);

            return $o + ['order_date' => $date, 'created_at' => $date, 'updated_at' => $date];
        }, $data['orders']);
        $this->insert('orders', $orders, $now);

        $this->insert('order_items', $data['order_items'], $now);

        $this->insert('reviews', array_map(function ($r) use ($orderDates) {
            $date = $orderDates[$r['order_id']]->copy()->addHours($r['reviewed_hours_after']);
            unset($r['reviewed_hours_after']);

            return $r + ['created_at' => $date, 'updated_at' => $date];
        }, $data['reviews']), $now);

        // Tabel pendukung (US-05, US-10, US-11). Waktu disimpan sebagai "berapa jam yang lalu".

        // Setoran komisi bulanan (dimasukkan sebelum service_fees karena service_fees.payment_id merujuk ke sini).
        // periode = bulan pesanan terakhir yang dibayar; proof_path hanya contoh path, berkasnya tidak ada.
        $this->insert('fee_payments', array_map(function ($p) use ($now, $orderDates) {
            $created = $now->copy()->subHours($p['hours_ago']);
            $verified = $p['verified_hours_ago'] === null ? null : $now->copy()->subHours($p['verified_hours_ago']);
            $periode = $orderDates[$p['periode_order_id']]->format('Y-m');
            unset($p['hours_ago'], $p['verified_hours_ago'], $p['periode_order_id']);

            return $p + [
                'periode' => $periode,
                'verified_at' => $verified,
                'created_at' => $created,
                'updated_at' => $verified ?? $created,
            ];
        }, $data['fee_payments']), $now);

        $this->insert('service_fees', array_map(function ($f) use ($now) {
            $created = $now->copy()->subHours($f['hours_ago']);
            $settled = $f['settled_hours_ago'] === null ? null : $now->copy()->subHours($f['settled_hours_ago']);
            unset($f['hours_ago'], $f['settled_hours_ago']);

            return $f + ['settled_at' => $settled, 'created_at' => $created, 'updated_at' => $settled ?? $created];
        }, $data['service_fees']), $now);

        $this->insert('notifications', $this->withTimestamps($data['notifications'], $now), $now);
        $this->insert('activity_logs', $this->withTimestamps($data['activity_logs'], $now), $now);
    }

    private function withTimestamps(array $rows, $now): array
    {
        return array_map(function ($row) use ($now) {
            $date = $now->copy()->subHours($row['hours_ago']);
            unset($row['hours_ago']);

            return $row + ['created_at' => $date, 'updated_at' => $date];
        }, $rows);
    }

    private function insert(string $table, array $rows, $now): void
    {
        foreach (array_chunk($rows, 100) as $chunk) {
            DB::table($table)->insert(array_map(
                fn ($row) => $row + ['created_at' => $now, 'updated_at' => $now],
                $chunk
            ));
        }
    }
}
