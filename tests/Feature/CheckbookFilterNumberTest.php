<?php

namespace Tests\Feature;

use App\Support\Checkbook\CheckbookFilter;
use App\Support\Checkbook\CheckbookQuery;
use App\Support\Checkbook\ColumnRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\SeedsCheckbookFixture;
use Tests\TestCase;

/**
 * Trait mengisi $ids lewat setUp(); kelas ini sengaja tidak mendefinisikan setUp().
 * Baris di luar arc_9, arc_100, dan arc_bukan_angka berisi '50'.
 */
class CheckbookFilterNumberTest extends TestCase
{
    use RefreshDatabase;
    use SeedsCheckbookFixture;

    public function test_lebih_besar_sama_dengan_memakai_nilai_bukan_urutan_huruf()
    {
        // '9' > '100' secara huruf; tanpa CAST, arc_9 dan semua baris '50' ikut lolos
        $hasil = $this->jalankanFilter([$this->baris('>=', '100')]);

        $this->assertContains($this->ids['arc_100'], $hasil);
        $this->assertNotContains($this->ids['arc_9'], $hasil);
        $this->assertHasil(['arc_100'], [$this->baris('>=', '100')]);
    }

    public function test_lebih_kecil_sama_dengan_memakai_nilai()
    {
        // tanpa REGEXP, 'n/a' menjadi 0 dan ikut lolos
        $this->assertHasil(['arc_9'], [$this->baris('<=', '9')]);
    }

    public function test_sama_dengan_membandingkan_angka_bukan_teks()
    {
        $this->assertHasil(['arc_100'], [$this->baris('=', '100.00')]);
    }

    public function test_nilai_bukan_angka_tidak_lolos_perbandingan()
    {
        $this->ubah('tanggal_lama', null);
        $this->ubah('tanggal_baru', '');
        $this->ubah('tanggal_kosong', '12abc');
        // '.' tanpa kurung siku di literal SQL berarti karakter apa pun
        $this->ubah('pic_budi', '1a5');
        $this->ubah('pic_lain', '1-5');

        $bukanAngka = ['tanggal_lama', 'tanggal_baru', 'tanggal_kosong', 'pic_budi', 'pic_lain', 'arc_bukan_angka'];
        $angka = $this->semuaKecuali($bukanAngka);

        $this->assertHasil($angka, [$this->baris('<=', '1000')]);
        $this->assertHasil($angka, [$this->baris('>=', '0')]);
        $this->assertHasil(array_values(array_diff($angka, ['arc_9'])), [$this->baris('<>', '9')]);
        $this->assertHasil(['arc_9'], [$this->baris('=', '9')]);
        // CAST('n/a') = 0 tidak boleh cocok dengan nol
        $this->ubah('arc_9', '0');
        $this->assertHasil(['arc_9'], [$this->baris('=', '0')]);
    }

    public function test_nilai_desimal_ikut_dibandingkan()
    {
        $this->ubah('arc_9', '9.5');

        $this->assertHasil(['arc_9'], [$this->baris('<=', '9.5')]);
        $this->assertHasil(['arc_9'], [$this->baris('=', '9.5')]);
    }

    public function test_nilai_negatif_tidak_ikut_filter_angka()
    {
        // characterization: '-5' tidak lolos REGEXP, jadi diperlakukan seperti bukan angka
        $this->ubah('pic_budi', '-5');

        $this->assertHasil(['arc_9'], [$this->baris('<=', '9')]);
        $this->assertHasil([], [$this->baris('=', '-5')]);
        $this->assertHasil($this->semuaKecuali(['pic_budi', 'arc_bukan_angka']), [$this->baris('>=', '-10')]);
        $this->assertContains($this->ids['pic_budi'], $this->jalankanFilter([$this->baris('tidak kosong', '')]));
    }

    public function test_nilai_bukan_angka_terhitung_tidak_kosong()
    {
        $this->ubah('pic_budi', null);
        $this->ubah('pic_lain', '');
        $this->ubah('pic_kosong', '   ');

        $belumDiisi = ['pic_budi', 'pic_lain', 'pic_kosong'];

        $this->assertHasil($this->semuaKecuali($belumDiisi), [$this->baris('tidak kosong', '')]);
        $this->assertHasil($belumDiisi, [$this->baris('kosong', '')]);
    }

