<?php

namespace Tests\Feature;

use App\Support\Checkbook\CheckbookFilter;
use App\Support\Checkbook\CheckbookQuery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\SeedsCheckbookFixture;
use Tests\TestCase;

/** Trait mengisi $ids lewat setUp(); kelas ini sengaja tidak mendefinisikan setUp(). */
class CheckbookFilterTextTest extends TestCase
{
    use RefreshDatabase;
    use SeedsCheckbookFixture;

    public function test_contain_mencocokkan_sebagian_nilai()
    {
        $this->assertHasil(['pic_budi'], [$this->baris('pic_name', 'contain', 'UD')]);
    }

    public function test_sama_dengan_mencocokkan_tepat()
    {
        $this->assertHasil(['pic_budi'], [$this->baris('pic_name', '=', 'budi')]);
        $this->assertHasil([], [$this->baris('pic_name', '=', 'Bud')]);
    }

    public function test_tidak_sama_dengan_tidak_meloloskan_baris_yang_kolomnya_kosong()
    {
        // §7.4: 1.690 baris pic_name kosong tidak boleh ikut
        $this->ubah('arc_9', ['pic_name' => null]);
        $this->ubah('arc_100', ['pic_name' => '   ']);

        $hasil = $this->jalankanFilter([$this->baris('pic_name', '<>', 'Budi')]);

        $this->assertNotContains($this->ids['pic_kosong'], $hasil);
        $this->assertNotContains($this->ids['arc_9'], $hasil);
        $this->assertNotContains($this->ids['arc_100'], $hasil);
        $this->assertContains($this->ids['pic_lain'], $hasil);
        $this->assertNotContains($this->ids['pic_budi'], $hasil);
    }

    public function test_kosong_meloloskan_tepat_baris_yang_belum_diisi()
    {
        $this->ubah('arc_9', ['pic_name' => null]);
        $this->ubah('arc_100', ['pic_name' => '   ']);

        $this->assertHasil(['pic_kosong', 'arc_9', 'arc_100'], [$this->baris('pic_name', 'kosong', '')]);
    }

    public function test_tidak_kosong_adalah_pelengkap_dari_kosong()
    {
        $this->ubah('arc_9', ['pic_name' => null]);
        $this->ubah('arc_100', ['pic_name' => '   ']);

        $belumDiisi = ['pic_kosong', 'arc_9', 'arc_100'];

        $this->assertHasil(
            array_values(array_diff(array_keys($this->ids), $belumDiisi)),
            [$this->baris('pic_name', 'tidak kosong', '')]
        );
    }

    public function test_list_kosong_mencakup_baris_tanpa_payment_status()
    {
        // payment_status_id = 0 menghasilkan NULL dari leftJoin
        $this->assertHasil(['tanpa_payment_status'], [$this->baris('payment_status', 'kosong', '')]);
    }

    public function test_list_tidak_sama_dengan_tidak_meloloskan_baris_tanpa_nilai()
    {
        $this->ubah('pic_budi', ['payment_status_id' => 2]);

        $hasil = $this->jalankanFilter([$this->baris('payment_status', '<>', 'Wait Payment')]);

        $this->assertNotContains($this->ids['tanpa_payment_status'], $hasil);
        $this->assertNotContains($this->ids['pic_budi'], $hasil);
        $this->assertContains($this->ids['pic_lain'], $hasil);
    }

    public function test_contain_memperlakukan_persen_sebagai_karakter_biasa()
    {
        // Review Focus #1 — '%' adalah wildcard LIKE. Fixture pic_lain bermitra
        // 'Paket 500 Nusantara', yang ikut lolos bila '%' tidak di-escape.
        $this->assertHasil(['mitra_persen'], [$this->baris('mitra', 'contain', '50%')]);
    }

    public function test_contain_memperlakukan_garis_bawah_sebagai_karakter_biasa()
    {
        $this->ubah('pic_budi', ['others' => 'kode_A']);
        $this->ubah('pic_lain', ['others' => 'kodeXA']);

        $this->assertHasil(['pic_budi'], [$this->baris('others', 'contain', 'e_A')]);
    }

