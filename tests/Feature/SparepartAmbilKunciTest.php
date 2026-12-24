<?php

namespace Tests\Feature;

use App\Models\SparepartUnit;
use App\Models\SparepartUnitLog;
use App\Models\User;
use App\Support\Sparepart\StatusUnit;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabaseState;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\SeedsSparepartFixture;
use Tests\TestCase;

/**
 * Dua teknisi mengetuk unit yang sama bersamaan. Ditiru dengan koneksi database
 * kedua yang menyela di tengah request.
 *
 * Sengaja tanpa RefreshDatabase: koneksi kedua hanya bisa melihat baris yang
 * sudah di-commit, sedangkan RefreshDatabase membungkus test dalam transaksi.
 */
class SparepartAmbilKunciTest extends TestCase
{
    use SeedsSparepartFixture;

    /** @var \Illuminate\Database\Connection */
    private $pesaing;

    protected function setUp(): void
    {
        parent::setUp();

        $this->artisan('migrate:fresh')->run();
        $this->seedSparepartFixture();

        config(['database.connections.pesaing' => config('database.connections.mysql')]);
        $this->pesaing = DB::connection('pesaing');
        $this->pesaing->statement('SET SESSION innodb_lock_wait_timeout = 1');
    }

    protected function tearDown(): void
    {
        DB::purge('pesaing');
        // baris di sini ter-commit; test berikutnya harus migrate ulang
        $this->artisan('migrate:fresh')->run();
        RefreshDatabaseState::$migrated = false;

        parent::tearDown();
    }

    private function ambil(array $isian)
    {
        $teknisi = User::factory()->create(['role' => 'teknisi']);

        return $this->actingAs($teknisi)->postJson(
            route('sparepart.ambil.simpan'),
            $isian + ['keterangan' => 'Uji kunci']
        );
    }

    /**
     * Sesudah request membaca unit di dalam transaksinya, koneksi kedua mencoba
     * merebut baris yang sama. Hasilnya dikembalikan lewat $direbut.
     */
    private function sisipkanPerebut(int $unitId, &$direbut): void
    {
        $direbut = null;

        DB::listen(function ($query) use ($unitId, &$direbut) {
            if ($direbut !== null || $query->connectionName !== 'mysql' || DB::transactionLevel() === 0
                || stripos($query->sql, 'select') !== 0 || strpos($query->sql, 'sparepart_units') === false) {
                return;
            }

            try {
                $this->pesaing->table('sparepart_units')->where('id', $unitId)
                    ->update(['status' => StatusUnit::KELUAR]);
                $direbut = true;
            } catch (QueryException $e) {
                // 1205: menunggu kunci sampai habis waktu
                $this->assertSame(1205, $e->errorInfo[1]);
                $direbut = false;
            }
        });
    }

    public function test_unit_berseri_terkunci_antara_dibaca_dan_ditulis()
    {
        $this->sisipkanPerebut($this->unit['mainboard_s1'], $direbut);

        $this->ambil([
            'sparepart_type_id' => $this->jenis['mainboard_z2c'],
            'sparepart_unit_id' => $this->unit['mainboard_s1'],
        ])->assertOk();

        $this->assertFalse($direbut, 'baris unit tidak dikunci saat statusnya dibaca');
        $this->assertSame(1, SparepartUnitLog::count());
    }

    public function test_unit_tak_berseri_terkunci_antara_dipilih_dan_ditulis()
    {
        // unit tertua jenis itu yang dipilih
        $this->sisipkanPerebut($this->unit['kabel_lcd_1'], $direbut);

        $this->ambil(['sparepart_type_id' => $this->jenis['kabel_lcd']])->assertOk();

        $this->assertFalse($direbut, 'baris unit tidak dikunci saat dipilih');
        $this->assertSame(1, SparepartUnitLog::count());
    }

    public function test_unit_yang_direbut_sebelum_terkunci_ditolak()
    {
        $id = $this->unit['mainboard_s1'];
        $direbut = false;

        // pesaing menang di sela pemeriksaan awal dan transaksi
        DB::listen(function ($query) use ($id, &$direbut) {
            if ($direbut || $query->connectionName !== 'mysql' || strpos($query->sql, 'sparepart_types') === false) {
                return;
            }

            $direbut = true;
            $this->pesaing->table('sparepart_units')->where('id', $id)->update(['status' => StatusUnit::KELUAR]);
        });

        $this->ambil([
            'sparepart_type_id' => $this->jenis['mainboard_z2c'],
            'sparepart_unit_id' => $id,
        ])->assertStatus(409);

        $this->assertTrue($direbut);
        $this->assertSame(0, SparepartUnitLog::count());
        $this->assertNull(SparepartUnit::find($id)->diambil_oleh);
    }
}
