<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\DB;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    /**
     * Pagar database produksi.
     *
     * Dipasang di sini, bukan sesudah parent::setUp(), karena parent::setUp()
     * sudah menjalankan RefreshDatabase dan kawan-kawan lewat method ini.
     */
    protected function setUpTraits()
    {
        // Lewat koneksi (bukan config) supaya DATABASE_URL ikut terbaca; tidak membuka koneksi.
        $database = DB::connection()->getDatabaseName();

        // Allowlist: nama produksi bisa beda-beda. Awalan, agar sufiks parallel testing lolos.
        if (strpos((string) $database, 'repairwo_db_test') !== 0) {
            throw new RuntimeException(
                "Test dihentikan: database aktif adalah '{$database}', "
                ."padahal harus berawalan 'repairwo_db_test'. "
                .'Periksa phpunit.xml dan bootstrap/cache/config.php.'
            );
        }

        return parent::setUpTraits();
    }
}
