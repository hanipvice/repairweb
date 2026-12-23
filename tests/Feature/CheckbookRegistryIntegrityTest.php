<?php

namespace Tests\Feature;

use App\Models\CheckBook;
use App\Models\Officer;
use App\Support\Checkbook\CheckbookFilter;
use App\Support\Checkbook\CheckbookQuery;
use App\Support\Checkbook\ColumnRegistry;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use LogicException;
use Tests\Concerns\SeedsCheckbookFixture;
use Tests\TestCase;

class CheckbookRegistryIntegrityTest extends TestCase
{
    use RefreshDatabase;
    use SeedsCheckbookFixture;

    public function test_setiap_kolom_data_di_view_punya_entri_registry()
    {
        $pengecualian = ['Action', 'Export'];       // kontrol, bukan data
        foreach ($this->kolomDataDariView() as $key) {
            if (in_array($key, $pengecualian, true)) {
                continue;
            }
            $this->assertTrue(ColumnRegistry::has($key), "Kolom view '{$key}' tidak ada di registry");
        }
    }

    public function test_setiap_entri_registry_ada_di_view_kecuali_kolom_panel_details()
    {
        $hanyaDiDetails = ['battery_sn', 'adaptors'];   // §7.2
        $kolomView = $this->kolomDataDariView();
        $this->assertCount(26, ColumnRegistry::all());
        foreach (array_keys(ColumnRegistry::all()) as $key) {
            if (in_array($key, $hanyaDiDetails, true)) {
                continue;
            }
            $this->assertContains($key, $kolomView, "Entri registry '{$key}' tidak tampil di view");
        }
    }

    public function test_registry_menutup_seluruh_kolom_pencarian_global_yang_ada_sekarang()
    {
        // 26 ekspresi di $searchableColumns milik CheckbookController
        foreach ($this->ekspresiPencarianLama() as $expr) {
            $this->assertContains($expr, ColumnRegistry::searchableExpressions(), "Ekspresi pencarian '{$expr}' hilang");
        }
    }

    public function test_operator_sesuai_tipe_kolom()
    {
        $this->assertContains('contain', ColumnRegistry::operators('mitra'));
        $this->assertNotContains('contain', ColumnRegistry::operators('check_in_date'));
        $this->assertNotContains('>=', ColumnRegistry::operators('mitra'));
        $this->assertContains('>=', ColumnRegistry::operators('arccountsplicer'));
        foreach (array_keys(ColumnRegistry::all()) as $key) {
            $this->assertContains('kosong', ColumnRegistry::operators($key));
            $this->assertContains('tidak kosong', ColumnRegistry::operators($key));
        }
    }

    public function test_hanya_cbid_yang_ekspresi_pencariannya_berbeda()
    {
        $this->assertSame('CAST(check_books.checkbook_id AS CHAR)', ColumnRegistry::searchExpression('id'));
        foreach (array_keys(ColumnRegistry::all()) as $key) {
            if ($key === 'id') {
                continue;
            }
            $this->assertSame(ColumnRegistry::sqlExpression($key), ColumnRegistry::searchExpression($key));
        }
    }

    public function test_kunci_di_luar_registry_ditolak()
    {
        $kunci = 'check_books.id) OR 1=1 --';
        $this->assertFalse(ColumnRegistry::has($kunci));

        foreach (['label', 'type', 'sqlExpression', 'searchExpression', 'operators', 'choices'] as $method) {
            try {
                ColumnRegistry::$method($kunci);
                $this->fail("{$method}() menerima kunci di luar registry");
            } catch (InvalidArgumentException $e) {
                $this->addToAssertionCount(1);
            }
        }
    }

    public function test_kolom_tanpa_penanda_penyimpanan_gagal_dengan_pesan_yang_menyebut_kolomnya()
    {
        // 'mitra' bukan kolom angka, jadi tidak punya 'stored_as_text'
        $this->expectException(LogicException::class);
        $this->expectExceptionMessage("Kolom Check Book 'mitra' tidak mendeklarasikan 'stored_as_text'; kolom bertipe number wajib mengisinya.");

        ColumnRegistry::storedAsText('mitra');
    }

    public function test_label_diambil_dari_definisi_kolom()
    {
        $this->assertSame('Received By', ColumnRegistry::label('pstaff_name'));
    }

    public function test_query_dasar_menyediakan_seluruh_alias_join_yang_dipakai_registry()
    {
        $query = CheckbookQuery::base()->getQuery();
        $tersedia = [$query->from];
        foreach ($query->joins as $join) {
            $bagian = explode(' as ', $join->table);
            $tersedia[] = end($bagian);
        }

        foreach (array_keys(ColumnRegistry::all()) as $key) {
            foreach ([ColumnRegistry::sqlExpression($key), ColumnRegistry::searchExpression($key)] as $expr) {
                preg_match_all('/\b([A-Za-z_]+)\.(?=[A-Za-z_`])/', $expr, $cocok);
                $this->assertNotEmpty($cocok[1], "Ekspresi '{$expr}' tidak menyebut alias tabel");
                foreach ($cocok[1] as $alias) {
                    $this->assertContains($alias, $tersedia, "Kolom '{$key}' memakai alias '{$alias}' yang tidak di-join");
                }
                // MySQL menolak alias atau nama kolom yang tidak ada
                CheckbookQuery::base()->selectRaw("{$expr} as nilai")->first();
            }
        }
    }

