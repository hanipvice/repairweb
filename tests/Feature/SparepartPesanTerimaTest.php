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

class SparepartPesanTerimaTest extends TestCase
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

    private function pesan(string $label, int $jumlah)
    {
        return $this->postJson('sparepart/pesan', [
            'sparepart_type_id' => $this->jenis[$label],
            'jumlah' => $jumlah,
        ]);
    }

    private function batalPesan(string $label, int $jumlah)
    {
        return $this->deleteJson('sparepart/pesan', [
            'sparepart_type_id' => $this->jenis[$label],
            'jumlah' => $jumlah,
        ]);
    }

    private function terima(string $label, int $jumlah, array $isian = [])
    {
        return $this->postJson('sparepart/terima', $isian + [
            'sparepart_type_id' => $this->jenis[$label],
            'jumlah' => $jumlah,
        ]);
    }

    /** Jumlah unit satu jenis pada satu status. */
    private function hitung(string $label, string $status): int
    {
        return SparepartUnit::where('sparepart_type_id', $this->jenis[$label])->where('status', $status)->count();
    }

    private function status(string $labelUnit): string
    {
        return SparepartUnit::find($this->unit[$labelUnit])->status;
    }

    /** Setiap baris riwayat sebagai [unit, dari, ke, pelaku]. */
    private function riwayat(): array
    {
        return SparepartUnitLog::orderBy('id')->get()->map(function (SparepartUnitLog $log) {
            return [(int) $log->sparepart_unit_id, $log->dari_status, $log->ke_status, (int) $log->user_id];
        })->all();
    }

    private function assertTidakAdaYangBerubah()
    {
        $this->assertSame(10, SparepartUnit::count());
        $this->assertSame(2, $this->hitung('baterai_fst', StatusUnit::DIPESAN));
        $this->assertSame(0, SparepartUnitLog::count());
    }

    public function test_menandai_dipesan_membuat_baris_berstatus_dipesan()
    {
        $this->pesan('motor_sendun', 2)->assertOk();

        $this->assertSame(2, $this->hitung('motor_sendun', StatusUnit::DIPESAN));
        $this->assertSame(0, StokQuery::sisaDiLemari($this->jenis['motor_sendun']));

        $baru = SparepartUnit::where('sparepart_type_id', $this->jenis['motor_sendun'])->orderBy('id')->pluck('id');
        $this->assertSame([
            [(int) $baru[0], null, StatusUnit::DIPESAN, $this->staff->id],
            [(int) $baru[1], null, StatusUnit::DIPESAN, $this->staff->id],
        ], $this->riwayat());
    }

    public function test_batal_pesan_memindahkan_baris_tertua_ke_batal()
    {
        // melebihi yang dipesan ditolak utuh, bukan dibatalkan sebagian
        $this->batalPesan('baterai_fst', 3)->assertStatus(422)->assertJsonValidationErrors('jumlah');
        $this->assertTidakAdaYangBerubah();

        $this->batalPesan('baterai_fst', 1)->assertOk();

        $this->assertSame(StatusUnit::BATAL, $this->status('baterai_dipesan_1'));
        $this->assertSame(StatusUnit::DIPESAN, $this->status('baterai_dipesan_2'));
        $this->assertSame(StatusUnit::DI_LEMARI, $this->status('baterai_di_lemari'));
        $this->assertSame([
            [$this->unit['baterai_dipesan_1'], StatusUnit::DIPESAN, StatusUnit::BATAL, $this->staff->id],
        ], $this->riwayat());
    }

    public function test_terima_barang_mengubah_baris_dipesan_menjadi_di_lemari()
    {
        $this->terima('baterai_fst', 2)->assertOk();

        $this->assertSame(10, SparepartUnit::count()); // tidak ada baris baru
        $this->assertSame(StatusUnit::DI_LEMARI, $this->status('baterai_dipesan_1'));
        $this->assertSame(StatusUnit::DI_LEMARI, $this->status('baterai_dipesan_2'));
        $this->assertNotNull(SparepartUnit::find($this->unit['baterai_dipesan_1'])->masuk_pada);
        $this->assertSame(3, StokQuery::sisaDiLemari($this->jenis['baterai_fst']));
        $this->assertSame([
            [$this->unit['baterai_dipesan_1'], StatusUnit::DIPESAN, StatusUnit::DI_LEMARI, $this->staff->id],
            [$this->unit['baterai_dipesan_2'], StatusUnit::DIPESAN, StatusUnit::DI_LEMARI, $this->staff->id],
        ], $this->riwayat());
    }

    public function test_terima_barang_tanpa_pesanan_membuat_baris_baru()
    {
        $this->terima('motor_sendun', 2)->assertOk();

        $this->assertSame(12, SparepartUnit::count());
        $this->assertSame(2, StokQuery::sisaDiLemari($this->jenis['motor_sendun']));
        $this->assertSame([null, null], SparepartUnitLog::pluck('dari_status')->all());
        $this->assertSame(
            [StatusUnit::DI_LEMARI, StatusUnit::DI_LEMARI],
            SparepartUnitLog::pluck('ke_status')->all()
        );

        // datang lebih banyak daripada yang dipesan: dua baris pesanan dipakai, satu dibuat
        $this->terima('baterai_fst', 3)->assertOk();

        $this->assertSame(13, SparepartUnit::count());
        $this->assertSame(0, $this->hitung('baterai_fst', StatusUnit::DIPESAN));
        $this->assertSame(4, StokQuery::sisaDiLemari($this->jenis['baterai_fst']));
        $this->assertSame(5, SparepartUnitLog::count());
    }

    public function test_terima_sebagian_menyisakan_pesanan_sesuai_pilihan_admin()
    {
        $this->terima('baterai_fst', 1, ['sisa_pesanan' => StatusUnit::BATAL])->assertOk();

        $this->assertSame(StatusUnit::DI_LEMARI, $this->status('baterai_dipesan_1'));
        $this->assertSame(StatusUnit::BATAL, $this->status('baterai_dipesan_2'));
        $this->assertSame(0, $this->hitung('baterai_fst', StatusUnit::DIPESAN));
        $this->assertSame(2, SparepartUnitLog::count());

        // pilihan sebaliknya: sisanya tetap ditunggu, begitu juga bila tidak dipilih
        $this->pesan('motor_sendun', 3)->assertOk();
        $this->terima('motor_sendun', 1, ['sisa_pesanan' => StatusUnit::DIPESAN])->assertOk();
        $this->assertSame(2, $this->hitung('motor_sendun', StatusUnit::DIPESAN));
        $this->terima('motor_sendun', 1)->assertOk();
        $this->assertSame(1, $this->hitung('motor_sendun', StatusUnit::DIPESAN));
        $this->assertSame(2, $this->hitung('motor_sendun', StatusUnit::DI_LEMARI));
        $this->assertSame(0, $this->hitung('motor_sendun', StatusUnit::BATAL));

        $this->terima('motor_sendun', 1, ['sisa_pesanan' => StatusUnit::KELUAR])
            ->assertStatus(422)->assertJsonValidationErrors('sisa_pesanan');
    }

    public function test_jenis_berseri_wajib_mengisi_nomor_seri_sebanyak_jumlah()
    {
        $salah = [
            [],
            ['serial' => ['N1']],
            ['serial' => ['N1', 'N2', 'N3']],
            ['serial' => ['N1', '  ']],
        ];

        foreach ($salah as $isian) {
            $this->terima('mainboard_z2c', 2, $isian)->assertStatus(422);
        }
        $this->assertTidakAdaYangBerubah();

        $this->terima('mainboard_z2c', 2, ['serial' => [" N1\r\n", 'N2']])->assertOk();

        $this->assertSame(['N1', 'N2'], SparepartUnit::where('id', '>', $this->unit['roda_di_lemari'])
            ->orderBy('id')->pluck('serial')->all());
        $this->assertSame(5, StokQuery::sisaDiLemari($this->jenis['mainboard_z2c']));
    }

    public function test_nomor_seri_ganda_ditolak()
    {
        $this->terima('mainboard_z2c', 1, ['serial' => ['S1']])
            ->assertStatus(422)->assertJsonValidationErrors('serial');
        // unit yang sudah keluar masih memegang nomornya
        $this->terima('mainboard_z2c', 1, ['serial' => ['S4']])->assertStatus(422);
        // satu bentrok menggagalkan seluruh kiriman
        $this->terima('mainboard_z2c', 2, ['serial' => ['BARU', 'S1']])->assertStatus(422);
        // ganda di dalam kiriman yang sama, besar kecil huruf diabaikan
        $this->terima('mainboard_z2c', 2, ['serial' => ['baru', 'BARU']])->assertStatus(422);
        $this->assertTidakAdaYangBerubah();

        // baris pesanan pun tidak boleh ikut berpindah
        $this->pesan('mainboard_z2c', 2)->assertOk();
        $this->terima('mainboard_z2c', 2, ['serial' => ['BARU', 'S2']])->assertStatus(422);
        $this->assertSame(2, $this->hitung('mainboard_z2c', StatusUnit::DIPESAN));
        $this->assertSame(2, SparepartUnitLog::count());

        // unit batal tidak menahan nomor serinya
        SparepartUnit::find($this->unit['mainboard_s3'])->update(['status' => StatusUnit::BATAL]);
        $this->terima('mainboard_z2c', 1, ['serial' => ['S3']])->assertOk();
    }

    public function test_nomor_seri_yang_sama_boleh_dipakai_jenis_lain()
    {
        // principal berbeda punya ruang nomor seri sendiri-sendiri
        $lain = SparepartType::factory()->create(['nama' => 'Mainboard Sendun', 'berseri' => true])->id;

        $this->postJson('sparepart/terima', ['sparepart_type_id' => $lain, 'jumlah' => 1, 'serial' => ['S1']])
            ->assertOk();
        $this->assertSame(1, StokQuery::sisaDiLemari($lain));

        // di jenisnya sendiri tetap ditolak
        $this->postJson('sparepart/terima', ['sparepart_type_id' => $lain, 'jumlah' => 1, 'serial' => ['S1']])
            ->assertStatus(422)->assertJsonValidationErrors('serial');
    }

    public function test_batas_minimum_hanya_boleh_diubah_administrator()
    {
        $url = 'sparepart/jenis/' . $this->jenis['kabel_lcd'] . '/batas';
        $batas = function () {
            return SparepartType::find($this->jenis['kabel_lcd'])->batas_minimum;
        };

        foreach (['staff', 'teknisi', 'viewer'] as $peran) {
            $this->actingAs($this->pengguna($peran))->putJson($url, ['batas_minimum' => 9])->assertStatus(403);
        }
        $this->assertSame(1, $batas());

        $this->actingAs($this->pengguna('administrator'));

        $this->putJson($url, ['batas_minimum' => 9])->assertOk();
        $this->assertSame(9, $batas());

        // permintaan tanpa isian tidak boleh diam-diam mengosongkan batas
        $this->putJson($url, [])->assertStatus(422);
        $this->putJson($url, ['batas_minimum' => -1])->assertStatus(422);
        $this->assertSame(9, $batas());

        $this->putJson($url, ['batas_minimum' => ''])->assertOk();
        $this->assertNull($batas());
    }

    public function test_perlu_dipesan_membisu_setelah_ditandai_dipesan_dan_kembali_setelah_dibatalkan()
    {
        $perlu = function () {
            return StokQuery::perluDipesan()->pluck('id')->all();
        };

        $this->assertContains($this->jenis['motor_sendun'], $perlu());

        $this->pesan('motor_sendun', 1)->assertOk();
        $this->assertNotContains($this->jenis['motor_sendun'], $perlu());

        $this->batalPesan('motor_sendun', 1)->assertOk();
        $this->assertContains($this->jenis['motor_sendun'], $perlu());
    }

    public function test_hanya_staff_dan_administrator_yang_melihat_dan_memakai_aksi_pesanan()
    {
        // jenis yang sudah dipesan tetap tampil supaya bisa diterima atau dibatalkan
        $this->get('sparepart/perlu-dipesan')->assertOk()
            ->assertSee('Sedang Dipesan')
            ->assertSee('Baterai FST')
            ->assertSee('tombol-terima')
            ->assertSee('tombol-batal-pesan');

        foreach (['teknisi', 'viewer'] as $peran) {
            $this->actingAs($this->pengguna($peran));

            $this->get('sparepart/perlu-dipesan')->assertOk()->assertDontSee('tombol-terima');
            $this->pesan('motor_sendun', 1)->assertStatus(403);
            $this->batalPesan('baterai_fst', 1)->assertStatus(403);
            $this->terima('baterai_fst', 1)->assertStatus(403);
        }

        $this->app['auth']->logout();
        $this->pesan('motor_sendun', 1)->assertStatus(401);
        $this->batalPesan('baterai_fst', 1)->assertStatus(401);
        $this->terima('baterai_fst', 1)->assertStatus(401);
        $this->putJson('sparepart/jenis/' . $this->jenis['kabel_lcd'] . '/batas', ['batas_minimum' => 9])
            ->assertStatus(401);

        $this->assertTidakAdaYangBerubah();
    }
}
