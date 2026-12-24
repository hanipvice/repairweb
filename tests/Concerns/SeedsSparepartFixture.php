<?php

namespace Tests\Concerns;

use App\Models\SparepartType;
use App\Models\SparepartUnit;
use App\Support\Sparepart\StatusUnit;

/**
 * Fixture deterministik untuk test stok sparepart. Setiap jenis mewakili satu
 * keadaan stok:
 *
 *   mainboard_z2c  berseri, aman di atas batas
 *   kabel_lcd      tak berseri, aman di atas batas
 *   baterai_fst    menipis, tapi sudah dipesan
 *   motor_sendun   menipis dan belum dipesan (tanpa unit sama sekali)
 *   roda_tumtec    batas kosong, tidak pernah menipis
 *
 * setUp() di sini mengisi $jenis dan $unit. Kelas pemakai yang mendefinisikan
 * setUp() sendiri menimpanya, jadi harus memanggil seedSparepartFixture() sendiri.
 * Database harus segar (RefreshDatabase) karena nama jenis unik.
 */
trait SeedsSparepartFixture
{
    /** @var array label => sparepart_types.id */
    protected $jenis;

    /** @var array label => sparepart_units.id */
    protected $unit;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedSparepartFixture();
    }

    protected function seedSparepartFixture(): void
    {
        // idempoten: setUp() sudah membuat fixture, pemanggilan ulang tidak menggandakan
        if ($this->jenis !== null) {
            return;
        }

        // label => [nama, berseri, batas_minimum]
        $daftarJenis = [
            'mainboard_z2c' => ['Mainboard Z2C', true, 2],
            'kabel_lcd' => ['Kabel LCD', false, 1],
            'baterai_fst' => ['Baterai FST', false, 3],
            'motor_sendun' => ['Motor Sendun', false, 1],
            'roda_tumtec' => ['Roda Tumtec', false, null],
        ];

        foreach ($daftarJenis as $label => list($nama, $berseri, $batas)) {
            $this->jenis[$label] = SparepartType::factory()->create([
                'nama' => $nama,
                'berseri' => $berseri,
                'batas_minimum' => $batas,
            ])->id;
        }

        $dipesan = ['status' => StatusUnit::DIPESAN];

        // label unit => [label jenis, kekhasan]
        $daftarUnit = [
            'mainboard_s1' => ['mainboard_z2c', ['serial' => 'S1']],
            'mainboard_s2' => ['mainboard_z2c', ['serial' => 'S2']],
            'mainboard_s3' => ['mainboard_z2c', ['serial' => 'S3']],
            'mainboard_dipakai' => ['mainboard_z2c', [
                'serial' => 'S4',
                'status' => StatusUnit::KELUAR,
                'sebab_keluar' => StatusUnit::SEBAB_DIPAKAI,
                'keterangan' => 'Dipakai untuk unit kantor',
                'diambil_pada' => '2026-12-01 09:00:00',
            ]],
            'kabel_lcd_1' => ['kabel_lcd', []],
            'kabel_lcd_2' => ['kabel_lcd', []],
            'baterai_di_lemari' => ['baterai_fst', []],
            'baterai_dipesan_1' => ['baterai_fst', $dipesan],
            'baterai_dipesan_2' => ['baterai_fst', $dipesan],
            'roda_di_lemari' => ['roda_tumtec', []],
        ];

        foreach ($daftarUnit as $label => list($labelJenis, $kekhasan)) {
            $this->unit[$label] = SparepartUnit::factory()->create($kekhasan + [
                'sparepart_type_id' => $this->jenis[$labelJenis],
            ])->id;
        }
    }
}
