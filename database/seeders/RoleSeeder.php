<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Mengisi tabel roles (konsumen, mitra, admin) dari database/seeders/data/dummy.json.
 * Dipakai FoodSaveSeeder, dan bisa dipanggil sendiri oleh tes yang hanya butuh role,
 * misalnya: $this->seed(RoleSeeder::class);
 */
class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(
            file_get_contents(database_path('seeders/data/dummy.json')),
            true, 512, JSON_THROW_ON_ERROR
        );

        $now = now();

        DB::table('roles')->insert(array_map(
            fn ($row) => $row + ['created_at' => $now, 'updated_at' => $now],
            $data['roles']
        ));
    }
}
