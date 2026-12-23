<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Checkbook\ColumnRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\SeedsCheckbookFixture;
use Tests\TestCase;

/**
 * Pengurutan dan pencarian global grid Check Book lewat route HTTP asli.
 *
 * Trait mengisi $ids lewat setUp(); kelas ini sengaja tidak mendefinisikan setUp().
 */
class CheckbookSortSearchTest extends TestCase
{
    use RefreshDatabase;
    use SeedsCheckbookFixture;

    public function test_pengurutan_tanggal_memakai_urutan_waktu()
    {
        // sebagai teks '02-Apr-2024' < '15-Jun-2023' < '28-Oct-2020', kebalikan urutan waktu
        $tengah = $this->kecuali(['tanggal_lama', 'tanggal_baru', 'tanggal_kosong']);

        $this->assertSame(
            array_merge([$this->ids['tanggal_kosong'], $this->ids['tanggal_lama']], $tengah, [$this->ids['tanggal_baru']]),
            $this->urut('check_in_date', 'asc')
        );
        $this->assertSame(
            array_merge([$this->ids['tanggal_baru']], $tengah, [$this->ids['tanggal_lama'], $this->ids['tanggal_kosong']]),
            $this->urut('check_in_date', 'desc')
        );
    }

    public function test_pengurutan_dan_filter_sepakat_baris_mana_yang_kosong()
    {
        // NULL di CBID kecil, '' di CBID besar: keduanya kosong, jadi satu kelompok
        $this->ubah('tanggal_lama', ['check_in_date' => null]);
        $semula = DB::selectOne('SELECT @@SESSION.sql_mode AS mode')->mode;
        DB::statement("SET SESSION sql_mode = ''");

        try {
            $kosong = $this->jalankanFilter([['column' => 'check_in_date', 'operator' => 'kosong', 'value' => '']]);
            rsort($kosong);
            $naik = $this->urut('check_in_date', 'asc');
            $turun = $this->urut('check_in_date', 'desc');
        } finally {
            DB::statement('SET SESSION sql_mode = ?', [$semula]);
        }

        $this->assertSame([$this->ids['tanggal_kosong'], $this->ids['tanggal_lama']], $kosong);
        $this->assertSame($kosong, array_slice($naik, 0, 2));
        $this->assertSame($kosong, array_slice($turun, -2));
    }

    public function test_rentang_check_in_tidak_meloloskan_tanggal_kosong_tanpa_strict_mode()
    {
        $semula = DB::selectOne('SELECT @@SESSION.sql_mode AS mode')->mode;
        DB::statement("SET SESSION sql_mode = ''");

        try {
            $hasil = $this->daftar(['filters' => [['column' => 'check_in_date', 'operator' => '<=', 'value' => '2021-01-01']]]);
        } finally {
            DB::statement('SET SESSION sql_mode = ?', [$semula]);
        }

        $this->assertSame([$this->ids['tanggal_lama']], $hasil);
    }

    public function test_pengurutan_arc_count_memakai_nilai_angka()
    {
        $tengah = $this->kecuali(['arc_9', 'arc_100', 'arc_bukan_angka']);

        $this->assertSame(
            array_merge([$this->ids['arc_bukan_angka'], $this->ids['arc_9']], $tengah, [$this->ids['arc_100']]),
            $this->urut('arccountsplicer', 'asc')
        );
        $this->assertSame(
            array_merge([$this->ids['arc_100']], $tengah, [$this->ids['arc_9'], $this->ids['arc_bukan_angka']]),
            $this->urut('arccountsplicer', 'desc')
        );
    }

    public function test_pengurutan_kolom_tak_dikenal_jatuh_ke_checkbook_id()
    {
        $naik = array_values($this->ids);
        sort($naik);

        foreach (['bukan_kolom', 'check_books.pic_name) , (SELECT 1', 'Action'] as $kunci) {
            $this->assertSame($naik, $this->urut($kunci, 'asc'), "Kunci '{$kunci}' naik");
            $this->assertSame(array_reverse($naik), $this->urut($kunci, 'desc'), "Kunci '{$kunci}' turun");
        }
    }

