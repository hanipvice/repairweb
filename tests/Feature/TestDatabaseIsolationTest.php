<?php

namespace Tests\Feature;

use Tests\TestCase;

class TestDatabaseIsolationTest extends TestCase
{
    public function test_test_suite_tidak_memakai_database_produksi()
    {
        $this->assertNotSame(
            'repairwo_db',
            config('database.connections.mysql.database'),
            'Test berjalan di database produksi; RefreshDatabase akan menghapus data nyata.'
        );
    }

    public function test_database_test_memakai_mysql_bukan_sqlite()
    {
        // STR_TO_DATE, REGEXP, dan CAST AS DECIMAL hanya ada di MySQL
        $this->assertSame('mysql', config('database.default'));
    }
}
