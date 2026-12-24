<?php

namespace Tests\Feature;

use App\Console\Commands\ImporStokSparepart;
use App\Models\AllProduct;
use App\Models\SparepartType;
use App\Models\SparepartUnit;
use App\Models\SparepartUnitLog;
use App\Models\User;
use App\Support\Sparepart\PembacaWorkbook;
use App\Support\Sparepart\StatusUnit;
use App\Support\Sparepart\StokQuery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Impor dari workbook buatan di tests/fixtures/stok (nama-namanya fiktif).
 *
 * Isinya: 5 jenis part, 8 unit di lemari, 4 unit keluar/dipakai.
 */
class SparepartImporTest extends TestCase
{
    use RefreshDatabase;

    private function impor(array $pilihan = []): string
    {
        $kode = Artisan::call('stok:impor', $pilihan + ['--berkas' => [
            base_path('tests/fixtures/stok/sumitomo.xlsx'),
            base_path('tests/fixtures/stok/sendun.xlsx'),
        ]]);

        // output() mengosongkan penampungnya, jadi cukup dibaca sekali
        $keluaran = Artisan::output();
        $this->assertSame(0, $kode, $keluaran);

        return $keluaran;
    }

    private function jenis(string $nama): SparepartType
    {
        return SparepartType::where('nama', $nama)->firstOrFail();
    }

    private function unitMilik(string $nama)
    {
        return SparepartUnit::where('sparepart_type_id', $this->jenis($nama)->id)->orderBy('id')->get();
    }

    /** Isi ketiga tabel apa adanya, untuk membuktikan tidak ada yang berubah. */
    private function potret(): array
    {
        return array_map(function ($tabel) {
            return DB::table($tabel)->orderBy('id')->get()->map(function ($baris) {
                return (array) $baris;
            })->all();
        }, ['sparepart_types', 'sparepart_units', 'sparepart_unit_logs']);
    }

    /** Baris uji untuk menguji penulisan tanpa workbook. */
    private function baris(string $status, array $isian = []): array
    {
        return $isian + [
            'status' => $status,
            'nama_jenis' => 'Part Uji',
            'serial' => null,
            'wo_no' => null,
            'serial_unit' => null,
            'pelanggan' => null,
            'sheet' => 'Uji',
            'baris' => 1,
        ];
    }

    private function tulisBaris(array $baris): array
    {
        return $this->app->make(ImporStokSparepart::class)->impor($baris);
    }

    private function checkBook(int $cbid, string $serialUnit = null, string $tanggalKeluar = null): int
    {
        $produk = AllProduct::factory()->create($serialUnit === null ? [] : ['Serial Number' => $serialUnit]);

        return DB::table('check_books')->insertGetId([
            'checkbook_id' => $cbid,
            'allproduct_id' => $produk->id,
            'check_out_date' => $tanggalKeluar,
        ]);
    }

    public function test_pembaca_menyeragamkan_baris_dan_mengabaikan_legenda()
    {
        $dilewati = [];
        $baris = PembacaWorkbook::baca(base_path('tests/fixtures/stok/sumitomo.xlsx'), 'Sp Z2C', 'G', $dilewati);

        $this->assertSame(
            ['Label', 'Used', 'Stock', 'Label', 'Stock', 'Stock', 'Label', 'Stock'],
            array_column($baris, 'status')
        );
        $this->assertSame('Monitor Z2C', $baris[1]['nama_jenis']);
        $this->assertSame('SER-001', $baris[1]['serial']);
        $this->assertSame('900000000003', $baris[1]['serial_unit']);
        $this->assertSame('PT Fiktif Tiga', $baris[1]['pelanggan']);
        // ' -' berarti tidak ada nomor seri
        $this->assertNull($baris[4]['serial']);
        $this->assertSame([11], array_column($dilewati, 'baris'));
    }

    public function test_tanda_setrip_bukan_nomor_dan_sn_unit_bukan_nomor_seri_part()
    {
        $baris = PembacaWorkbook::baca(base_path('tests/fixtures/stok/sendun.xlsx'), 'SP Sendun', 'H');

        $this->assertSame([null, null, null], array_column($baris, 'serial'));
        $this->assertSame([null, null, null], array_column($baris, 'wo_no'));
        $this->assertSame([null, '000000123', null], array_column($baris, 'serial_unit'));
        $this->assertSame('PT Fiktif Lima', $baris[2]['pelanggan']);
    }