    public function test_contain_memperlakukan_garis_miring_terbalik_sebagai_karakter_biasa()
    {
        // karakter escape LIKE di sini '|', jadi '\' hanyalah karakter biasa
        $this->ubah('pic_budi', ['others' => 'dok\\arsip']);
        $this->ubah('pic_lain', ['others' => 'dokarsip']);

        $this->assertHasil(['pic_budi'], [$this->baris('others', 'contain', 'k\\a')]);
    }

    public function test_contain_memperlakukan_karakter_escape_sebagai_karakter_biasa()
    {
        // tanpa escape, '|b' terbaca sebagai 'b' harfiah sehingga 'ab' yang lolos
        $this->ubah('pic_budi', ['others' => 'a|b']);
        $this->ubah('pic_lain', ['others' => 'ab']);

        $this->assertHasil(['pic_budi'], [$this->baris('others', 'contain', 'a|b')]);
    }

    public function test_kelompok_atau_digabung_dan_dengan_operator_lain_pada_kolom_yang_sama()
    {
        $this->assertHasil(['pic_budi'], [
            $this->baris('pic_name', '=', 'Budi'),
            $this->baris('pic_name', '=', 'Sari'),
            $this->baris('pic_name', '<>', 'Sari'),
        ]);
    }

    public function test_tanpa_filter_query_tidak_berubah()
    {
        $query = CheckbookQuery::base();
        $sebelum = $query->toSql();

        CheckbookFilter::apply($query, []);

        $this->assertSame($sebelum, $query->toSql());
        $this->assertSame([], $query->getBindings());
        $this->assertHasil(array_keys($this->ids), []);
    }

    public function test_sama_dengan_pada_kolom_yang_sama_digabung_atau()
    {
        $this->ubah('pic_budi', ['payment_status_id' => 2]);
        $this->ubah('pic_lain', ['payment_status_id' => 3]);

        $this->assertHasil(['pic_budi', 'pic_lain'], [
            $this->baris('payment_status', '=', 'Wait Payment'),
            $this->baris('payment_status', '=', 'Free of Charge'),
        ]);
    }

    public function test_contain_pada_kolom_yang_sama_digabung_atau()
    {
        $this->assertHasil(['pic_budi', 'pic_lain'], [
            $this->baris('pic_name', 'contain', 'bud'),
            $this->baris('pic_name', 'contain', 'sar'),
        ]);
    }

    public function test_kelompok_atau_tetap_terkurung_terhadap_kolom_lain()
    {
        // tanpa tanda kurung, AND mengikat lebih kuat daripada OR dan salah satu
        // nama lolos tanpa memenuhi syarat mitra; kedua urutan diperiksa
        $this->assertHasil(['pic_budi'], [
            $this->baris('mitra', 'contain', 'umum'),
            $this->baris('pic_name', '=', 'Budi'),
            $this->baris('pic_name', '=', 'Sari'),
        ]);
        $this->assertHasil(['pic_lain'], [
            $this->baris('pic_name', '=', 'Budi'),
            $this->baris('pic_name', '=', 'Sari'),
            $this->baris('mitra', 'contain', 'paket'),
        ]);
    }

    public function test_tidak_sama_dengan_pada_kolom_yang_sama_digabung_dan()
    {
        $hasil = $this->jalankanFilter([
            $this->baris('pic_name', '<>', 'Budi'),
            $this->baris('pic_name', '<>', 'Sari'),
        ]);

        $this->assertNotContains($this->ids['pic_budi'], $hasil);
        $this->assertNotContains($this->ids['pic_lain'], $hasil);
        $this->assertContains($this->ids['arc_9'], $hasil);
    }

    public function test_kosong_tetap_terkurung_terhadap_kolom_lain()
    {
        // 'kosong' sendiri berisi OR; tidak boleh bocor ke syarat kolom lain
        $this->assertHasil([], [
            $this->baris('mitra', 'contain', 'paket'),
            $this->baris('pic_name', 'kosong', ''),
        ]);
    }

