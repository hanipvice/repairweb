<?php

namespace Tests\Feature;

use App\Exports\CheckbookExport;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\Concerns\SeedsCheckbookFixture;
use Tests\TestCase;

/**
 * Export Check Book harus menyaring persis seperti grid.
 *
 * Trait mengisi $ids lewat setUp(); kelas ini sengaja tidak mendefinisikan setUp().
 */
class CheckbookExportFilterTest extends TestCase
{
    use RefreshDatabase;
    use SeedsCheckbookFixture;

    public function test_export_mengembalikan_himpunan_id_yang_sama_dengan_grid()
    {
        $this->ubah('pic_budi', ['check_in_date' => '03-May-2024']);
        $this->ubah('arc_9', ['pic_name' => 'Budi']);
        $tanggal = $this->baris('check_in_date', '>=', '2024-01-01');

        $kasus = [
            'filter' => [['filters' => [$tanggal]], ['pic_budi', 'tanggal_baru']],
            'atau dan dan' => [['filters' => [
                $this->baris('pic_name', '=', 'Budi'),
                $this->baris('pic_name', '=', 'Sari'),
                $tanggal,
            ]], ['pic_budi']],
            'filter dan pencarian' => [['search' => ['value' => 'Budi'], 'filters' => [$tanggal]], ['pic_budi']],
            'angka' => [['filters' => [$this->baris('arccountsplicer', '>=', '60')]], ['arc_100']],
            'nol baris' => [['filters' => [$this->baris('crstatus', '=', 'Status Yang Tidak Ada')]], []],
        ];

        foreach ($kasus as $nama => [$parameter, $labels]) {
            $harapan = $this->idsLabel($labels);
            $grid = $this->idsDariGrid($parameter);
            $export = $this->idsDariExport($parameter);
            sort($grid);
            sort($export);

            $this->assertSame($harapan, $grid, "grid: {$nama}");
            $this->assertSame($harapan, $export, "export: {$nama}");
        }
    }

    public function test_berkas_xlsx_hanya_memuat_baris_yang_lolos_filter()
    {
        $respons = $this->actingAs(User::factory()->create())
            ->get($this->urlExport(['filters' => [$this->baris('pic_name', '=', 'Budi')]]));
        $respons->assertOk();

        $sheet = IOFactory::load($respons->baseResponse->getFile()->getPathname())->getActiveSheet();

        // baris 1 judul, baris 2 kepala kolom, lalu data
        $this->assertSame('Checkbook ID', $sheet->getCell('B2')->getValue());
        $this->assertSame($this->ids['pic_budi'], (int) $sheet->getCell('B3')->getValue());
        $this->assertSame(3, $sheet->getHighestDataRow());
    }

    public function test_export_tanpa_filter_mengunduh_seluruh_baris_dengan_urutan_bawaan_grid()
    {
        // checkbook_id sengaja tidak searah dengan id, supaya terlihat kolom mana yang diurutkan
        $this->ubah('tanggal_lama', ['checkbook_id' => 5000]);
        $this->ids['tanggal_lama'] = 5000;

        $harapan = array_values($this->ids);
        rsort($harapan);

        $this->assertSame($harapan, $this->idsDariGrid([]));
        $this->assertSame($harapan, $this->idsDariExport([]));
    }

    public function test_export_mengikuti_urutan_grid()
    {
        $andi = array_values(array_diff_key($this->ids, array_flip(['pic_budi', 'pic_lain', 'pic_kosong'])));
        rsort($andi);
        $namaNaik = array_merge([$this->ids['pic_kosong']], $andi, [$this->ids['pic_budi'], $this->ids['pic_lain']]);

        $tengah = array_values(array_diff_key($this->ids, array_flip(['tanggal_lama', 'tanggal_baru', 'tanggal_kosong'])));
        rsort($tengah);
        // urutan waktu, bukan urutan huruf
        $tanggalTurun = array_merge([$this->ids['tanggal_baru']], $tengah, [$this->ids['tanggal_lama'], $this->ids['tanggal_kosong']]);

        foreach ([['pic_name', 'asc', $namaNaik], ['check_in_date', 'desc', $tanggalTurun]] as [$kolom, $arah, $harapan]) {
            $parameter = $this->urutan($kolom, $arah);

            $this->assertSame($harapan, $this->idsDariGrid($parameter), "grid: {$kolom} {$arah}");
            $this->assertSame($harapan, $this->idsDariExport($parameter), "export: {$kolom} {$arah}");
        }
    }

    public function test_parameter_urutan_yang_cacat_jatuh_ke_checkbook_id()
    {
        $naik = array_values($this->ids);
        sort($naik);

        $kasus = [
            'kunci array' => ['columns' => [['data' => ['pic_name']]], 'order' => [['column' => 0, 'dir' => 'asc']]],
            'kunci asing' => $this->urutan('check_books.pic_name) , (SELECT 1', 'asc'),
        ];

        foreach ($kasus as $nama => $parameter) {
            $this->assertSame($naik, $this->idsDariGrid($parameter), "grid: {$nama}");
            $this->assertSame($naik, $this->idsDariExport($parameter), "export: {$nama}");
        }

        $arahArray = ['columns' => [['data' => 'id']], 'order' => [['column' => 0, 'dir' => ['asc']]]];

        $this->assertSame(array_reverse($naik), $this->idsDariGrid($arahArray));
        $this->assertSame(array_reverse($naik), $this->idsDariExport($arahArray));
    }

