<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\SparepartType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsSparepartFixture;
use Tests\TestCase;

/**
 * Layar kelola jenis part. Sebelum ada form ini satu-satunya penulis
 * sparepart_types adalah perintah impor, sehingga merek dan model cocok tidak
 * pernah terisi dan jenis baru dari principal tidak bisa dicatat sama sekali.
 */
class SparepartJenisTest extends TestCase
{
    use RefreshDatabase;
    use SeedsSparepartFixture;

    /** @var int */
    private $merek;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedSparepartFixture();

        $this->merek = Brand::create(['brand_name' => 'Sumitomo'])->id;
    }

    private function pengguna(string $peran): User
    {
        return User::factory()->create(['role' => $peran]);
    }

    private function isian(array $ubahan = []): array
    {
        return $ubahan + [
            'nama' => 'Pisau Pemotong Z2C',
            'brand_id' => $this->merek,
            'model_cocok' => 'Z2C',
            'berseri' => 1,
            'batas_minimum' => 3,
        ];
    }

    private function tambah(array $ubahan = [])
    {
        return $this->postJson(route('sparepart.jenis.simpan'), $this->isian($ubahan));
    }

    private function ubah($id, array $ubahan = [])
    {
        return $this->putJson(route('sparepart.jenis.ubah', $id), $this->isian($ubahan));
    }

    public function test_administrator_menambah_jenis_part_lengkap_dengan_merek_dan_model_cocok()
    {
        $this->actingAs($this->pengguna('administrator'));

        $this->tambah()->assertOk();

        $jenis = SparepartType::where('nama', 'Pisau Pemotong Z2C')->firstOrFail();
        $this->assertSame((int) $this->merek, (int) $jenis->brand_id);
        $this->assertSame('Z2C', $jenis->model_cocok);
        $this->assertTrue($jenis->berseri);
        $this->assertSame(3, $jenis->batas_minimum);
    }

    public function test_administrator_menyunting_jenis_part_hasil_impor()
    {
        $this->actingAs($this->pengguna('administrator'));
        $id = $this->jenis['motor_sendun'];

        // yang hasil impor: merek dan model cocok masih kosong
        $this->assertNull(SparepartType::find($id)->model_cocok);

        $this->ubah($id, [
            'nama' => 'Motor Sendun',
            'model_cocok' => 'FST-16S',
            'berseri' => 0,
            'batas_minimum' => '',
        ])->assertOk();

        $jenis = SparepartType::find($id);
        $this->assertSame('Motor Sendun', $jenis->nama);
        $this->assertSame((int) $this->merek, (int) $jenis->brand_id);
        $this->assertSame('FST-16S', $jenis->model_cocok);
        $this->assertFalse($jenis->berseri);
        $this->assertNull($jenis->batas_minimum);
    }

    public function test_merek_dan_model_cocok_boleh_dikosongkan_lagi()
    {
        $this->actingAs($this->pengguna('administrator'));
        $id = $this->jenis['kabel_lcd'];

        $this->ubah($id, ['nama' => 'Kabel LCD', 'brand_id' => '', 'model_cocok' => ''])->assertOk();

        $jenis = SparepartType::find($id);
        $this->assertNull($jenis->brand_id);
        $this->assertNull($jenis->model_cocok);
    }

    public function test_nama_ganda_ditolak_dengan_pesan_validasi()
    {
        $this->actingAs($this->pengguna('administrator'));

        $this->tambah(['nama' => 'Kabel LCD'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('nama');

        $this->assertSame(1, SparepartType::where('nama', 'Kabel LCD')->count());
    }

    public function test_nama_milik_jenis_yang_sudah_dihapus_juga_ditolak_dengan_pesan_validasi()
    {
        // indeks unik tabel ini mencakup baris terhapus: tanpa penjagaan ini
        // penyimpanan melempar galat database, bukan pesan validasi
        $this->actingAs($this->pengguna('administrator'));
        SparepartType::find($this->jenis['roda_tumtec'])->delete();

        $this->tambah(['nama' => 'Roda Tumtec'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('nama');
    }

    public function test_jenis_boleh_disunting_tanpa_mengubah_namanya_sendiri()
    {
        $this->actingAs($this->pengguna('administrator'));

        $this->ubah($this->jenis['kabel_lcd'], ['nama' => 'Kabel LCD'])
            ->assertOk()
            ->assertJsonMissingValidationErrors('nama');
    }

    public function test_hanya_administrator_yang_boleh_mengelola_jenis_part()
    {
        $id = $this->jenis['kabel_lcd'];

        foreach (['staff', 'teknisi', 'viewer'] as $peran) {
            $this->actingAs($this->pengguna($peran));

            $this->tambah()->assertStatus(403);
            $this->ubah($id, ['nama' => 'Diubah Peran Lain'])->assertStatus(403);
        }

        $this->app['auth']->logout();
        $this->tambah()->assertStatus(401);
        $this->ubah($id, ['nama' => 'Diubah Tamu'])->assertStatus(401);

        $this->assertSame('Kabel LCD', SparepartType::find($id)->nama);
        $this->assertSame(0, SparepartType::where('nama', 'Pisau Pemotong Z2C')->count());
    }

    public function test_hanya_administrator_yang_melihat_tombol_kelola_jenis()
    {
        foreach (['staff', 'teknisi', 'viewer'] as $peran) {
            $this->actingAs($this->pengguna($peran));
            $this->get('sparepart/stok')->assertOk()->assertDontSee('tombol-jenis');
        }

        $this->actingAs($this->pengguna('administrator'))
            ->get('sparepart/stok')
            ->assertOk()
            ->assertSee('tombol-jenis')
            ->assertSee(route('sparepart.jenis.simpan'))
            ->assertSee(route('sparepart.jenis.ubah', $this->jenis['kabel_lcd']));
    }

    public function test_isian_jenis_ditolak_bila_merek_tidak_dikenal_atau_batas_di_luar_rentang()
    {
        $this->actingAs($this->pengguna('administrator'));

        $this->tambah(['brand_id' => $this->merek + 999])->assertStatus(422)->assertJsonValidationErrors('brand_id');
        $this->tambah(['batas_minimum' => -1])->assertStatus(422)->assertJsonValidationErrors('batas_minimum');
        $this->tambah(['nama' => ''])->assertStatus(422)->assertJsonValidationErrors('nama');

        $this->assertSame(0, SparepartType::where('nama', 'Pisau Pemotong Z2C')->count());
    }

    public function test_menyunting_jenis_dengan_isian_sebagian_ditolak_tanpa_mengubah_apa_pun()
    {
        // permintaan sebagian tidak boleh diterapkan separuh: isian yang tidak
        // ikut terkirim akan terbaca sebagai 'biarkan' untuk sebagian kolom dan
        // 'kosongkan' untuk sebagian yang lain
        $this->actingAs($this->pengguna('administrator'));
        $id = $this->jenis['kabel_lcd'];
        SparepartType::find($id)->update(['brand_id' => $this->merek, 'model_cocok' => 'Z1C']);

        foreach (['batas_minimum', 'brand_id', 'model_cocok'] as $hilang) {
            $isian = $this->isian(['nama' => 'Kabel LCD']);
            unset($isian[$hilang]);

            $this->putJson(route('sparepart.jenis.ubah', $id), $isian)
                ->assertStatus(422)
                ->assertJsonValidationErrors($hilang);
        }

        $jenis = SparepartType::find($id);
        $this->assertSame(1, $jenis->batas_minimum);
        $this->assertSame((int) $this->merek, (int) $jenis->brand_id);
        $this->assertSame('Z1C', $jenis->model_cocok);
    }
}