    public function test_baris_label_menjadi_jenis_part_bukan_unit()
    {
        $this->impor();

        $this->assertSame(
            ['Battery (Sendun)', 'Battery (Tumtec)', 'Fiber Clamp', 'Mainboard Z2C', 'Monitor Z2C'],
            SparepartType::orderBy('nama')->pluck('nama')->all()
        );
        $this->assertSame(12, SparepartUnit::count());
        $this->assertTrue($this->jenis('Monitor Z2C')->berseri);
        $this->assertFalse($this->jenis('Fiber Clamp')->berseri);
        $this->assertFalse($this->jenis('Battery (Sendun)')->berseri);
        $this->assertNull($this->jenis('Battery (Sendun)')->batas_minimum);
    }

    public function test_baris_stock_menjadi_unit_di_lemari()
    {
        $this->impor();

        $this->assertSame(8, SparepartUnit::where('status', StatusUnit::DI_LEMARI)->count());
        $this->assertSame(8, StokQuery::ringkasan()->sum('sisa'));
        $this->assertSame(
            ['SER-002'],
            $this->unitMilik('Monitor Z2C')->where('status', StatusUnit::DI_LEMARI)->pluck('serial')->all()
        );
        $this->assertSame(0, SparepartUnit::where('status', StatusUnit::DIPESAN)->count());
    }

    public function test_baris_used_menjadi_unit_keluar_dengan_sebab_dipakai()
    {
        $this->impor();

        $keluar = SparepartUnit::where('status', StatusUnit::KELUAR)->get();
        $this->assertCount(4, $keluar);
        $this->assertSame([StatusUnit::SEBAB_DIPAKAI], $keluar->pluck('sebab_keluar')->unique()->values()->all());
        $this->assertSame([null], $keluar->pluck('diambil_oleh')->unique()->values()->all());

        // tiap unit punya satu baris riwayat, tanpa pengguna
        $this->assertSame(12, SparepartUnitLog::whereNull('dari_status')->whereNull('user_id')->count());
        $this->assertStringContainsString('PT Fiktif Tiga', $this->unitMilik('Monitor Z2C')->first()->keterangan);
    }

    public function test_pencocokan_memakai_nomor_wo_bila_wo_itu_ada()
    {
        $milikWo = $this->checkBook(501);
        // nomor seri unitnya cocok dengan Check Book lain: WO didahulukan
        $this->checkBook(502, '900000000001');
        DB::table('work_orders')->insert(['checkbook_id' => 501, 'wo_no' => "WO.UJI.0001\r"]);

        $this->impor();

        $this->assertSame(1, SparepartUnit::where('check_book_id', $milikWo)->count());
    }

    public function test_pencocokan_memakai_nomor_seri_unit_bila_check_book_hanya_satu()
    {
        $checkBook = $this->checkBook(601, "900000000002\r");

        $this->impor();

        $this->assertSame(1, SparepartUnit::where('check_book_id', $checkBook)->count());
    }

    public function test_unit_dengan_banyak_check_book_dilaporkan_tanpa_sambungan()
    {
        $this->checkBook(701, '900000000003');
        $this->checkBook(702, '900000000003');

        $keluaran = $this->impor();

        $unit = $this->unitMilik('Monitor Z2C')->first();
        $this->assertSame(StatusUnit::KELUAR, $unit->status);
        $this->assertSame(StatusUnit::SEBAB_DIPAKAI, $unit->sebab_keluar);
        $this->assertNull($unit->check_book_id);
        $this->assertStringContainsString('900000000003', $keluaran);
        $this->assertStringContainsString('2 Check Book', $keluaran);
    }

    public function test_part_bernama_sama_dipisahkan_per_mesin()
    {
        $this->impor();

        // Sendun: 1 di lemari + 1 terpakai; Tumtec: 1 di lemari
        $this->assertCount(2, $this->unitMilik('Battery (Sendun)'));
        $this->assertCount(1, $this->unitMilik('Battery (Tumtec)'));
        $this->assertFalse(SparepartType::where('nama', 'Battery')->exists());
    }

    public function test_check_book_yang_sudah_tutup_sebelum_periode_wo_tidak_disambung()
    {
        $this->checkBook(801, 'SN-LAMA', '11-Apr-2021');
        $wo = ['wo_no' => 'WO.RPR.MAP.26.0071', 'serial_unit' => 'SN-LAMA'];

        $hasil = $this->tulisBaris([$this->baris('Used', $wo)]);

        $unit = SparepartUnit::firstOrFail();
        $this->assertNull($unit->check_book_id);
        $this->assertSame(0, $hasil['tersambung']);
        $this->assertStringContainsString('di luar periode', $hasil['tanpa_sambungan'][0]['alasan']);
        // toko bisa melihat alasannya di riwayat unit
        $jejak = SparepartUnitLog::where('sparepart_unit_id', $unit->id)->value('keterangan');
        $this->assertStringContainsString('CB 801', $jejak);
        $this->assertStringContainsString('11-Apr-2021', $jejak);
        $this->assertStringContainsString('di luar periode', $jejak);
    }