    public function test_dua_work_order_tidak_menggandakan_baris_di_grid_maupun_export()
    {
        DB::table('work_orders')->insert([
            ['checkbook_id' => $this->ids['pic_budi']],
            ['checkbook_id' => $this->ids['pic_budi']],
        ]);
        $parameter = ['filters' => [$this->baris('pic_name', '=', 'Budi')]];

        $this->assertSame([$this->ids['pic_budi']], $this->idsDariGrid($parameter));
        $this->assertSame([$this->ids['pic_budi']], $this->idsDariExport($parameter));

        $semua = array_values($this->ids);
        rsort($semua);

        $this->assertSame($semua, $this->idsDariGrid([]));
        $this->assertSame($semua, $this->idsDariExport([]));
    }

    public function test_export_mengikuti_pencarian_global()
    {
        $this->assertSame($this->idsLabel(['pic_budi']), $this->idsDariExport(['search' => ['value' => 'budi']]));
    }

    public function test_whitelist_dan_batas_pada_jalur_get_sama_ketatnya_dengan_jalur_post()
    {
        $filters = [
            $this->baris('bukan_kolom', '=', 'x'),
            ['column' => ['pic_name'], 'operator' => '=', 'value' => 'Sari'],
            $this->baris('crstatus', 'contain', 'tidak ada'),
        ];
        // tiga baris cacat di atas ikut dihitung: baris ke-20 berlaku, ke-21 dibuang
        $filters = array_merge($filters, array_fill(0, 16, $this->baris('pic_name', '<>', 'Tidak Ada')));
        $filters[] = $this->baris('pic_name', '<>', 'Sari');
        $filters[] = $this->baris('pic_name', '<>', 'Budi');

        $harapan = $this->idsLabel(array_diff(array_keys($this->ids), ['pic_lain', 'pic_kosong']));
        $hasil = $this->idsDariExport(['filters' => $filters, 'search' => ['value' => ['Budi']]]);
        sort($hasil);

        $this->assertSame($harapan, $hasil);
    }

    public function test_kolom_export_tidak_berubah()
    {
        $data = $this->dataExport(['filters' => [$this->baris('pic_name', '=', 'Budi')]]);

        $this->assertCount(1, $data);
        $this->assertSame([
            'id', 'check_in_date', 'pstaff_name', 'allproduct_id', 'MITRA', 'type_unit', 'MERK', 'NAMA ITEM',
            'Serial Number', 'Warranty Date', 'battery_sn', 'adaptors', 'others', 'cbstaff_name', 'pic_name',
            'pic_no', 'problem_desc', 'action_plan', 'arccountsplicer', 'category', 'target_date_completion',
            'date_departure', 'date_arrival', 'proggress_remark', 'actual_date_completion', 'check_out_date',
            'work_order_approved_date', 'idstatusr', 'crstatus', 'backcolor', 'color', 'payment_status',
            'idstatus', 'wstatus', 'idstatusws', 'wsstatus',
        ], array_keys($data->first()->getAttributes()));
    }

    public function test_viewer_tetap_bisa_export_dengan_nama_berkas_yang_sama()
    {
        $ids = $this->idsDariExport(
            ['filters' => [$this->baris('pic_name', '=', 'Budi')]],
            User::factory()->create(['role' => 'viewer'])
        );

        $this->assertSame($this->idsLabel(['pic_budi']), $ids);
    }

    /** @return array parameter urutan berbentuk seperti kiriman DataTables */
    private function urutan(string $kolom, string $arah): array
    {
        return ['columns' => [['data' => $kolom]], 'order' => [['column' => 0, 'dir' => $arah]]];
    }

    private function urlExport(array $parameter): string
    {
        return route('checkbook.export') . ($parameter === [] ? '' : '?' . http_build_query($parameter));
    }

    /** Lewat route asli; Excel::fake() menangkap objek export dan memeriksa nama berkasnya. */
    private function dataExport(array $parameter, User $user = null)
    {
        Excel::fake();

        $this->actingAs($user ?? User::factory()->create())
            ->get($this->urlExport($parameter))
            ->assertOk();

        $data = null;
        Excel::assertDownloaded('Checkbook.xlsx', function (CheckbookExport $export) use (&$data) {
            $data = $export->view()->getData()['data'];

            return true;
        });

        return $data;
    }

    private function idsDariExport(array $parameter, User $user = null): array
    {
        return $this->dataExport($parameter, $user)->pluck('id')->map(function ($id) {
            return (int) $id;
        })->all();
    }

    private function idsDariGrid(array $parameter): array
    {
        $respons = $this->actingAs(User::factory()->create())
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->postJson(route('checkbooklist'), $parameter + ['length' => 100]);

        $respons->assertOk();

        return array_column($respons->json('aaData'), 'id');
    }

    /** @return array checkbook_id milik label, urut naik */
    private function idsLabel(array $labels): array
    {
        $ids = array_values(array_intersect_key($this->ids, array_flip($labels)));
        sort($ids);

        return $ids;
    }

    private function baris(string $column, string $operator, string $value): array
    {
        return ['column' => $column, 'operator' => $operator, 'value' => $value];
    }

    private function ubah(string $label, array $nilai): void
    {
        DB::table('check_books')->where('checkbook_id', $this->ids[$label])->update($nilai);
    }
}
