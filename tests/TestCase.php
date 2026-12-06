<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Nama database khusus tes. RefreshDatabase menghapus semua tabel di database ini
     * setiap kali tes dijalankan, jadi database kerja (foodsave_asp) tidak boleh dipakai.
     */
    private const TEST_DATABASE = 'foodsave_test';

    /**
     * Pengaman: hentikan tes sebelum RefreshDatabase berjalan jika database yang dipakai
     * bukan foodsave_test. Ini bisa terjadi jika config pernah di-cache (php artisan config:cache),
     * karena config yang tersimpan mengabaikan setelan di phpunit.xml.
     */
    public function createApplication()
    {
        $app = parent::createApplication();

        $connection = $app['config']->get('database.default');
        $database = $app['config']->get("database.connections.{$connection}.database");

        if ($database !== self::TEST_DATABASE) {
            throw new \RuntimeException(sprintf(
                'Tes dihentikan: database yang dipakai "%s" (koneksi %s), seharusnya "%s". '
                .'Jalankan "php artisan config:clear" lalu ulangi "php artisan test".',
                $database,
                $connection,
                self::TEST_DATABASE
            ));
        }

        return $app;
    }
}
