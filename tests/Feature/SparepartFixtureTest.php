<?php

namespace Tests\Feature;

use App\Models\SparepartType;
use App\Models\SparepartUnit;
use App\Models\SparepartUnitLog;
use App\Support\Sparepart\StatusUnit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsSparepartFixture;
use Tests\TestCase;

class SparepartFixtureTest extends TestCase
{
    use RefreshDatabase;
    use SeedsSparepartFixture;

    public function test_jumlah_unit_per_jenis_dan_status()
    {
        // label => [di_lemari, dipesan, keluar, batal]
        $harapan = [
            'mainboard_z2c' => [3, 0, 1, 0],
            'kabel_lcd' => [2, 0, 0, 0],
            'baterai_fst' => [1, 2, 0, 0],
            'motor_sendun' => [0, 0, 0, 0],
            'roda_tumtec' => [1, 0, 0, 0],
        ];
        $urutan = [StatusUnit::DI_LEMARI, StatusUnit::DIPESAN, StatusUnit::KELUAR, StatusUnit::BATAL];

        $this->assertSame(array_keys($harapan), array_keys($this->jenis));

        foreach ($harapan as $label => $jumlah) {
            foreach ($urutan as $i => $status) {
                $this->assertSame(
                    $jumlah[$i],
                    SparepartType::find($this->jenis[$label])->unit()->where('status', $status)->count(),
                    "{$label} / {$status}"
                );
            }
        }

        $this->assertSame(5, SparepartType::count());
        $this->assertSame(10, SparepartUnit::count());
        $this->assertCount(10, $this->unit);
    }

    public function test_berseri_batas_serial_dan_sebab_keluar()
    {
        $harapan = [
            'mainboard_z2c' => [true, 2],
            'kabel_lcd' => [false, 1],
            'baterai_fst' => [false, 3],
            'motor_sendun' => [false, 1],
            'roda_tumtec' => [false, null],
        ];

        foreach ($harapan as $label => list($berseri, $batas)) {
            $jenis = SparepartType::find($this->jenis[$label]);

            $this->assertSame($berseri, $jenis->berseri, $label);
            $this->assertEquals($batas, $jenis->batas_minimum, $label);
        }

        $this->assertNull(SparepartType::find($this->jenis['roda_tumtec'])->batas_minimum);

        foreach (['mainboard_s1' => 'S1', 'mainboard_s2' => 'S2', 'mainboard_s3' => 'S3'] as $label => $serial) {
            $unit = SparepartUnit::find($this->unit[$label]);

            $this->assertSame($serial, $unit->serial);
            $this->assertSame(StatusUnit::DI_LEMARI, $unit->status);
        }

        $keluar = SparepartUnit::find($this->unit['mainboard_dipakai']);

        $this->assertSame(StatusUnit::KELUAR, $keluar->status);
        $this->assertSame(StatusUnit::SEBAB_DIPAKAI, $keluar->sebab_keluar);
        $this->assertSame('mainboard_z2c', array_search($keluar->jenis->id, $this->jenis, true));
    }

    public function test_pemanggilan_ulang_tidak_menggandakan_fixture()
    {
        $this->seedSparepartFixture();

        $this->assertSame(5, SparepartType::count());
        $this->assertSame(10, SparepartUnit::count());
    }

    public function test_riwayat_mengisi_created_at_sendiri()
    {
        $log = SparepartUnitLog::create([
            'sparepart_unit_id' => $this->unit['kabel_lcd_1'],
            'dari_status' => StatusUnit::DI_LEMARI,
            'ke_status' => StatusUnit::KELUAR,
            'sebab' => StatusUnit::SEBAB_DIPAKAI,
        ]);

        $this->assertNotNull($log->fresh()->created_at);
    }
}
