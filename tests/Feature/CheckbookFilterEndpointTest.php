<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\SeedsCheckbookFixture;
use Tests\TestCase;

/**
 * Filter tersusun pada grid Check Book lewat route HTTP asli, jadi yang diuji
 * adalah rangkaian lengkap: middleware, sanitize(), apply(), dan pencarian global.
 *
 * Trait mengisi $ids lewat setUp(); kelas ini sengaja tidak mendefinisikan setUp().
 */
class CheckbookFilterEndpointTest extends TestCase
{
    use RefreshDatabase;
    use SeedsCheckbookFixture;

    public function test_filter_menyaring_hasil_dan_iTotalDisplayRecords_ikut_turun()
    {
        $hasil = $this->postList(['filters' => [$this->baris('pic_name', '=', 'Budi')]]);

        $this->assertIds(['pic_budi'], $hasil);
        $this->assertSame(1, $hasil->json('iTotalDisplayRecords'));
    }

    public function test_iTotalRecords_tetap_menghitung_seluruh_baris()
    {
        $hasil = $this->postList(['filters' => [$this->baris('pic_name', '=', 'Budi')]]);

        $this->assertSame(count($this->ids), $hasil->json('iTotalRecords'));
        $this->assertSame(1, $hasil->json('iTotalDisplayRecords'));
    }

    public function test_pencarian_global_dan_filter_digabung_and()
    {
        // pic_budi memenuhi keduanya, arc_9 hanya pencarian, tanggal_baru hanya filter
        $this->ubah('pic_budi', ['check_in_date' => '03-May-2024']);
        $this->ubah('arc_9', ['pic_name' => 'Budi']);
        $cari = ['search' => ['value' => 'Budi']];
        $saring = ['filters' => [$this->baris('check_in_date', '>=', '2024-01-01')]];

        $this->assertIds(['pic_budi', 'arc_9'], $this->postList($cari));
        $this->assertIds(['pic_budi', 'tanggal_baru'], $this->postList($saring));
        $this->assertIds(['pic_budi'], $this->postList($cari + $saring));
    }

    public function test_kolom_berbeda_digabung_and_dan_nilai_sama_dengan_digabung_atau()
    {
        $this->ubah('pic_budi', ['check_in_date' => '03-May-2024']);

        $hasil = $this->postList(['filters' => [
            $this->baris('pic_name', '=', 'Budi'),
            $this->baris('pic_name', '=', 'Sari'),
            $this->baris('check_in_date', '>=', '2024-01-01'),
        ]]);

        $this->assertIds(['pic_budi'], $hasil);
    }

    public function test_masukan_cacat_disaring_sanitize_sebelum_diterapkan()
    {
        // tanpa sanitize(), '31-Des-2024' dan 'seratus' ikut dibandingkan dan mengosongkan hasil
        $hasil = $this->postList(['filters' => [
            $this->baris('check_in_date', '>=', '31-Des-2024'),
            $this->baris('arccountsplicer', '>=', 'seratus'),
            $this->baris('arccountsplicer', '>=', '60'),
        ]]);

        $this->assertIds(['arc_100'], $hasil);
    }

    public function test_kolom_di_luar_registry_dibuang_tanpa_menggagalkan_permintaan()
    {
        $hasil = $this->postList(['filters' => [
            $this->baris('bukan_kolom', '=', 'x'),
            $this->baris('check_books.pic_name) OR 1=1 --', 'contain', 'x'),
            $this->baris('Action', 'kosong', ''),
            $this->baris('pic_name', '=', 'Budi'),
        ]]);

        $this->assertIds(['pic_budi'], $hasil);
    }

    public function test_semua_baris_filter_tak_dikenal_menampilkan_seluruh_tabel()
    {
        // disengaja (spec 7.5): baris dibuang diam-diam, jadi filternya kosong, bukan nol baris
        $hasil = $this->postList(['filters' => [
            $this->baris('bukan_kolom', '=', 'Budi'),
            $this->baris('Action', 'kosong', ''),
        ]]);

        $this->assertIds(array_keys($this->ids), $hasil);
        $this->assertSame(count($this->ids), $hasil->json('iTotalDisplayRecords'));
    }

