<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCheckbookFixture;
use Tests\TestCase;

/**
 * Aturan §7.1. Trait mengisi $ids lewat setUp(); kelas ini sengaja tidak
 * mendefinisikan setUp().
 */
class CheckbookFilterCombiningTest extends TestCase
{
    use RefreshDatabase;
    use SeedsCheckbookFixture;

    public function test_dua_kondisi_sama_dengan_pada_kolom_yang_sama_digabung_or()
    {
        $this->assertHasil(['arc_9', 'arc_100'], [
            $this->baris('arccountsplicer', '=', '9'),
            $this->baris('arccountsplicer', '=', '100'),
        ]);
    }

    public function test_dua_kondisi_rentang_pada_kolom_yang_sama_digabung_and()
    {
        // OR akan meloloskan semua baris angka
        $this->assertHasil(['arc_9'], [
            $this->baris('arccountsplicer', '>=', '5'),
            $this->baris('arccountsplicer', '<=', '10'),
        ]);
    }

    public function test_kolom_yang_berbeda_selalu_digabung_and()
    {
        $this->assertHasil(['pic_lain'], [
            $this->baris('arccountsplicer', '=', '50'),
            $this->baris('pic_name', '=', 'Sari'),
        ]);
        // kelompok OR di satu kolom tetap terkurung terhadap kolom lain
        $this->assertHasil(['arc_100'], [
            $this->baris('arccountsplicer', '=', '9'),
            $this->baris('arccountsplicer', '=', '100'),
            $this->baris('id', '=', (string) $this->ids['arc_100']),
        ]);
    }

    public function test_dua_kondisi_tidak_sama_dengan_pada_kolom_yang_sama_digabung_and()
    {
        // §7.1: OR akan selalu benar dan membuat filternya tak berguna
        $hasil = $this->jalankanFilter([
            $this->baris('pic_name', '<>', 'Budi'),
            $this->baris('pic_name', '<>', 'Sari'),
        ]);

        $this->assertNotContains($this->ids['pic_budi'], $hasil);
        $this->assertNotContains($this->ids['pic_lain'], $hasil);
        $this->assertContains($this->ids['arc_9'], $hasil);
    }

    public function test_kosong_dan_tidak_kosong_pada_kolom_yang_sama_digabung_and()
    {
        $kosong = $this->baris('pic_name', 'kosong', '');
        $terisi = $this->baris('pic_name', 'tidak kosong', '');

        $this->assertHasil(['pic_kosong'], [$kosong]);
        $this->assertContains($this->ids['pic_budi'], $this->jalankanFilter([$terisi]));
        // saling meniadakan; bila digabung OR, seluruh tabel tampil
        $this->assertHasil([], [$kosong, $terisi]);
    }

    public function test_campuran_or_dan_and_pada_satu_kolom_digabung_and()
    {
        // (= 9 OR = 100) AND >= 50
        $this->assertHasil(['arc_100'], [
            $this->baris('arccountsplicer', '=', '9'),
            $this->baris('arccountsplicer', '>=', '50'),
            $this->baris('arccountsplicer', '=', '100'),
        ]);
    }

    public function test_filter_duplikat_identik_tidak_mengubah_hasil()
    {
        foreach ([['=', '9', 'arc_9'], ['>=', '100', 'arc_100']] as [$operator, $nilai, $label]) {
            $filter = $this->baris('arccountsplicer', $operator, $nilai);

            $this->assertHasil([$label], [$filter]);
            $this->assertHasil([$label], [$filter, $filter]);
        }
    }

    private function baris(string $column, string $operator, string $value): array
    {
        return ['column' => $column, 'operator' => $operator, 'value' => $value];
    }

    private function assertHasil(array $labels, array $filters): void
    {
        $harapan = array_map(function ($label) {
            return $this->ids[$label];
        }, $labels);

        $this->assertEqualsCanonicalizing($harapan, $this->jalankanFilter($filters));
    }
}