    public function test_pengurutan_serial_number_mengikuti_nilai_kolomnya()
    {
        // nama kolom berspasi dan ber-backtick; serial mitra_persen dibuat paling awal
        $this->ubahSerial('mitra_persen', 'AA-0001');

        $this->assertSame(
            [$this->ids['mitra_persen'], $this->ids['tanggal_lama'], $this->ids['tanggal_baru']],
            array_slice($this->urut('serialnumber', 'asc'), 0, 3)
        );
    }

    public function test_setiap_kolom_registry_bisa_diurutkan_tanpa_kehilangan_baris()
    {
        $semua = array_values($this->ids);
        sort($semua);

        foreach (array_keys(ColumnRegistry::all()) as $key) {
            foreach (['asc', 'desc'] as $arah) {
                $hasil = $this->urut($key, $arah);
                sort($hasil);
                $this->assertSame($semua, $hasil, "Urut {$key} {$arah}");
            }
        }
    }

    public function test_pengurutan_kolom_list_memakai_nama_dari_tabel_acuan()
    {
        // abjad: Customer Request (9), Repair cancel (6), Wait Approval (1); bukan urutan id
        $this->ubah('pic_budi', ['repair_status_id' => 6]);
        $this->ubah('arc_9', ['repair_status_id' => 9]);
        $sisa = $this->kecuali(['pic_budi', 'arc_9']);

        $this->assertSame(
            array_merge([$this->ids['arc_9'], $this->ids['pic_budi']], $sisa),
            $this->urut('crstatus', 'asc')
        );
        $this->assertSame(
            array_merge($sisa, [$this->ids['pic_budi'], $this->ids['arc_9']]),
            $this->urut('crstatus', 'desc')
        );
    }

    public function test_pengurutan_kolom_panel_details_mengikuti_nilai_kolomnya()
    {
        $this->ubah('mitra_persen', ['battery_sn' => 'AAA-000']);

        $this->assertSame($this->ids['mitra_persen'], $this->urut('battery_sn', 'asc')[0]);
    }

    public function test_pencarian_global_menemukan_cbid_sebagai_teks()
    {
        // serial bawaan fixture memuat CBID, jadi diganti agar hanya CBID yang bisa cocok
        $this->ubahSerial('arc_9', 'SN-TANPA-NOMOR');

        $this->assertSame([$this->ids['arc_9']], $this->cari((string) $this->ids['arc_9']));
    }

    public function test_pencarian_global_menemukan_kolom_panel_details()
    {
        // battery_sn dan adaptors tidak tampil di grid tetapi tetap tercari
        $this->ubah('pic_budi', ['battery_sn' => 'BATERAI-UNIK-7']);
        $this->ubah('pic_lain', ['adaptors' => 'CHARGER-UNIK-8']);

        $this->assertSame([$this->ids['pic_budi']], $this->cari('baterai-unik'));
        $this->assertSame([$this->ids['pic_lain']], $this->cari('charger-unik'));
    }

    public function test_pengurutan_punya_tie_breaker_yang_deterministik()
    {
        $andi = $this->kecuali(['pic_budi', 'pic_lain', 'pic_kosong']);

        $this->assertSame(
            array_merge([$this->ids['pic_kosong']], $andi, [$this->ids['pic_budi'], $this->ids['pic_lain']]),
            $this->urut('pic_name', 'asc')
        );
        $this->assertSame(
            array_merge([$this->ids['pic_lain'], $this->ids['pic_budi']], $andi, [$this->ids['pic_kosong']]),
            $this->urut('pic_name', 'desc')
        );
    }

    /** @return array checkbook_id selain label yang disebut, menurun (urutan tie-breaker) */
    private function kecuali(array $label): array
    {
        $sisa = array_values(array_diff_key($this->ids, array_flip($label)));
        rsort($sisa);

        return $sisa;
    }

    private function ubah(string $label, array $nilai): void
    {
        DB::table('check_books')->where('checkbook_id', $this->ids[$label])->update($nilai);
    }

    private function ubahSerial(string $label, string $serial): void
    {
        $produk = DB::table('check_books')->where('checkbook_id', $this->ids[$label])->value('allproduct_id');
        DB::table('allproduct')->where('id', $produk)->update(['Serial Number' => $serial]);
    }

    private function urut(string $kolom, string $arah): array
    {
        return $this->daftar([
            'columns' => [['data' => $kolom]],
            'order' => [['column' => 0, 'dir' => $arah]],
        ]);
    }

    private function cari(string $kata): array
    {
        return $this->daftar(['search' => ['value' => $kata]]);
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
