<?php

namespace Tests\Feature;

use App\Models\SparepartType;
use App\Models\SparepartUnit;
use App\Models\SparepartUnitLog;
use App\Models\User;
use App\Support\Sparepart\StatusUnit;
use App\Support\Sparepart\StokQuery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsSparepartFixture;
use Tests\TestCase;

/** Part keluar bukan karena perbaikan: hilang, rusak, atau dikembalikan ke principal. */
class SparepartKeluarTest extends TestCase
{
    use RefreshDatabase;
    use SeedsSparepartFixture;

    /** @var \App\Models\User */
    private $staff;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedSparepartFixture();

        $this->staff = $this->pengguna('staff');
        $this->actingAs($this->staff);
    }

    private function pengguna(string $peran): User
    {
        return User::factory()->create(['role' => $peran]);
    }

    private function keluar(string $labelUnit, string $sebab, string $keterangan = 'Selisih saat hitung ulang')
    {
        return $this->postJson('sparepart/keluar', [
            'sparepart_unit_id' => $this->unit[$labelUnit],
            'sebab' => $sebab,
            'keterangan' => $keterangan,
        ]);
    }

    private function unit(string $labelUnit): SparepartUnit
    {
        return SparepartUnit::find($this->unit[$labelUnit]);
    }

    private function assertMasihDiLemari(string $labelUnit)
    {
        $this->assertSame(StatusUnit::DI_LEMARI, $this->unit($labelUnit)->status);
        $this->assertNull($this->unit($labelUnit)->sebab_keluar);
        $this->assertSame(0, SparepartUnitLog::count());
    }

    public function test_unit_hilang_keluar_dari_hitungan_stok()
    {
        $this->keluar('kabel_lcd_1', StatusUnit::SEBAB_HILANG)->assertOk();

        $unit = $this->unit('kabel_lcd_1');
        $this->assertSame(StatusUnit::KELUAR, $unit->status);
        $this->assertSame(StatusUnit::SEBAB_HILANG, $unit->sebab_keluar);
        $this->assertSame('Selisih saat hitung ulang', $unit->keterangan);
        // bukan pengambilan: tidak ada pengambil maupun Check Book
        $this->assertNull($unit->diambil_oleh);
        $this->assertNull($unit->diambil_pada);
        $this->assertNull($unit->check_book_id);
        $this->assertSame(1, StokQuery::sisaDiLemari($this->jenis['kabel_lcd']));

        $this->assertSame(1, SparepartUnitLog::count());
        $log = SparepartUnitLog::first();
        $this->assertSame(
            [$this->unit['kabel_lcd_1'], StatusUnit::DI_LEMARI, StatusUnit::KELUAR, StatusUnit::SEBAB_HILANG, 'Selisih saat hitung ulang', $this->staff->id],
            [(int) $log->sparepart_unit_id, $log->dari_status, $log->ke_status, $log->sebab, $log->keterangan, (int) $log->user_id]
        );

        // dua sebab lainnya juga diterima dan tersimpan apa adanya
        $this->keluar('kabel_lcd_2', StatusUnit::SEBAB_RUSAK)->assertOk();
        $this->keluar('mainboard_s1', StatusUnit::SEBAB_DIKEMBALIKAN)->assertOk();
        $this->assertSame(StatusUnit::SEBAB_RUSAK, $this->unit('kabel_lcd_2')->sebab_keluar);
        $this->assertSame(StatusUnit::SEBAB_DIKEMBALIKAN, $this->unit('mainboard_s1')->sebab_keluar);
        $this->assertSame(0, StokQuery::sisaDiLemari($this->jenis['kabel_lcd']));
        $this->assertSame(2, StokQuery::sisaDiLemari($this->jenis['mainboard_z2c']));
    }

    public function test_sebab_dipakai_ditolak_di_jalur_ini()
    {
        foreach ([StatusUnit::SEBAB_DIPAKAI, 'dijual', ''] as $sebab) {
            $this->keluar('kabel_lcd_1', $sebab)->assertStatus(422)->assertJsonValidationErrors('sebab');
        }

        $this->assertMasihDiLemari('kabel_lcd_1');
    }

    public function test_keterangan_wajib_diisi()
    {
        foreach (['', "  \r\n "] as $keterangan) {
            $this->keluar('kabel_lcd_1', StatusUnit::SEBAB_HILANG, $keterangan)
                ->assertStatus(422)->assertJsonValidationErrors('keterangan');
        }

        $this->keluar('kabel_lcd_1', StatusUnit::SEBAB_HILANG, str_repeat('a', 501))
            ->assertStatus(422)->assertJsonValidationErrors('keterangan');

        $this->assertMasihDiLemari('kabel_lcd_1');
    }

    public function test_unit_yang_belum_datang_tidak_bisa_dinyatakan_hilang()
    {
        $this->keluar('baterai_dipesan_1', StatusUnit::SEBAB_HILANG)->assertStatus(409);

        $this->assertSame(StatusUnit::DIPESAN, $this->unit('baterai_dipesan_1')->status);
        $this->assertNull($this->unit('baterai_dipesan_1')->sebab_keluar);

        // yang sudah keluar pun tidak bisa ditimpa sebabnya
        $this->keluar('mainboard_dipakai', StatusUnit::SEBAB_HILANG)->assertStatus(409);
        $this->assertSame(StatusUnit::SEBAB_DIPAKAI, $this->unit('mainboard_dipakai')->sebab_keluar);
        $this->assertSame('Dipakai untuk unit kantor', $this->unit('mainboard_dipakai')->keterangan);

        $this->assertSame(0, SparepartUnitLog::count());

        $this->postJson('sparepart/keluar', [
            'sparepart_unit_id' => 999999,
            'sebab' => StatusUnit::SEBAB_HILANG,
            'keterangan' => 'x',
        ])->assertStatus(404);
    }

    public function test_pengeluaran_ini_tidak_bisa_dibatalkan_lewat_batal_ambil()
    {
        $this->keluar('kabel_lcd_1', StatusUnit::SEBAB_RUSAK)->assertOk();

        $this->deleteJson('sparepart/ambil/' . $this->unit['kabel_lcd_1'])->assertStatus(409);

        $this->assertSame(StatusUnit::KELUAR, $this->unit('kabel_lcd_1')->status);
        $this->assertSame(StatusUnit::SEBAB_RUSAK, $this->unit('kabel_lcd_1')->sebab_keluar);
        $this->assertSame(1, SparepartUnitLog::count());
    }

    public function test_hanya_staff_dan_administrator_yang_boleh_mencatat_keluar()
    {
        $this->get('sparepart/stok')->assertOk()->assertSee('tombol-keluar');

        foreach (['teknisi', 'viewer'] as $peran) {
            $this->actingAs($this->pengguna($peran));

            $this->get('sparepart/stok')->assertOk()->assertDontSee('tombol-keluar');
            $this->keluar('kabel_lcd_1', StatusUnit::SEBAB_HILANG)->assertStatus(403);
        }

        $this->app['auth']->logout();
        $this->keluar('kabel_lcd_1', StatusUnit::SEBAB_HILANG)->assertStatus(401);

        $this->assertMasihDiLemari('kabel_lcd_1');
    }

    public function test_isian_batas_minimum_hanya_tampil_untuk_administrator()
    {
        foreach (['staff', 'teknisi', 'viewer'] as $peran) {
            $this->actingAs($this->pengguna($peran));

            $this->get('sparepart/stok')->assertOk()->assertDontSee('form-batas');
        }

        $this->actingAs($this->pengguna('administrator'));

        $this->get('sparepart/stok')->assertOk()
            ->assertSee('form-batas')
            // alamat yang dituju isian tiap jenis
            ->assertSee(route('sparepart.batas', $this->jenis['roda_tumtec']));
    }

    public function test_batas_nol_dan_batas_kosong_berbeda_artinya()
    {
        $this->actingAs($this->pengguna('administrator'));
        $url = 'sparepart/jenis/' . $this->jenis['motor_sendun'] . '/batas';
        $perlu = function () {
            return StokQuery::perluDipesan()->pluck('id')->all();
        };

        // 0: ditandai begitu lemari kosong
        $this->put($url, ['batas_minimum' => '0'])->assertOk();
        $this->assertSame(0, SparepartType::find($this->jenis['motor_sendun'])->batas_minimum);
        $this->assertContains($this->jenis['motor_sendun'], $perlu());

        // kosong (kiriman form biasa): tidak pernah ditandai
        $this->put($url, ['batas_minimum' => ''])->assertOk();
        $this->assertNull(SparepartType::find($this->jenis['motor_sendun'])->batas_minimum);
        $this->assertNotContains($this->jenis['motor_sendun'], $perlu());

        // batas bukan perpindahan status unit
        $this->assertSame(0, SparepartUnitLog::count());
    }
}
