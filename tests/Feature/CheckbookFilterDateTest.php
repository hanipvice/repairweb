<?php

namespace Tests\Feature;

use App\Support\Checkbook\CheckbookFilter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\SeedsCheckbookFixture;
use Tests\TestCase;

/** Trait mengisi $ids lewat setUp(); kelas ini sengaja tidak mendefinisikan setUp(). */
class CheckbookFilterDateTest extends TestCase
{
    use RefreshDatabase;
    use SeedsCheckbookFixture;

    public function test_lebih_besar_sama_dengan_memakai_urutan_waktu_bukan_urutan_huruf()
    {
        // '02-Apr-2024' < '28-Oct-2020' secara huruf, tetapi lebih baru secara waktu
        $hasil = $this->jalankanFilter([$this->baris('>=', '2024-01-01')]);

        $this->assertContains($this->ids['tanggal_baru'], $hasil);
        $this->assertNotContains($this->ids['tanggal_lama'], $hasil);
    }

    public function test_lebih_kecil_sama_dengan_memakai_urutan_waktu()
    {
        $this->assertHasil(['tanggal_lama'], [$this->baris('<=', '2021-01-01')]);
    }

    public function test_batas_perbandingan_ikut_disertakan()
    {
        $this->assertHasil(['tanggal_baru'], [$this->baris('>=', '2024-04-02')]);
        $this->assertHasil(['tanggal_lama'], [$this->baris('<=', '2020-10-28')]);
    }

    public function test_sama_dengan_mencocokkan_satu_hari()
    {
        $this->assertHasil(['tanggal_lama'], [$this->baris('=', '2020-10-28')]);
    }

    public function test_dua_sama_dengan_pada_kolom_yang_sama_digabung_or()
    {
        $this->assertHasil(['tanggal_lama', 'tanggal_baru'], [
            $this->baris('=', '2020-10-28'),
            $this->baris('=', '2024-04-02'),
        ]);
    }

    public function test_rentang_pada_kolom_yang_sama_digabung_and()
    {
        // §7.1: >= dan <= pada satu kolom membentuk rentang, bukan OR
        $hasil = $this->jalankanFilter([
            $this->baris('>=', '2020-01-01'),
            $this->baris('<=', '2020-12-31'),
        ]);

        $this->assertContains($this->ids['tanggal_lama'], $hasil);
        $this->assertNotContains($this->ids['tanggal_baru'], $hasil);
    }

    public function test_tanggal_tersimpan_berformat_iso_ikut_terbaca()
    {
        $this->ubah('arc_9', '2021-03-05');

        $this->assertHasil(['arc_9'], [$this->baris('=', '2021-03-05')]);
    }

    public function test_tanggal_kosong_tidak_lolos_perbandingan_apa_pun()
    {
        $this->siapkanTakTerbaca();

        $takBertanggal = ['tanggal_kosong', 'arc_9', 'arc_100', 'arc_bukan_angka'];

        // operator => [nilai, baris bertanggal yang wajib lolos]; tanpa yang kedua,
        // query yang tidak mengembalikan apa pun akan lulus
        $kasus = [
            '=' => ['2020-10-28', 'tanggal_lama'],
            '<=' => ['2024-12-31', 'tanggal_baru'],
            '>=' => ['2020-01-01', 'tanggal_lama'],
            '<>' => ['2020-10-28', 'tanggal_baru'],
        ];

        foreach ($kasus as $operator => [$nilai, $wajibLolos]) {
            $hasil = $this->jalankanFilter([$this->baris($operator, $nilai)]);

            $this->assertContains($this->ids[$wajibLolos], $hasil, "{$wajibLolos} tersaring '{$operator}'");

            foreach ($takBertanggal as $label) {
                $this->assertNotContains($this->ids[$label], $hasil, "{$label} lolos '{$operator}'");
            }
        }
    }

    public function test_tidak_sama_dengan_meloloskan_tanggal_terisi_selain_nilai_itu()
    {
        $this->siapkanTakTerbaca();

        $this->assertHasil(
            $this->semuaKecuali(['tanggal_lama', 'tanggal_kosong', 'arc_9', 'arc_100', 'arc_bukan_angka']),
            [$this->baris('<>', '2020-10-28')]
        );
    }

    public function test_kosong_menangkap_tanggal_kosong_dan_tak_terbaca()
    {
        $this->siapkanTakTerbaca();

        $this->assertHasil(
            ['tanggal_kosong', 'arc_9', 'arc_100', 'arc_bukan_angka'],
            [$this->baris('kosong', '')]
        );
    }

    public function test_tidak_kosong_adalah_pelengkap_dari_kosong()
    {
        $this->siapkanTakTerbaca();

        $this->assertHasil(
            $this->semuaKecuali(['tanggal_kosong', 'arc_9', 'arc_100', 'arc_bukan_angka']),
            [$this->baris('tidak kosong', '')]
        );
    }

