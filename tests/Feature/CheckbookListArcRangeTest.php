<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\SeedsCheckbookFixture;
use Tests\TestCase;

/**
 * Jalur controller checkbooklist: penjaga REGEXP arc count. Pola '\.' di dalam
 * literal string MySQL menjadi '.', sehingga '1 5' terbaca sebagai angka.
 *
 * Trait mengisi $ids lewat setUp(); kelas ini sengaja tidak mendefinisikan setUp().
 */
class CheckbookListArcRangeTest extends TestCase
{
    use RefreshDatabase;
    use SeedsCheckbookFixture;

    public function test_arc_min_tidak_menganggap_teks_berspasi_sebagai_angka()
    {
        $this->siapkan();

        // CAST('1 5') = 1, jadi lolos >= 1 bila penjaganya longgar
        $hasil = $this->daftar(['filters' => [['column' => 'arccountsplicer', 'operator' => '>=', 'value' => '1']]]);

        $this->assertContains($this->ids['arc_9'], $hasil);
        $this->assertContains($this->ids['arc_100'], $hasil);
        $this->assertNotContains($this->ids['pic_budi'], $hasil);
    }

    public function test_arc_max_tidak_menganggap_teks_berspasi_sebagai_angka()
    {
        $this->siapkan();

        $hasil = $this->daftar(['filters' => [['column' => 'arccountsplicer', 'operator' => '<=', 'value' => '10']]]);

        $this->assertSame([$this->ids['arc_9']], $hasil);
    }

    public function test_urutan_arc_memperlakukan_teks_berspasi_sebagai_bukan_angka()
    {
        $this->siapkan();

        $hasil = $this->daftar([
            'columns' => [['data' => 'arccountsplicer']],
            'order' => [['column' => 0, 'dir' => 'asc']],
        ]);

        // naik: yang bukan angka (NULL) di depan, urut CBID menurun, lalu 9
        $this->assertSame(
            [$this->ids['pic_budi'], $this->ids['arc_bukan_angka'], $this->ids['arc_9']],
            array_slice($hasil, 0, 3)
        );
    }

    private function siapkan(): void
    {
        DB::table('check_books')->where('checkbook_id', $this->ids['pic_budi'])->update(['arccountsplicer' => '1 5']);
    }

    /** @return array checkbook_id sesuai urutan jawaban grid */
    private function daftar(array $parameter): array
    {
        $respons = $this->actingAs(User::factory()->create())
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->postJson(route('checkbooklist'), $parameter + ['length' => 100]);

        $respons->assertOk();

        return array_column($respons->json('aaData'), 'id');
    }
}
