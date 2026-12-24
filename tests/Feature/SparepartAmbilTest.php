<?php

namespace Tests\Feature;

use App\Http\Controllers\SparepartAmbilController;
use App\Models\AllProduct;
use App\Models\CheckBook;
use App\Models\SparepartType;
use App\Models\SparepartUnit;
use App\Models\SparepartUnitLog;
use App\Models\User;
use App\Support\Sparepart\StatusUnit;
use App\Support\Sparepart\StokQuery;
use Database\Seeders\ReferenceDataSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\Concerns\SeedsSparepartFixture;
use Tests\TestCase;

class SparepartAmbilTest extends TestCase
{
    use RefreshDatabase;
    use SeedsSparepartFixture;

    /** @var \App\Models\User */
    private $teknisi;

    /** @var \App\Models\CheckBook */
    private $checkBook;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedSparepartFixture();
        $this->seed(ReferenceDataSeeder::class);

        $this->teknisi = $this->pengguna('teknisi');
        $this->checkBook = $this->checkBook(2046, 2, 'Sumitomo', 'Splicer Z2C', 'SN-844911');
    }

    private function pengguna(string $peran): User
    {
        return User::factory()->create(['role' => $peran]);
    }

    private function checkBook(int $cbid, int $status, string $merek, string $model, string $serial): CheckBook
    {
        $produk = AllProduct::factory()->create([
            'MERK' => $merek,
            'NAMA ITEM' => $model,
            'Serial Number' => $serial,
            'MITRA' => "PT. Uji Coba\r",
        ]);

        return CheckBook::factory()->create([
            'checkbook_id' => $cbid,
            'repair_status_id' => $status,
            'allproduct_id' => $produk->id,
        ]);
    }

    private function ambil(array $isian, User $sebagai = null)
    {
        return $this->actingAs($sebagai ?? $this->teknisi)->postJson(route('sparepart.ambil.simpan'), $isian);
    }

    private function ambilKabel(User $sebagai = null)
    {
        return $this->ambil([
            'sparepart_type_id' => $this->jenis['kabel_lcd'],
            'check_book_id' => $this->checkBook->id,
        ], $sebagai);
    }

    private function batal(int $unitId, User $sebagai = null)
    {
        return $this->actingAs($sebagai ?? $this->teknisi)->deleteJson(route('sparepart.ambil.batal', $unitId));
    }

    private function unitTerambil(): SparepartUnit
    {
        return SparepartUnit::where('sparepart_type_id', $this->jenis['kabel_lcd'])
            ->where('status', StatusUnit::KELUAR)
            ->firstOrFail();
    }

    public function test_teknisi_mengambil_part_tak_berseri_untuk_check_book()
    {
        $this->ambilKabel()->assertOk();

        $unit = $this->unitTerambil();
        $this->assertSame(StatusUnit::SEBAB_DIPAKAI, $unit->sebab_keluar);
        $this->assertSame($this->checkBook->id, (int) $unit->check_book_id);
        $this->assertSame($this->teknisi->id, (int) $unit->diambil_oleh);
        $this->assertNotNull($unit->diambil_pada);
    }

    public function test_jenis_berseri_wajib_menyebut_unit_mana()
    {
        $isian = [
            'sparepart_type_id' => $this->jenis['mainboard_z2c'],
            'check_book_id' => $this->checkBook->id,
        ];

        $this->ambil($isian)->assertStatus(422)->assertJsonValidationErrors('sparepart_unit_id');

        // unit milik jenis lain juga ditolak
        $this->ambil($isian + ['sparepart_unit_id' => $this->unit['kabel_lcd_1']])
            ->assertStatus(422)->assertJsonValidationErrors('sparepart_unit_id');

        $this->assertSame(0, SparepartUnitLog::count());

        $this->ambil($isian + ['sparepart_unit_id' => $this->unit['mainboard_s2']])->assertOk();
        $this->assertSame(StatusUnit::KELUAR, SparepartUnit::find($this->unit['mainboard_s2'])->status);
        $this->assertSame(StatusUnit::DI_LEMARI, SparepartUnit::find($this->unit['mainboard_s1'])->status);
    }

    public function test_pengambilan_tanpa_check_book_wajib_memberi_keterangan()
    {
        $isian = ['sparepart_type_id' => $this->jenis['kabel_lcd']];

        $this->ambil($isian)->assertStatus(422)->assertJsonValidationErrors('keterangan');
        $this->ambil($isian + ['keterangan' => '   '])->assertStatus(422);
        $this->assertSame(2, StokQuery::sisaDiLemari($this->jenis['kabel_lcd']));

        $this->ambil($isian + ['keterangan' => 'Unit pinjaman'])->assertOk();

        $unit = $this->unitTerambil();
        $this->assertNull($unit->check_book_id);
        $this->assertSame('Unit pinjaman', $unit->keterangan);
    }

    public function test_check_book_yang_tidak_ada_ditolak_saat_mengambil()
    {
        $this->ambil(['sparepart_type_id' => $this->jenis['kabel_lcd'], 'check_book_id' => 999999])
            ->assertStatus(422)->assertJsonValidationErrors('check_book_id');

        $this->assertSame(2, StokQuery::sisaDiLemari($this->jenis['kabel_lcd']));
    }

    public function test_pengambilan_mengurangi_sisa_dan_menulis_riwayat()
    {
        $this->assertSame(2, StokQuery::sisaDiLemari($this->jenis['kabel_lcd']));

        $this->ambilKabel()->assertOk();

        $this->assertSame(1, StokQuery::sisaDiLemari($this->jenis['kabel_lcd']));
        $this->assertSame(1, SparepartUnitLog::count());

        $log = SparepartUnitLog::first();
        $this->assertSame($this->unitTerambil()->id, (int) $log->sparepart_unit_id);
        $this->assertSame(StatusUnit::DI_LEMARI, $log->dari_status);
        $this->assertSame(StatusUnit::KELUAR, $log->ke_status);
        $this->assertSame(StatusUnit::SEBAB_DIPAKAI, $log->sebab);
        $this->assertSame($this->teknisi->id, (int) $log->user_id);
    }

    public function test_unit_yang_sudah_keluar_tidak_bisa_diambil_lagi()
    {
        $isian = [
            'sparepart_type_id' => $this->jenis['mainboard_z2c'],
            'sparepart_unit_id' => $this->unit['mainboard_s1'],
            'check_book_id' => $this->checkBook->id,
        ];
        $lain = $this->pengguna('teknisi');

        $this->ambil($isian)->assertOk();
        $tanggapan = $this->ambil($isian, $lain);

        $tanggapan->assertStatus(409);
        $this->assertStringContainsString('S1', $tanggapan->json('message'));
        $this->assertSame(1, SparepartUnitLog::count());
        $this->assertSame($this->teknisi->id, (int) SparepartUnit::find($this->unit['mainboard_s1'])->diambil_oleh);
    }

    public function test_stok_habis_dibalas_409()
    {
        $this->ambilKabel()->assertOk();
        $this->ambilKabel()->assertOk();

        $tanggapan = $this->ambilKabel();

        $tanggapan->assertStatus(409);
        $this->assertStringContainsString('Kabel LCD', $tanggapan->json('message'));
        $this->assertSame(2, SparepartUnitLog::count());
    }

    public function test_teknisi_hanya_boleh_membatalkan_pengambilannya_sendiri()
    {
        $this->ambilKabel()->assertOk();
        $unit = $this->unitTerambil();

        $this->batal($unit->id, $this->pengguna('teknisi'))->assertStatus(403);
        $this->assertSame(StatusUnit::KELUAR, $unit->fresh()->status);
        $this->assertSame(1, SparepartUnitLog::count());

        // staff dan administrator bebas
        $this->batal($unit->id, $this->pengguna('staff'))->assertOk();
        $this->assertSame(StatusUnit::DI_LEMARI, $unit->fresh()->status);
    }

    public function test_pembatalan_mengembalikan_unit_ke_lemari_dan_menulis_riwayat()
    {
        $this->ambilKabel()->assertOk();
        $unit = $this->unitTerambil();

        $this->batal($unit->id)->assertOk();

        $unit = $unit->fresh();
        $this->assertSame(StatusUnit::DI_LEMARI, $unit->status);
        $this->assertNull($unit->sebab_keluar);
        $this->assertNull($unit->check_book_id);
        $this->assertNull($unit->keterangan);
        $this->assertNull($unit->diambil_oleh);
        $this->assertNull($unit->diambil_pada);
        $this->assertSame(2, StokQuery::sisaDiLemari($this->jenis['kabel_lcd']));

        $this->assertSame(2, SparepartUnitLog::count());
        $log = SparepartUnitLog::orderBy('id', 'desc')->first();
        $this->assertSame(StatusUnit::KELUAR, $log->dari_status);
        $this->assertSame(StatusUnit::DI_LEMARI, $log->ke_status);
        $this->assertStringContainsString((string) $this->checkBook->checkbook_id, $log->keterangan);
    }

    public function test_pembatalan_ditolak_bila_check_book_sudah_selesai_diperbaiki()
    {
        $this->ambilKabel()->assertOk();
        $unit = $this->unitTerambil();
        CheckBook::where('id', $this->checkBook->id)->update(['repair_status_id' => 5]);

        $this->batal($unit->id)->assertStatus(403);
        $this->assertSame(StatusUnit::KELUAR, $unit->fresh()->status);
        $this->assertSame(1, SparepartUnitLog::count());

        $this->batal($unit->id, $this->pengguna('administrator'))->assertOk();
    }

    public function test_teknisi_bisa_membatalkan_pengambilan_tanpa_check_book_miliknya()
    {
        $this->ambil([
            'sparepart_type_id' => $this->jenis['kabel_lcd'],
            'keterangan' => 'Stok meja kerja',
        ])->assertOk();

        $this->batal($this->unitTerambil()->id)->assertOk();
    }

    public function test_hanya_pengambilan_yang_bisa_dibatalkan()
    {
        $admin = $this->pengguna('administrator');

        // masih di lemari
        $this->batal($this->unit['kabel_lcd_1'], $admin)->assertStatus(409);

        SparepartUnit::where('id', $this->unit['kabel_lcd_1'])->update([
            'status' => StatusUnit::KELUAR,
            'sebab_keluar' => StatusUnit::SEBAB_HILANG,
        ]);
        $this->batal($this->unit['kabel_lcd_1'], $admin)->assertStatus(409);

        $this->batal(999999, $admin)->assertStatus(404);
        $this->assertSame(0, SparepartUnitLog::count());
    }

    public function test_daftar_stok_tetap_tampil_saat_check_book_pengambilan_sudah_tidak_ada()
    {
        $this->ambilKabel()->assertOk();
        SparepartUnit::where('id', $this->unitTerambil()->id)->update(['check_book_id' => 999999]);

        $this->actingAs($this->teknisi)->get(route('sparepart.stok'))->assertOk();
        $this->actingAs($this->teknisi)->get(route('sparepart.ambil'))
            ->assertOk()->assertSee('Check Book tidak ditemukan');

        // tidak bisa dipastikan masih diperbaiki, jadi hanya staff/admin yang boleh membatalkan
        $this->batal($this->unitTerambil()->id)->assertStatus(403);
        $this->batal($this->unitTerambil()->id, $this->pengguna('staff'))->assertOk();
    }

    public function test_unit_dikerjakan_memuat_tiga_status_perbaikan_saja()
    {
        $this->checkBook(3001, 1, 'Tumtec', 'FST-16S', 'SN-1');
        $this->checkBook(3003, 3, 'Sumitomo', 'Z1C', 'SN-3');
        $this->checkBook(3005, 5, 'Sumitomo', 'Z1C', 'SN-5');

        $daftar = app(SparepartAmbilController::class)->unitDikerjakan();

        $this->assertSame([3003, 3001, 2046], $daftar->pluck('cbid')->all());

        $baris = $daftar->last();
        $this->assertSame($this->checkBook->id, $baris->id);
        $this->assertSame('Sumitomo', $baris->merek);
        $this->assertSame('Splicer Z2C', $baris->model);
        $this->assertSame('SN-844911', $baris->serial);
        $this->assertSame('PT. Uji Coba', $baris->pelanggan);
    }

    public function test_pencarian_menjangkau_check_book_berstatus_lain()
    {
        $this->checkBook(3005, 5, 'Sumitomo', 'Z1C', 'SN-LAMA-77');

        $this->actingAs($this->teknisi)->get(route('sparepart.ambil'))
            ->assertOk()->assertSee('SN-844911')->assertDontSee('SN-LAMA-77');

        foreach (['LAMA-77', '3005'] as $cari) {
            $this->actingAs($this->teknisi)->get(route('sparepart.ambil', ['cari' => $cari]))
                ->assertOk()->assertSee('SN-LAMA-77')->assertDontSee('SN-844911');
        }
    }

    public function test_part_yang_cocok_dengan_model_unit_ditandai_pada_unitnya()
    {
        $cocok = SparepartType::factory()->create(['nama' => 'LCD Z2C', 'model_cocok' => 'Z2C'])->id;
        $lain = SparepartType::factory()->create(['nama' => 'LCD T400S', 'model_cocok' => 'T400S'])->id;
        $t400 = $this->checkBook(3010, 2, 'Sumitomo', 'T-400S', 'SN-T4');

        $daftar = app(SparepartAmbilController::class)->unitDikerjakan()->keyBy('id');

        $this->assertSame([$cocok], $daftar[$this->checkBook->id]->cocok);
        $this->assertSame([$lain], $daftar[$t400->id]->cocok);
    }

    public function test_halaman_menampilkan_sisa_dan_nomor_seri_yang_bisa_diambil()
    {
        $this->actingAs($this->teknisi)->get(route('sparepart.ambil'))
            ->assertOk()
            ->assertSee('Mainboard Z2C')
            ->assertSee('data-unit="' . $this->unit['mainboard_s1'] . '"', false)
            ->assertDontSee('data-unit="' . $this->unit['mainboard_dipakai'] . '"', false)
            ->assertSee('Bukan untuk unit pelanggan');
    }

    public function test_viewer_dan_tamu_tidak_bisa_memakai_jalur_ambil()
    {
        $isian = ['sparepart_type_id' => $this->jenis['kabel_lcd'], 'keterangan' => 'x'];

        $this->postJson(route('sparepart.ambil.simpan'), $isian)->assertStatus(401);
        $this->deleteJson(route('sparepart.ambil.batal', $this->unit['mainboard_dipakai']))->assertStatus(401);

        $viewer = $this->pengguna('viewer');
        $this->actingAs($viewer)->get(route('sparepart.ambil'))->assertStatus(403);
        $this->ambil($isian, $viewer)->assertStatus(403);
        $this->batal($this->unit['mainboard_dipakai'], $viewer)->assertStatus(403);

        $this->assertSame(0, SparepartUnitLog::count());
    }

    public function test_setiap_route_ambil_dijaga_auth()
    {
        // DenyViewerWrites meloloskan tamu, jadi 'auth' di route adalah satu-satunya pagar
        $ditemukan = 0;

        foreach (Route::getRoutes() as $route) {
            if (strpos($route->uri(), 'sparepart/ambil') !== 0) {
                continue;
            }

            $ditemukan++;
            $this->assertContains('auth', $route->gatherMiddleware(), $route->uri());
        }

        $this->assertSame(3, $ditemukan);
    }

    public function test_menu_samping_mengikuti_peran()
    {
        foreach (['teknisi' => true, 'staff' => true, 'administrator' => true, 'viewer' => false] as $peran => $bisaAmbil) {
            $html = $this->actingAs($this->pengguna($peran))->get(route('sparepart.stok'))->assertOk()->getContent();

            $this->assertSame($bisaAmbil, (bool) preg_match('#href="[^"]*sparepart/ambil"#', $html), "ambil: $peran");
            $this->assertMatchesRegularExpression('#href="[^"]*sparepart/stok"#', $html, "stok: $peran");
            $this->assertMatchesRegularExpression('#<a[^>]+nav-link[^>]+href="[^"]*sparepart/perlu-dipesan"#', $html, "perlu dipesan: $peran");
        }
    }
}