    public function test_nilai_yang_bukan_format_iso_diabaikan()
    {
        // '31-Des-2024' bukan YYYY-MM-DD: baris filter dibuang, hasil tidak tersaring.
        // jalankanFilter() memanggil apply() saja, jadi sanitize() dipanggil di sini.
        $hasil = $this->jalankanFilter(CheckbookFilter::sanitize([$this->baris('>=', '31-Des-2024')]));

        $this->assertContains($this->ids['tanggal_lama'], $hasil);
        $this->assertCount(count($this->ids), $hasil);
    }

    public function test_sanitize_hanya_mempertahankan_tanggal_berformat_iso()
    {
        $sah = [
            $this->baris('>=', '2024-01-01'),
            $this->baris('kosong', ''),
            $this->baris('tidak kosong', ''),
        ];

        $this->assertSame($sah, CheckbookFilter::sanitize(array_merge($sah, [
            $this->baris('=', '31-Des-2024'),
            $this->baris('<=', '2024-1-1'),
            $this->baris('<>', '2024-01-01 10:00'),
            $this->baris('>=', "2024-01-01\n"),
            $this->baris('=', 'x2024-01-01'),
        ])));
    }

    public function test_tanggal_kosong_tetap_tersingkir_tanpa_strict_mode()
    {
        // tanpa NO_ZERO_DATE, STR_TO_DATE('') menghasilkan '0000-00-00', bukan NULL
        $this->ubah('arc_9', '   ');
        $semula = DB::selectOne('SELECT @@SESSION.sql_mode AS mode')->mode;
        DB::statement("SET SESSION sql_mode = ''");

        try {
            $this->assertHasil(
                $this->semuaKecuali(['tanggal_kosong', 'arc_9']),
                [$this->baris('<=', '9999-12-31')]
            );
            $this->assertHasil(['tanggal_kosong', 'arc_9'], [$this->baris('kosong', '')]);
        } finally {
            DB::statement('SET SESSION sql_mode = ?', [$semula]);
        }
    }

    public function test_nilai_tanggal_mustahil_dibandingkan_menurut_urutan_tahun_bulan_hari()
    {
        // characterization test: nilai seperti '2024-02-31' sengaja tidak ditolak. Polanya
        // hanya memeriksa bentuk; MySQL memperlakukannya sebagai batas menurut urutan
        // tahun-bulan-hari. Membuangnya di sanitize() lebih buruk: syaratnya hilang diam-diam
        // dan seluruh tabel ikut tampil. Bila test ini gagal, semantik perbandingan sudah
        // berubah, jadi perbarui atau hapus test ini, jangan "memperbaiki" kodenya.
        $this->ubah('arc_9', '29-Feb-2024');
        $this->ubah('arc_100', '01-Mar-2024');

        $filter = CheckbookFilter::sanitize([$this->baris('=', '2024-02-31')]);

        $this->assertSame([$this->baris('=', '2024-02-31')], $filter);
        $this->assertHasil([], $filter);

        // batasnya tepat di antara 29 Februari (arc_9) dan 1 Maret (arc_100)
        $sampai = $this->jalankanFilter([$this->baris('<=', '2024-02-31')]);
        $this->assertContains($this->ids['arc_9'], $sampai);
        $this->assertNotContains($this->ids['arc_100'], $sampai);
        $this->assertHasil(
            $this->semuaKecuali(['tanggal_kosong', 'tanggal_baru', 'arc_100']),
            [$this->baris('<=', '2024-02-31')]
        );
        $this->assertHasil(['arc_100', 'tanggal_baru'], [$this->baris('>=', '2024-02-31')]);
        $this->assertHasil($this->semuaKecuali(['tanggal_kosong']), [$this->baris('<>', '2024-02-31')]);

        // bulan 13 jatuh setelah seluruh tahun itu
        $this->assertHasil($this->semuaKecuali(['tanggal_kosong']), [$this->baris('<=', '2024-13-01')]);
        $this->assertHasil([], [$this->baris('>=', '2024-13-01')]);
    }

    private function baris(string $operator, string $value): array
    {
        return ['column' => 'check_in_date', 'operator' => $operator, 'value' => $value];
    }

    private function siapkanTakTerbaca(): void
    {
        $this->ubah('arc_9', null);
        $this->ubah('arc_100', '   ');
        $this->ubah('arc_bukan_angka', 'belum ada');
    }

    private function ubah(string $label, ?string $tanggal): void
    {
        DB::table('check_books')->where('checkbook_id', $this->ids[$label])->update(['check_in_date' => $tanggal]);
    }

    private function semuaKecuali(array $labels): array
    {
        return array_values(array_diff(array_keys($this->ids), $labels));
    }

    private function assertHasil(array $labels, array $filters): void
    {
        $harapan = array_map(function ($label) {
            return $this->ids[$label];
        }, $labels);

        $this->assertEqualsCanonicalizing($harapan, $this->jalankanFilter($filters));
    }
}