    public function test_query_dasar_menjoin_types_pada_type_id()
    {
        // types tidak dipakai registry satu pun, hanya Export. Dua baris diberi tipe
        // berbeda supaya join pada kolom yang salah tidak bisa cocok secara kebetulan
        // (semua id acuan bawaan factory bernilai 1).
        DB::table('check_books')->where('checkbook_id', $this->ids['pic_budi'])->update(['type_id' => 11]);
        DB::table('check_books')->where('checkbook_id', $this->ids['pic_lain'])->update(['type_id' => 7]);

        $tipe = CheckbookQuery::base()
            ->whereIn('check_books.checkbook_id', [$this->ids['pic_budi'], $this->ids['pic_lain']])
            ->orderBy('check_books.checkbook_id')
            ->pluck('types.type_unit')
            ->all();

        $this->assertSame(['MPOLS', 'Fiber Cleaver'], $tipe);
    }

    public function test_setiap_nama_yang_tampil_di_grid_ada_di_daftar_pilihan()
    {
        // §5.4: 510 baris memakai Received By yang sudah soft-deleted, 703 baris Sales ACC.
        // Nama yang terlihat di kolom harus bisa difilter.
        foreach (['pstaff_name' => 'offcb.staff_name', 'cbstaff_name' => 'offsales.staff_name'] as $key => $kolom) {
            $terlihat = CheckbookQuery::base()->distinct()->pluck($kolom)->filter()->all();
            $this->assertNotEmpty($terlihat);
            foreach ($terlihat as $nama) {
                $this->assertContains($nama, ColumnRegistry::choices($key), "Nama '{$nama}' tampil di grid tetapi tidak ada di daftar filter");
            }
        }
    }

    public function test_daftar_pilihan_memuat_officer_yang_sudah_soft_deleted()
    {
        $cb = CheckBook::where('checkbook_id', $this->ids['officer_terhapus'])->first();
        $officer = Officer::withTrashed()->find($cb->received_by_id);

        $this->assertTrue($officer->trashed());
        $this->assertContains($officer->staff_name, ColumnRegistry::choices('pstaff_name'));
    }

    public function test_daftar_pilihan_hanya_nilai_yang_muncul_unik_dan_terurut()
    {
        $menganggur = Officer::factory()->create(['position_id' => 1]);

        $this->assertNotContains($menganggur->staff_name, ColumnRegistry::choices('pstaff_name'));
        // hanya status id 1 yang dipakai fixture, sekalipun tabel acuan berisi sembilan
        $this->assertSame(['Wait Approval'], ColumnRegistry::choices('crstatus'));
        // baris tanpa_payment_status menghasilkan NULL dari join dan dibuang
        $this->assertSame(['Payment Completed'], ColumnRegistry::choices('payment_status'));

        DB::table('check_books')->where('checkbook_id', $this->ids['pic_budi'])->update(['repair_status_id' => 6]);
        $this->assertSame(['Repair cancel', 'Wait Approval'], ColumnRegistry::choices('crstatus'));
    }

    public function test_officer_yang_tampil_di_kolom_dengan_posisi_lain_tetap_jadi_pilihan()
    {
        // Pemisahan posisi di create() menuntun input baru. Filter harus menjangkau data
        // yang sudah ada, termasuk yang salah input, agar baris itu bisa ditemukan.
        $sales = Officer::factory()->create(['position_id' => 2]);
        $penerima = Officer::factory()->create(['position_id' => 1]);
        DB::table('check_books')->where('checkbook_id', $this->ids['pic_budi'])
            ->update(['received_by_id' => $sales->id, 'officer_id' => $penerima->id]);

        $this->assertContains($sales->staff_name, ColumnRegistry::choices('pstaff_name'));
        $this->assertContains($penerima->staff_name, ColumnRegistry::choices('cbstaff_name'));
    }

    public function test_kolom_selain_list_tidak_punya_daftar_pilihan()
    {
        $this->assertSame([], ColumnRegistry::choices('mitra'));
        $this->assertSame([], ColumnRegistry::choices('check_in_date'));
    }

