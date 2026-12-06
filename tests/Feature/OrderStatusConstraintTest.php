<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Menguji CHECK chk_orders_status di MySQL/MariaDB (foodsave_test).
 * Alur status mengikuti Figma dan Subbab 3.2.2:
 * dipesan -> disiapkan -> siap_diambil -> selesai, atau dibatalkan.
 */
class OrderStatusConstraintTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(); // butuh pesanan contoh dari data dummy
    }

    public function test_all_order_statuses_in_the_flow_are_accepted(): void
    {
        foreach (['dipesan', 'disiapkan', 'siap_diambil', 'selesai', 'dibatalkan'] as $status) {
            DB::table('orders')->where('order_id', 1)->update(['order_status' => $status]);

            $this->assertDatabaseHas('orders', ['order_id' => 1, 'order_status' => $status]);
        }
    }

    public function test_unknown_order_status_is_rejected_by_database(): void
    {
        $this->expectException(QueryException::class);

        DB::table('orders')->where('order_id', 1)->update(['order_status' => 'diproses']);
    }
}