    public function test_cbid_dibandingkan_langsung_tanpa_cast()
    {
        $filter = [['column' => 'id', 'operator' => '>=', 'value' => (string) $this->ids['officer_terhapus']]];

        $this->assertHasil(['officer_terhapus', 'mitra_persen'], $filter);
        $this->assertHasil(['arc_9'], [['column' => 'id', 'operator' => '=', 'value' => (string) $this->ids['arc_9']]]);
        $this->assertHasil(
            $this->semuaKecuali(['arc_9']),
            [['column' => 'id', 'operator' => '<>', 'value' => (string) $this->ids['arc_9']]]
        );
        $this->assertHasil([], [['column' => 'id', 'operator' => 'kosong', 'value' => '']]);
        $this->assertHasil(array_keys($this->ids), [['column' => 'id', 'operator' => 'tidak kosong', 'value' => '']]);

        $query = CheckbookQuery::base();
        CheckbookFilter::apply($query, $filter);

        $this->assertStringContainsString('(check_books.checkbook_id >= ?)', $query->toSql());
        $this->assertStringNotContainsString('REGEXP', $query->toSql());
        $this->assertStringNotContainsString('CAST', $query->toSql());
    }

    public function test_kolom_angka_integer_tidak_memakai_regexp_maupun_cast()
    {
        foreach ($this->kolomAngka(false) as $column) {
            foreach (ColumnRegistry::operators($column) as $operator) {
                $sql = $this->sqlFilter($column, $operator);

                $this->assertStringContainsString(ColumnRegistry::sqlExpression($column), $sql);
                $this->assertStringNotContainsString('REGEXP', $sql, "{$column} {$operator}");
                $this->assertStringNotContainsString('CAST', $sql, "{$column} {$operator}");
                $this->assertStringNotContainsString('TRIM', $sql, "{$column} {$operator}");
            }
        }
    }

    public function test_kolom_angka_tersimpan_teks_memakai_regexp_dan_cast()
    {
        foreach ($this->kolomAngka(true) as $column) {
            foreach (['=', '<=', '>=', '<>'] as $operator) {
                $sql = $this->sqlFilter($column, $operator);

                $this->assertStringContainsString(ColumnRegistry::sqlExpression($column) . ' REGEXP', $sql, "{$column} {$operator}");
                $this->assertStringContainsString('CAST(' . ColumnRegistry::sqlExpression($column), $sql, "{$column} {$operator}");
            }
        }
    }

    public function test_sanitize_membuang_nilai_bukan_angka()
    {
        $sah = [
            $this->baris('>=', '100'),
            $this->baris('=', '9.5'),
            $this->baris('kosong', ''),
            $this->baris('tidak kosong', ''),
        ];

        $this->assertSame($sah, CheckbookFilter::sanitize(array_merge($sah, [
            $this->baris('>=', 'seratus'),
            $this->baris('=', '12abc'),
            ['column' => 'id', 'operator' => '=', 'value' => '1001x'],
        ])));
    }

    /** @return array kunci kolom angka menurut registry; tidak boleh kosong agar test tidak lulus hampa */
    private function kolomAngka(bool $tersimpanTeks): array
    {
        $kolom = array_filter(array_keys(ColumnRegistry::all()), function ($column) use ($tersimpanTeks) {
            return ColumnRegistry::type($column) === 'number'
                && ColumnRegistry::storedAsText($column) === $tersimpanTeks;
        });

        $this->assertNotEmpty($kolom);

        return $kolom;
    }

    private function sqlFilter(string $column, string $operator): string
    {
        $query = CheckbookQuery::base();
        CheckbookFilter::apply($query, [['column' => $column, 'operator' => $operator, 'value' => '1']]);

        return $query->toSql();
    }

    private function baris(string $operator, string $value): array
    {
        return ['column' => 'arccountsplicer', 'operator' => $operator, 'value' => $value];
    }

    private function ubah(string $label, ?string $nilai): void
    {
        DB::table('check_books')->where('checkbook_id', $this->ids[$label])->update(['arccountsplicer' => $nilai]);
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
