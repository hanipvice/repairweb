<?php

namespace Tests\Feature;

use App\Support\Sparepart\StatusUnit;
use Tests\TestCase;

class SparepartStatusTest extends TestCase
{
    public function test_perpindahan_status_yang_diizinkan()
    {
        $this->assertTrue(StatusUnit::bolehPindah(StatusUnit::DIPESAN, StatusUnit::DI_LEMARI));
        $this->assertTrue(StatusUnit::bolehPindah(StatusUnit::DIPESAN, StatusUnit::BATAL));
        $this->assertTrue(StatusUnit::bolehPindah(StatusUnit::DI_LEMARI, StatusUnit::KELUAR));
        $this->assertTrue(StatusUnit::bolehPindah(StatusUnit::KELUAR, StatusUnit::DI_LEMARI));
    }

    public function test_perpindahan_status_yang_ditolak()
    {
        $this->assertFalse(StatusUnit::bolehPindah(StatusUnit::DIPESAN, StatusUnit::KELUAR));
        $this->assertFalse(StatusUnit::bolehPindah(StatusUnit::BATAL, StatusUnit::DI_LEMARI));
        $this->assertFalse(StatusUnit::bolehPindah(StatusUnit::DI_LEMARI, StatusUnit::DIPESAN));
        $this->assertFalse(StatusUnit::bolehPindah(StatusUnit::KELUAR, StatusUnit::BATAL));
    }

    public function test_status_tak_dikenal_tidak_bisa_berpindah()
    {
        $this->assertFalse(StatusUnit::bolehPindah('entah', StatusUnit::DI_LEMARI));
        $this->assertFalse(StatusUnit::bolehPindah(StatusUnit::DI_LEMARI, 'entah'));
    }

    public function test_daftar_status_dan_sebab_keluar()
    {
        $this->assertSame(['dipesan', 'batal', 'di_lemari', 'keluar'], StatusUnit::semua());
        $this->assertSame(['dipakai', 'hilang', 'rusak', 'dikembalikan'], StatusUnit::sebabKeluar());
    }
}