    public function test_kolom_atau_operator_bukan_teks_dibuang_tanpa_galat_fatal()
    {
        $hasil = $this->postList(['filters' => [
            ['column' => ['pic_name'], 'operator' => '=', 'value' => 'Sari'],
            ['column' => 'pic_name', 'operator' => ['='], 'value' => 'Sari'],
            ['column' => 'pic_name', 'operator' => '=', 'value' => ['Sari']],
            'bukan baris',
            $this->baris('pic_name', '=', 'Budi'),
        ]]);

        $this->assertIds(['pic_budi'], $hasil);
    }

    public function test_operator_yang_tidak_berlaku_untuk_tipe_itu_dibuang()
    {
        $hasil = $this->postList(['filters' => [
            $this->baris('crstatus', 'contain', 'tidak ada'),
            $this->baris('pic_name', '>=', 'Z'),
            $this->baris('pic_name', '=', 'Budi'),
        ]]);

        $this->assertIds(['pic_budi'], $hasil);
    }

    public function test_nilai_list_yang_tidak_ada_di_daftar_menghasilkan_nol_baris()
    {
        $hasil = $this->postList(['filters' => [$this->baris('crstatus', '=', 'Status Yang Tidak Ada')]]);

        $this->assertSame([], $hasil->json('aaData'));
        $this->assertSame(0, $hasil->json('iTotalDisplayRecords'));
        $this->assertSame(count($this->ids), $hasil->json('iTotalRecords'));

        // pembanding: kolom dan permintaan yang sama memang mengembalikan baris
        $this->assertIds(
            array_keys($this->ids),
            $this->postList(['filters' => [$this->baris('crstatus', '<>', 'Status Yang Tidak Ada')]])
        );
    }

    public function test_lebih_dari_dua_puluh_baris_filter_dipotong_dan_grid_tetap_jalan()
    {
        // baris ke-20 masih berlaku, baris ke-21 dibuang
        $filters = array_fill(0, 19, $this->baris('pic_name', '<>', 'Tidak Ada'));
        $filters[] = $this->baris('pic_name', '<>', 'Sari');
        $filters[] = $this->baris('pic_name', '<>', 'Budi');

        $hasil = $this->postList(['filters' => $filters]);

        // '<>' tidak meloloskan yang kosong
        $this->assertIds(array_diff(array_keys($this->ids), ['pic_lain', 'pic_kosong']), $hasil);
    }

    public function test_viewer_tetap_mendapat_baris_ketika_filter_aktif()
    {
        $hasil = $this->postList(
            ['filters' => [$this->baris('pic_name', '=', 'Budi')]],
            User::factory()->create(['role' => 'viewer'])
        );

        $this->assertIds(['pic_budi'], $hasil);
    }

    public function test_pencarian_berbentuk_array_diabaikan_bukan_galat()
    {
        $hasil = $this->postList([
            'search' => ['value' => ['Budi']],
            'filters' => [$this->baris('pic_name', '=', 'Sari')],
        ]);

        $this->assertIds(['pic_lain'], $hasil);
    }

    public function test_permintaan_non_ajax_tetap_ditolak()
    {
        $this->actingAs(User::factory()->create())
            ->post(route('checkbooklist'), ['filters' => [$this->baris('pic_name', '=', 'Budi')]])
            ->assertStatus(400)
            ->assertJson(['message' => 'Invalid request']);
    }

    private function postList(array $parameter, User $user = null)
    {
        $respons = $this->actingAs($user ?? User::factory()->create())
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->postJson(route('checkbooklist'), $parameter + ['length' => 100]);

        $respons->assertOk();

        return $respons;
    }

    private function assertIds(array $labels, $respons): void
    {
        $harapan = array_map(function ($label) {
            return $this->ids[$label];
        }, array_values($labels));

        $this->assertEqualsCanonicalizing($harapan, array_column($respons->json('aaData'), 'id'));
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