    public function test_check_book_yang_tutup_di_dalam_periode_atau_masih_terbuka_tetap_disambung()
    {
        $tutup = $this->checkBook(802, 'SN-TUTUP', '05-Jan-2026');
        $buka = $this->checkBook(803, 'SN-BUKA');

        $this->tulisBaris([
            $this->baris('Used', ['wo_no' => 'WO.RPR.MAP.26.0001', 'serial_unit' => 'SN-TUTUP']),
            $this->baris('Used', ['wo_no' => 'WO.RPR.MAP.26.0002', 'serial_unit' => 'SN-BUKA']),
        ]);

        $this->assertSame([$tutup, $buka], SparepartUnit::orderBy('id')->pluck('check_book_id')->all());
    }

    public function test_baris_tanpa_wo_memakai_periode_sheet_lalu_periode_semua_baris()
    {
        $this->checkBook(804, 'SN-A', '2025-03-01');
        $this->checkBook(805, 'SN-B', '01-Mar-2024');

        $this->tulisBaris([
            // sheet ini berperiode 2026, jadi tutup 2025 sudah terlalu lama
            $this->baris('Used', ['sheet' => 'Satu', 'wo_no' => 'WO.RPR.MAP.26.0001']),
            $this->baris('Used', ['sheet' => 'Satu', 'serial_unit' => 'SN-A']),
            // sheet tanpa satu pun WO: periode tertua dari semua baris (2026)
            $this->baris('Used', ['sheet' => 'Dua', 'serial_unit' => 'SN-B']),
        ]);

        $this->assertSame(0, SparepartUnit::whereNotNull('check_book_id')->count());
    }

    public function test_nomor_wo_yang_cocok_tidak_disaring_periode()
    {
        $checkBook = $this->checkBook(806, null, '11-Apr-2021');
        DB::table('work_orders')->insert(['checkbook_id' => 806, 'wo_no' => 'WO.RPR.MAP.26.0009']);

        $this->tulisBaris([$this->baris('Used', ['wo_no' => 'WO.RPR.MAP.26.0009'])]);

        $this->assertSame($checkBook, SparepartUnit::firstOrFail()->check_book_id);
    }

    public function test_spasi_dan_pemisah_baris_di_ujung_tidak_menggandakan_jenis_part()
    {
        $this->tulisBaris([
            $this->baris('Label', ['nama_jenis' => 'Mainboard Z2C']),
        ]);
        $this->impor();

        $this->assertSame(1, SparepartType::where('nama', 'like', 'Mainboard Z2C%')->count());
        // 2 Used + 2 Stock di sheet Mainboard, 1 Stock di Sp Z2C
        $this->assertCount(5, $this->unitMilik('Mainboard Z2C'));
    }

    public function test_mode_coba_dulu_tidak_menulis_apa_pun()
    {
        $sebelum = $this->potret();

        $keluaran = $this->impor(['--coba-dulu' => true]);

        $this->assertSame($sebelum, $this->potret());
        $this->assertStringContainsString('COBA-DULU', $keluaran);
        $this->assertStringContainsString('Jenis part baru: 5', $keluaran);
        $this->assertStringContainsString('Unit baru di_lemari: 8', $keluaran);
        $this->assertStringContainsString('Unit baru keluar/dipakai: 4', $keluaran);
    }

    public function test_impor_kedua_kali_tidak_menggandakan_data()
    {
        $this->impor();
        $sebelum = $this->potret();

        $keluaran = $this->impor();

        $this->assertSame($sebelum, $this->potret());
        $this->assertStringContainsString('Unit baru di_lemari: 0', $keluaran);
        $this->assertStringContainsString('Unit baru keluar/dipakai: 0', $keluaran);
    }