    public function test_setiap_kolom_registry_bisa_difilter_lewat_query_grid()
    {
        $gagal = [];

        foreach (array_keys(ColumnRegistry::all()) as $key) {
            // berlaku untuk semua tipe dan tidak butuh nilai
            $baris = [['column' => $key, 'operator' => 'tidak kosong', 'value' => '']];
            // penjaga: baris yang dibuang sanitize() membuat query jalan tanpa menyentuh kolomnya
            $this->assertSame($baris, CheckbookFilter::sanitize($baris), "Baris filter kolom '{$key}' dibuang sanitize()");

            try {
                CheckbookQuery::filtered($baris, '')->pluck('check_books.checkbook_id');
            } catch (QueryException $e) {
                $gagal[] = "Kolom '{$key}': " . $e->getPrevious()->getMessage();
            }
        }

        $this->assertSame([], $gagal, "Kolom registry yang tidak bisa difilter:\n" . implode("\n", $gagal));
    }

    public function test_penanda_stored_as_text_sesuai_tipe_kolom_database()
    {
        // Hanya kolom number. Kolom date sengaja di luar cakupan: tanggal yang
        // disimpan sebagai teks adalah rancangannya, jadi tipe database tidak berkata apa-apa.
        $query = CheckbookQuery::base()->getQuery();
        $koneksi = $query->getConnection();
        $tabel = [$query->from => $query->from];
        foreach ($query->joins as $join) {
            $bagian = explode(' as ', $join->table);
            $tabel[end($bagian)] = $bagian[0];
        }

        $diperiksa = 0;
        $gagal = [];

        foreach (array_keys(ColumnRegistry::all()) as $key) {
            if (ColumnRegistry::type($key) !== 'number') {
                continue;
            }

            $expr = ColumnRegistry::sqlExpression($key);
            $this->assertSame(1, preg_match('/^(\w+)\.(\w+)$/', $expr, $cocok), "Ekspresi kolom '{$key}' bukan alias.kolom: {$expr}");
            [, $alias, $kolom] = $cocok;
            $this->assertArrayHasKey($alias, $tabel, "Alias '{$alias}' (kolom '{$key}') tidak ada di CheckbookQuery::base()");

            $info = $koneksi->selectOne(
                'SELECT DATA_TYPE AS tipe FROM information_schema.columns WHERE table_schema = ? AND table_name = ? AND column_name = ?',
                [$koneksi->getDatabaseName(), $tabel[$alias], $kolom]
            );
            $this->assertNotNull($info, "Kolom '{$key}': {$tabel[$alias]}.{$kolom} tidak ada di database");

            $teks = in_array($info->tipe, ['text', 'varchar', 'char', 'longtext', 'mediumtext'], true);
            $penanda = ColumnRegistry::storedAsText($key);

            if ($penanda !== $teks) {
                $gagal[] = "Kolom '{$key}': registry '" . ColumnRegistry::type($key) . "', database {$tabel[$alias]}.{$kolom} '{$info->tipe}', stored_as_text " . var_export($penanda, true);
            }

            $diperiksa++;
        }

        // penjaga: tanpa kolom number sama sekali test ini lulus kosong
        $this->assertGreaterThan(0, $diperiksa);
        $this->assertSame([], $gagal, "Penanda stored_as_text tidak sesuai database:\n" . implode("\n", $gagal));
    }

    /** Nilai `data:` pada array `col` di view, tanpa komentar Blade maupun JS. */
    private function kolomDataDariView(): array
    {
        $view = file_get_contents(resource_path('views/checkbook/index.blade.php'));
        $view = preg_replace('/\{\{--.*?--\}\}/s', '', $view);
        $view = preg_replace('#^\s*//.*$#m', '', $view);

        $this->assertSame(1, preg_match('/var col = \[(.*?)\R\s*\];/s', $view, $blok), 'Array col tidak ditemukan di view');
        preg_match_all("/\bdata:\s*'([^']+)'/", $blok[1], $cocok);
        // penjaga: hasil urai yang terpotong tidak boleh membuat test lulus kosong
        $this->assertContains('id', $cocok[1]);
        $this->assertContains('Export', $cocok[1]);

        return $cocok[1];
    }

    private function ekspresiPencarianLama(): array
    {
        return [
            'CAST(check_books.checkbook_id AS CHAR)',
            'check_books.check_in_date',
            'allproduct.MITRA',
            'allproduct.`Serial Number`',
            'offcb.staff_name',
            'ws.status',
            'check_books.battery_sn',
            'check_books.adaptors',
            'check_books.others',
            'offsales.staff_name',
            'check_books.pic_name',
            'check_books.pic_no',
            'check_books.problem_desc',
            'check_books.action_plan',
            'check_books.arccountsplicer',
            'repair_categories.category',
            'check_books.target_date_completion',
            'check_books.date_departure',
            'check_books.date_arrival',
            'check_books.proggress_remark',
            'check_books.actual_date_completion',
            'check_books.check_out_date',
            'check_books.work_order_approved_date',
            'repair_statuses.status',
            'payment_statuses.status',
            'work_order_statuses.status',
        ];
    }
}