    public function test_sanitize_membuang_baris_cacat()
    {
        $this->assertSame([], CheckbookFilter::sanitize(null));
        $this->assertSame([], CheckbookFilter::sanitize('mitra'));
        $this->assertSame([], CheckbookFilter::sanitize([
            'bukan array',
            ['operator' => '=', 'value' => 'a'],
            ['column' => 'mitra', 'value' => 'a'],
            ['column' => ['mitra'], 'operator' => '=', 'value' => 'a'],
            ['column' => 'mitra', 'operator' => ['='], 'value' => 'a'],
            ['column' => 'mitra', 'operator' => '=', 'value' => ['a']],
            ['column' => 'mitra', 'operator' => '>=', 'value' => 'a'],
            ['column' => 'payment_status', 'operator' => 'contain', 'value' => 'a'],
            ['column' => 'mitra', 'operator' => 'contain', 'value' => ''],
            ['column' => 'payment_status', 'operator' => '=', 'value' => null],
        ]));
    }

    public function test_sanitize_mempertahankan_baris_sah()
    {
        // ConvertEmptyStringsToNull mengubah value '' dari browser menjadi null
        $this->assertSame([
            $this->baris('pic_name', 'kosong', ''),
            $this->baris('payment_status', 'tidak kosong', ''),
            $this->baris('mitra', 'contain', '0'),
        ], CheckbookFilter::sanitize([
            3 => ['column' => 'pic_name', 'operator' => 'kosong', 'value' => null],
            5 => ['column' => 'payment_status', 'operator' => 'tidak kosong'],
            9 => ['column' => 'mitra', 'operator' => 'contain', 'value' => 0, 'lain' => 'x'],
        ]));
    }

    public function test_sama_dengan_mengabaikan_pemisah_baris_di_ujung_nilai_tersimpan()
    {
        // 4.494 dari 8.064 baris allproduct.MITRA berakhir CR dari impor CSV;
        // CR bukan spasi padding, jadi '=' meleset walau nilainya terlihat sama
        $this->ubahMitra('pic_budi', "PT. Contoh Jaya\r");

        $this->assertHasil(['pic_budi'], [$this->baris('mitra', '=', 'PT. Contoh Jaya')]);
    }

    public function test_tidak_sama_dengan_membuang_baris_yang_hanya_beda_spasi_di_ujung()
    {
        // gejala kedua dari sebab yang sama: barisnya justru ikut lolos
        $this->ubahMitra('pic_budi', "PT. Contoh Jaya \r");

        $hasil = $this->jalankanFilter([$this->baris('mitra', '<>', 'PT. Contoh Jaya')]);

        $this->assertNotContains($this->ids['pic_budi'], $hasil);
        $this->assertContains($this->ids['pic_lain'], $hasil);
    }

    public function test_sama_dengan_mengabaikan_spasi_di_ujung_nilai_yang_diketik()
    {
        $this->ubahMitra('pic_budi', 'PT. Contoh Jaya');

        $this->assertHasil(['pic_budi'], [$this->baris('mitra', '=', '  PT. Contoh Jaya  ')]);
    }

    public function test_kosong_mencakup_nilai_yang_hanya_berisi_pemisah_baris()
    {
        $this->ubah('arc_9', ['pic_name' => "\r\n"]);
        $this->ubah('arc_100', ['pic_name' => " \t "]);

        $hasil = $this->jalankanFilter([$this->baris('pic_name', 'kosong', '')]);

        $this->assertContains($this->ids['arc_9'], $hasil);
        $this->assertContains($this->ids['arc_100'], $hasil);
        $this->assertNotContains($this->ids['pic_budi'], $hasil);
    }

    private function ubahMitra(string $label, string $nilai): void
    {
        $allproductId = DB::table('check_books')
            ->where('checkbook_id', $this->ids[$label])
            ->value('allproduct_id');

        DB::table('allproduct')->where('id', $allproductId)->update(['MITRA' => $nilai]);
    }

    private function baris(string $column, string $operator, string $value): array
    {
        return ['column' => $column, 'operator' => $operator, 'value' => $value];
    }

    private function ubah(string $label, array $nilai): void
    {
        DB::table('check_books')->where('checkbook_id', $this->ids[$label])->update($nilai);
    }

    private function assertHasil(array $labels, array $filters): void
    {
        $harapan = array_map(function ($label) {
            return $this->ids[$label];
        }, $labels);

        $this->assertEqualsCanonicalizing($harapan, $this->jalankanFilter($filters));
    }
}