    public function test_impor_ulang_tidak_menyentuh_lemari_yang_sudah_berubah()
    {
        $this->impor();
        $admin = User::factory()->create(['role' => 'administrator']);
        $this->actingAs($admin);

        $mainboard = $this->jenis('Mainboard Z2C');
        $monitor = $this->jenis('Monitor Z2C');
        $klem = $this->jenis('Fiber Clamp');
        $baterai = $this->jenis('Battery (Sendun)');

        // diambil (tak berseri dan berseri), dicatat hilang dan rusak
        $this->postJson(route('sparepart.ambil.simpan'), [
            'sparepart_type_id' => $mainboard->id, 'keterangan' => 'Uji',
        ])->assertOk();
        $this->postJson(route('sparepart.ambil.simpan'), [
            'sparepart_type_id' => $monitor->id,
            'sparepart_unit_id' => SparepartUnit::where('serial', 'SER-002')->value('id'),
            'keterangan' => 'Uji',
        ])->assertOk();
        $this->postJson(route('sparepart.keluar'), [
            'sparepart_unit_id' => $this->unitMilik('Fiber Clamp')->first()->id,
            'sebab' => StatusUnit::SEBAB_HILANG, 'keterangan' => 'Uji',
        ])->assertOk();
        $this->postJson(route('sparepart.keluar'), [
            'sparepart_unit_id' => $this->unitMilik('Fiber Clamp')->last()->id,
            'sebab' => StatusUnit::SEBAB_RUSAK, 'keterangan' => 'Uji',
        ])->assertOk();
        // pengambilan hasil impor dibatalkan: unit kembali ke lemari
        $this->deleteJson(route('sparepart.ambil.batal', $this->unitMilik('Battery (Sendun)')
            ->where('status', StatusUnit::KELUAR)->first()->id))->assertOk();
        // barang baru: pesan lalu terima, dan terima tanpa pesanan
        $this->postJson(route('sparepart.pesan'), ['sparepart_type_id' => $baterai->id, 'jumlah' => 3])->assertOk();
        $this->postJson(route('sparepart.terima'), ['sparepart_type_id' => $baterai->id, 'jumlah' => 2])->assertOk();
        $this->postJson(route('sparepart.terima'), ['sparepart_type_id' => $klem->id, 'jumlah' => 1])->assertOk();

        $sebelum = $this->potret();
        $this->impor();

        $this->assertSame($sebelum, $this->potret());
    }

    public function test_barang_yang_diterima_lewat_aplikasi_tidak_mengurangi_impor()
    {
        $baterai = SparepartType::factory()->create(['nama' => 'Battery (Sendun)', 'berseri' => false]);
        $this->actingAs(User::factory()->create(['role' => 'administrator']));
        $this->postJson(route('sparepart.terima'), ['sparepart_type_id' => $baterai->id, 'jumlah' => 5])->assertOk();
        auth()->logout();

        $this->impor();

        // 5 dari aplikasi, 2 dari spreadsheet
        $this->assertCount(7, $this->unitMilik('Battery (Sendun)'));
    }

    public function test_baris_baru_di_spreadsheet_hanya_menambah_kekurangannya()
    {
        $label = $this->baris('Label');
        $this->tulisBaris([$label, $this->baris('Used'), $this->baris('Stock')]);
        // unit Stock diambil sesudah impor pertama
        SparepartUnit::where('status', StatusUnit::DI_LEMARI)
            ->update(['status' => StatusUnit::KELUAR, 'sebab_keluar' => StatusUnit::SEBAB_DIPAKAI]);

        // spreadsheet bertambah satu baris Used
        $this->tulisBaris([$label, $this->baris('Used'), $this->baris('Used'), $this->baris('Stock')]);

        $this->assertSame(3, SparepartUnit::count());
        $this->assertSame(0, SparepartUnit::where('status', StatusUnit::DI_LEMARI)->count());
    }

    public function test_jenis_yang_sudah_dihapus_dicocokkan_dan_tidak_diisi_ulang()
    {
        SparepartType::factory()->create(['nama' => 'Fiber Clamp'])->delete();

        $keluaran = $this->impor();

        $this->assertSame(1, SparepartType::withTrashed()->where('nama', 'Fiber Clamp')->count());
        $this->assertSame(10, SparepartUnit::count());
        $this->assertStringContainsString('sudah dihapus', $keluaran);
    }

    public function test_nomor_seri_sama_boleh_di_jenis_lain_tetapi_tidak_di_jenis_yang_sama()
    {
        $hasil = $this->tulisBaris([
            $this->baris('Label', ['nama_jenis' => 'A']),
            $this->baris('Stock', ['nama_jenis' => 'A', 'serial' => 'X1']),
            $this->baris('Stock', ['nama_jenis' => 'A', 'serial' => 'x1', 'baris' => 9]),
            $this->baris('Label', ['nama_jenis' => 'B']),
            $this->baris('Stock', ['nama_jenis' => 'B', 'serial' => 'X1']),
        ]);

        $this->assertSame(2, SparepartUnit::count());
        $this->assertSame([9], array_column($hasil['dilewati'], 'baris'));
    }
}
