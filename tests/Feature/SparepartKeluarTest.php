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

    private function kembali(string $labelUnit, string $keterangan = 'Ketemu di laci meja kerja')
    {
        return $this->postJson('sparepart/kembali', [
            'sparepart_unit_id' => $this->unit[$labelUnit],
            'keterangan' => $keterangan,
        ]);
    }

    /** Tag <option> di dalam satu templat pilihan unit pada layar stok. */
    private function pilihan(string $templat, string $labelJenis): array
    {
        $halaman = $this->get('sparepart/stok')->assertOk()->getContent();
        $pola = '#<template id="' . $templat . '-' . $this->jenis[$labelJenis] . '">(.*?)</template>#s';
        $this->assertSame(1, preg_match($pola, $halaman, $cocok), "templat $templat $labelJenis tidak ada");
        preg_match_all('#<option value="([^"]*)"#', $cocok[1], $nilai);

        return $nilai[1];
    }

    public function test_nomor_seri_tidak_terpilih_sendiri_saat_catat_keluar()
    {
        // pilihan pertama kosong: tanpa ini unit S1 yang terhapus bila admin lupa memilih
        $this->assertSame(
            ['', (string) $this->unit['mainboard_s1'], (string) $this->unit['mainboard_s2'], (string) $this->unit['mainboard_s3']],
            $this->pilihan('pilihan-keluar', 'mainboard_z2c')
        );
        // tak berseri: unitnya tak bisa dibedakan, tetap terpilih otomatis
        $this->assertSame(
            [(string) $this->unit['kabel_lcd_1'], (string) $this->unit['kabel_lcd_2']],
            $this->pilihan('pilihan-keluar', 'kabel_lcd')
        );
        // isian tersembunyi tidak boleh wajib, yang tampil wajib
        $this->get('sparepart/stok')->assertSee("prop('required', berseri)", false);
    }

    public function test_unit_yang_dicatat_keluar_bisa_kembali_ke_lemari()
    {
        foreach (StatusUnit::sebabKeluar() as $sebab) {
            if ($sebab === StatusUnit::SEBAB_DIPAKAI) {
                continue;
            }

            SparepartUnitLog::query()->delete();
            $this->keluar('mainboard_s1', $sebab)->assertOk();
            $this->assertSame(2, StokQuery::sisaDiLemari($this->jenis['mainboard_z2c']));

            $this->kembali('mainboard_s1')->assertOk();

            $unit = $this->unit('mainboard_s1');
            $this->assertSame(StatusUnit::DI_LEMARI, $unit->status);
            $this->assertNull($unit->sebab_keluar);
            $this->assertNull($unit->keterangan);
            $this->assertSame('S1', $unit->serial);
            $this->assertSame(3, StokQuery::sisaDiLemari($this->jenis['mainboard_z2c']));

            $this->assertSame(2, SparepartUnitLog::count());
            $log = SparepartUnitLog::orderBy('id', 'desc')->first();
            $this->assertSame(
                [StatusUnit::KELUAR, StatusUnit::DI_LEMARI, null, 'Ketemu di laci meja kerja', $this->staff->id],
                [$log->dari_status, $log->ke_status, $log->sebab, $log->keterangan, (int) $log->user_id]
            );
        }

        // administrator juga boleh
        $this->actingAs($this->pengguna('administrator'));
        $this->keluar('kabel_lcd_1', StatusUnit::SEBAB_HILANG)->assertOk();
        $this->kembali('kabel_lcd_1')->assertOk();
    }

    public function test_hanya_unit_yang_keluar_bukan_dipakai_yang_bisa_dikembalikan()
    {
        // 'mainboard_dipakai' milik alur batal ambil
        foreach (['mainboard_dipakai', 'kabel_lcd_1', 'baterai_dipesan_1'] as $labelUnit) {
            $sebelum = $this->unit($labelUnit)->getAttributes();
            $this->kembali($labelUnit)->assertStatus(409);
            $this->assertSame($sebelum, $this->unit($labelUnit)->getAttributes());
        }

        $this->postJson('sparepart/kembali', ['sparepart_unit_id' => 999999, 'keterangan' => 'x'])
            ->assertStatus(404);
        $this->assertSame(0, SparepartUnitLog::count());
    }

    public function test_mengembalikan_wajib_berketerangan_dan_hanya_untuk_staff_dan_administrator()
    {
        $this->keluar('kabel_lcd_1', StatusUnit::SEBAB_HILANG)->assertOk();

        $this->kembali('kabel_lcd_1', '  ')->assertStatus(422)->assertJsonValidationErrors('keterangan');
        $this->kembali('kabel_lcd_1', str_repeat('a', 501))->assertStatus(422);
        $this->get('sparepart/stok')->assertSee('tombol-kembalikan');

        foreach (['teknisi', 'viewer'] as $peran) {
            $this->actingAs($this->pengguna($peran));
            $this->kembali('kabel_lcd_1')->assertStatus(403);
            $this->get('sparepart/stok')->assertDontSee('tombol-kembalikan')->assertDontSee('<template', false);
        }

        $this->app['auth']->logout();
        $this->kembali('kabel_lcd_1')->assertStatus(401);

        $this->assertSame(StatusUnit::KELUAR, $this->unit('kabel_lcd_1')->status);
        $this->assertSame(1, SparepartUnitLog::count());
    }

    public function test_pilihan_kembalikan_hanya_memuat_unit_yang_bisa_dikembalikan()
    {
        // unit dipakai tidak memunculkan tombolnya
        $this->get('sparepart/stok')->assertDontSee('data-templat="pilihan-kembali"', false);

        $this->keluar('mainboard_s2', StatusUnit::SEBAB_RUSAK)->assertOk();

        $this->assertSame(['', (string) $this->unit['mainboard_s2']], $this->pilihan('pilihan-kembali', 'mainboard_z2c'));
    }
}
