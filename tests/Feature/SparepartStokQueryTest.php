<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\SparepartType;
use App\Models\SparepartUnit;
use App\Models\User;
use App\Support\Sparepart\StokQuery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsSparepartFixture;
use Tests\TestCase;

class SparepartStokQueryTest extends TestCase
{
    use RefreshDatabase;
    use SeedsSparepartFixture;

    public function test_sisa_hanya_menghitung_unit_di_lemari()
    {
        $this->assertSame(3, StokQuery::sisaDiLemari($this->jenis['mainboard_z2c']));
        $this->assertSame(1, StokQuery::sisaDiLemari($this->jenis['baterai_fst']));
        $this->assertSame(0, StokQuery::sisaDiLemari($this->jenis['motor_sendun']));
    }

    public function test_ringkasan_memisahkan_sisa_dari_yang_sedang_dipesan()
    {
        $baris = StokQuery::ringkasan()->keyBy('id')[$this->jenis['baterai_fst']];
        $this->assertSame(1, $baris->sisa);
        $this->assertSame(2, $baris->dipesan);
    }

    public function test_jenis_tanpa_unit_tetap_muncul_dengan_sisa_nol()
    {
        $this->assertTrue(StokQuery::ringkasan()->contains('id', $this->jenis['motor_sendun']));

        $baris = StokQuery::ringkasan()->keyBy('id')[$this->jenis['motor_sendun']];
        $this->assertSame(0, $baris->sisa);
        $this->assertSame(0, $baris->dipesan);
    }

    public function test_batas_minimum_kosong_tidak_pernah_dianggap_menipis()
    {
        $baris = StokQuery::ringkasan()->keyBy('id')[$this->jenis['roda_tumtec']];
        $this->assertNull($baris->batas_minimum);
        $this->assertFalse($baris->menipis);
    }

    public function test_batas_minimum_kosong_dengan_sisa_nol_tetap_tidak_menipis()
    {
        // 0 <= null bernilai true di PHP, jadi hanya sisa 0 yang menguji penjagaan batas kosong
        $id = SparepartType::factory()->create(['batas_minimum' => null])->id;

        $baris = StokQuery::ringkasan()->keyBy('id')[$id];
        $this->assertSame(0, $baris->sisa);
        $this->assertFalse($baris->menipis);
        $this->assertNotContains($id, StokQuery::perluDipesan()->pluck('id')->all());
    }

    public function test_sisa_tepat_di_batas_sudah_dianggap_menipis()
    {
        SparepartType::find($this->jenis['kabel_lcd'])->update(['batas_minimum' => 2]);

        $baris = StokQuery::ringkasan()->keyBy('id')[$this->jenis['kabel_lcd']];
        $this->assertSame(2, $baris->batas_minimum);
        $this->assertTrue($baris->menipis);
    }

    public function test_perlu_dipesan_hanya_memuat_yang_menipis_dan_belum_dipesan()
    {
        $hasil = StokQuery::perluDipesan()->pluck('id')->all();

        $this->assertContains($this->jenis['motor_sendun'], $hasil);          // menipis, belum dipesan
        $this->assertNotContains($this->jenis['baterai_fst'], $hasil);        // menipis, tapi sudah dipesan
        $this->assertNotContains($this->jenis['kabel_lcd'], $hasil);          // sisa 2 di atas batas 1
        $this->assertNotContains($this->jenis['roda_tumtec'], $hasil);        // batas kosong
    }

    public function test_ringkasan_memuat_nama_merek()
    {
        $merek = Brand::create(['brand_name' => 'Merek Uji']);
        SparepartType::find($this->jenis['kabel_lcd'])->update(['brand_id' => $merek->id]);

        $ringkasan = StokQuery::ringkasan()->keyBy('id');
        $this->assertSame('Merek Uji', $ringkasan[$this->jenis['kabel_lcd']]->brand);
        $this->assertNull($ringkasan[$this->jenis['motor_sendun']]->brand);
    }

    public function test_jenis_yang_sudah_dihapus_keluar_dari_ringkasan_tapi_unitnya_masih_kenal_jenisnya()
    {
        SparepartType::find($this->jenis['kabel_lcd'])->delete();

        $this->assertFalse(StokQuery::ringkasan()->contains('id', $this->jenis['kabel_lcd']));
        $this->assertSame('Kabel LCD', SparepartUnit::find($this->unit['kabel_lcd_1'])->jenis->nama);
    }

    public function test_layar_stok_bisa_dibuka_semua_peran()
    {
        foreach (['administrator', 'staff', 'teknisi', 'viewer'] as $peran) {
            $this->actingAs(User::factory()->create(['role' => $peran]));

            $this->get(route('sparepart.stok'))
                ->assertOk()
                ->assertSee('Mainboard Z2C')
                ->assertSee('Motor Sendun')
                ->assertSee('Roda Tumtec');
        }
    }

    public function test_layar_perlu_dipesan_hanya_menampilkan_yang_perlu_dipesan()
    {
        $this->actingAs(User::factory()->create(['role' => 'viewer']));

        $this->get(route('sparepart.perlu-dipesan'))
            ->assertOk()
            ->assertSee('Motor Sendun')
            ->assertDontSee('Baterai FST')
            ->assertDontSee('Kabel LCD');
    }

    public function test_layar_stok_menolak_tamu()
    {
        $this->get('sparepart/stok')->assertRedirect(route('login'));
        $this->get('sparepart/perlu-dipesan')->assertRedirect(route('login'));
    }
}
