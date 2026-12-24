<?php

namespace Tests\Feature;

use App\Models\CheckBook;
use App\Models\SparepartType;
use App\Models\SparepartUnit;
use App\Models\User;
use App\Support\Sparepart\PartWorkOrder;
use App\Support\Sparepart\StatusUnit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\SeedsCheckbookFixture;
use Tests\Concerns\SeedsSparepartFixture;
use Tests\TestCase;

/**
 * Nama part Work Order disalin dari catatan pengambilan stok. Jembatannya:
 * sparepart_units.check_book_id = check_books.id, sedangkan
 * work_orders.checkbook_id = check_books.checkbook_id (CBID). Di fixture ini
 * keduanya selalu berbeda.
 */
class WorkorderPartSyncTest extends TestCase
{
    use RefreshDatabase;
    use SeedsCheckbookFixture;
    use SeedsSparepartFixture;

    /** @var \App\Models\User */
    private $admin;

    /** @var \App\Models\CheckBook */
    private $checkBook;

    // kedua trait punya setUp() sendiri, jadi keduanya dipanggil eksplisit
    protected function setUp(): void
    {
        parent::setUp();

        $this->seedCheckbookFixture();
        $this->seedSparepartFixture();

        $this->admin = User::factory()->create(['role' => 'administrator']);
        $this->checkBook = $this->checkBook('pic_budi');
        $this->assertNotSame((int) $this->checkBook->id, (int) $this->checkBook->checkbook_id);
    }

    private function checkBook(string $label): CheckBook
    {
        $checkBook = CheckBook::where('checkbook_id', $this->ids[$label])->firstOrFail();
        // grid Work Order hanya memuat unit yang belum keluar bengkel
        DB::table('check_books')->where('id', $checkBook->id)->update(['check_out_date' => '']);

        return $checkBook;
    }

    private function buatWorkOrder(int $cbid, array $isian = [])
    {
        DB::table('work_orders')->insert($isian + ['checkbook_id' => $cbid, 'wo_no' => 'WO-' . $cbid]);
    }

    private function workOrder(int $cbid = null)
    {
        return DB::table('work_orders')->where('checkbook_id', $cbid ?? $this->checkBook->checkbook_id)->first();
    }

    private function ambil(string $nama, CheckBook $checkBook = null, array $isian = []): SparepartUnit
    {
        $jenis = SparepartType::firstOrCreate(['nama' => $nama], ['berseri' => false]);

        return SparepartUnit::factory()->create($isian + [
            'sparepart_type_id' => $jenis->id,
            'status' => StatusUnit::KELUAR,
            'sebab_keluar' => StatusUnit::SEBAB_DIPAKAI,
            'check_book_id' => ($checkBook ?? $this->checkBook)->id,
            'diambil_pada' => '2026-12-10 10:00:00',
        ]);
    }

    private function simpan(array $isian = [])
    {
        return $this->actingAs($this->admin)->put(
            route('workorder.update', $this->checkBook->checkbook_id),
            $isian + [
                'wo_no' => 'WO-UJI',
                'prepared_by_id' => 0,
                'work_order_status_id' => 1,
                'payment_status_id' => 1,
            ]
        );
    }

    public function test_nama_part_disalin_dari_stok_saat_work_order_disimpan()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id);
        // urut waktu pengambilan, bukan urut id unit
        $this->ambil('Lensa', null, ['diambil_pada' => '2026-12-11 10:00:00']);
        $this->ambil('Elektroda', null, ['diambil_pada' => '2026-12-09 10:00:00']);

        $this->simpan()->assertRedirect(route('workorder'));

        $this->assertSame('Elektroda', $this->workOrder()->part_1_name);
        $this->assertSame('Lensa', $this->workOrder()->part_2_name);
    }

    public function test_check_book_dijembatani_lewat_id_baris_bukan_cbid()
    {
        // Check Book lain yang CBID-nya sama dengan id baris milik kita: join yang
        // salah pasangan akan menempelkan part ke pelanggan itu
        $lain = $this->checkBook('pic_lain');
        DB::table('check_books')->where('id', $lain->id)->update(['checkbook_id' => $this->checkBook->id]);
        $this->buatWorkOrder($this->checkBook->checkbook_id);
        $this->buatWorkOrder($this->checkBook->id);

        // lewat alur teknisi yang asli, supaya yang tersimpan persis seperti di produksi
        $this->actingAs($this->admin)->postJson(route('sparepart.ambil.simpan'), [
            'sparepart_type_id' => $this->jenis['kabel_lcd'],
            'check_book_id' => $this->checkBook->id,
        ])->assertOk();

        $this->simpan();
        $this->assertSame('Kabel LCD', $this->workOrder()->part_1_name);
        $this->assertNull($this->workOrder()->part_2_name);

        $this->actingAs($this->admin)->put(route('workorder.update', $this->checkBook->id), [
            'prepared_by_id' => 0,
            'part_1_name' => 'Milik pelanggan lain',
            'work_order_status_id' => 1,
            'payment_status_id' => 1,
        ])->assertRedirect(route('workorder'));
        $this->assertSame('Milik pelanggan lain', $this->workOrder($this->checkBook->id)->part_1_name);
        $this->assertNull($this->workOrder($this->checkBook->id)->part_2_name);
    }

    public function test_harga_part_tetap_dari_input_admin()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id);
        $this->ambil('Lensa');

        // seperti di layar: nama sudah tampil di form, admin mengetik harganya
        $this->simpanDariForm([
            'part_1_price' => 'Rp. 1.250.000',
            'total_parts' => 'Rp. 1.250.000',
            'grand_total' => 'Rp. 2.000.000',
        ]);

        $wo = $this->workOrder();
        $this->assertSame('Lensa', $wo->part_1_name);
        $this->assertSame('1250000', $wo->part_1_price);
        $this->assertSame('1250000', $wo->total_parts);
        $this->assertSame('2000000', $wo->grand_total);
    }

    public function test_hanya_unit_keluar_untuk_dipakai_yang_masuk_work_order()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id);
        foreach ([StatusUnit::SEBAB_HILANG, StatusUnit::SEBAB_RUSAK, StatusUnit::SEBAB_DIKEMBALIKAN] as $sebab) {
            $this->ambil('Part ' . $sebab, null, ['sebab_keluar' => $sebab]);
        }
        $this->ambil('Part batal', null, ['status' => StatusUnit::DI_LEMARI]);

        $this->simpan(['part_1_name' => 'Ketikan admin']);

        $this->assertSame('Ketikan admin', $this->workOrder()->part_1_name);
        $this->assertNull($this->workOrder()->part_2_name);
    }

    public function test_nama_ketikan_admin_tidak_pernah_ditimpa_stok()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id);
        $this->ambil('Lensa');

        // dibeli mendadak atau dibawa pelanggan: tidak pernah ada di lemari
        $this->simpan(['part_1_name' => 'Part beli luar', 'part_3_name' => 'Part pelanggan']);

        $this->assertSame(['Part beli luar', 'Lensa', 'Part pelanggan', null], $this->namaSlot());
    }

    public function test_nama_yang_sudah_ada_tidak_digandakan_walau_beda_huruf_dan_spasi()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id);
        $this->ambil('Kabel  Daya');

        $this->simpan(['part_3_name' => 'kabel daya']);

        $this->assertSame([null, null, 'kabel daya', null], $this->namaSlot());
    }

    public function test_dua_unit_sejenis_menempati_dua_slot()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id);
        $this->ambil('Lensa');
        $this->ambil('Lensa');

        $this->simpan(['part_1_name' => 'Lensa']);

        $this->assertSame(['Lensa', 'Lensa', null, null], $this->namaSlot());
    }

    public function test_menyimpan_dua_kali_tidak_mengubah_satu_slot_pun()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id, ['part_1_name' => 'Manual', 'part_1_price' => '100']);
        $this->ambil('Lensa', null, ['diambil_pada' => '2026-12-09 10:00:00']);
        $this->ambil('Elektroda');

        $this->simpanDariForm(['part_2_price' => 'Rp. 200', 'part_3_price' => 'Rp. 300']);
        $pertama = $this->semuaSlot();
        $this->simpanDariForm();

        $this->assertSame($pertama, $this->semuaSlot());
        $this->assertSame(
            ['Manual', '100', 'Lensa', '200', 'Elektroda', '300', null, '0'],
            array_values($pertama)
        );
    }

    public function test_nama_tidak_berpindah_slot_saat_pengambilan_berubah()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id);
        $pertama = $this->ambil('Lensa', null, ['diambil_pada' => '2026-12-09 10:00:00']);
        $this->ambil('Elektroda');
        $this->simpanDariForm(['part_1_price' => 'Rp. 100', 'part_2_price' => 'Rp. 200']);

        // Lensa batal diambil, lalu ada part baru yang waktunya lebih awal
        $pertama->update(['status' => StatusUnit::DI_LEMARI, 'sebab_keluar' => null, 'check_book_id' => null]);
        $this->ambil('Baterai', null, ['diambil_pada' => '2026-12-01 10:00:00']);
        $this->simpanDariForm();

        // harga Elektroda tetap menempel pada Elektroda
        $this->assertSame(['Lensa', 'Elektroda', 'Baterai', null], $this->namaSlot());
        $this->assertSame('200', $this->workOrder()->part_2_price);

        // slot yang batal tidak lagi terkunci, jadi admin bisa mengosongkannya
        $html = $this->form();
        $this->assertStringNotContainsString('readonly', $this->input($html, 'part_1_name'));
        $this->assertStringContainsString('readonly', $this->input($html, 'part_2_name'));
    }

    public function test_nama_jenis_yang_sudah_dihapus_tetap_disalin()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id);
        $this->ambil('Lensa')->jenis->delete();

        $this->simpan();

        $this->assertSame('Lensa', $this->workOrder()->part_1_name);
    }

    public function test_part_kelima_tidak_masuk_slot_dan_memberi_pemberitahuan()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id);
        foreach (['Satu', 'Dua', 'Tiga', 'Empat', 'Lima'] as $urutan => $nama) {
            $unit = $this->ambil('Part ' . $nama, null, ['diambil_pada' => '2026-12-10 1' . $urutan . ':00:00']);
        }

        $respons = $this->simpan();

        $wo = $this->workOrder();
        $this->assertSame(
            ['Part Satu', 'Part Dua', 'Part Tiga', 'Part Empat'],
            [$wo->part_1_name, $wo->part_2_name, $wo->part_3_name, $wo->part_4_name]
        );
        $respons->assertSessionHas('peringatan');
        $this->assertStringContainsString('Part Lima', session('peringatan'));
        $this->assertSame(StatusUnit::KELUAR, $unit->fresh()->status);

        // pemberitahuan benar-benar tampil di halaman tujuan
        $this->actingAs($this->admin)->get(route('workorder'))->assertSee('Part Lima');
    }

    public function test_part_yang_tergeser_ketikan_admin_juga_diberitahukan()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id, [
            'part_1_name' => 'Manual A',
            'part_2_name' => 'Manual B',
            'part_3_name' => 'Manual C',
            'part_4_name' => 'Manual D',
        ]);
        $this->ambil('Lensa');

        // sudah terlihat di form sebelum disimpan
        $this->assertStringContainsString('Tidak masuk: Lensa', $this->form());

        $this->simpanDariForm()->assertSessionHas('peringatan');
        $this->assertSame(['Manual A', 'Manual B', 'Manual C', 'Manual D'], $this->namaSlot());
    }

    public function test_empat_part_tidak_memberi_pemberitahuan()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id);
        foreach (['Satu', 'Dua', 'Tiga', 'Empat'] as $nama) {
            $this->ambil('Part ' . $nama);
        }

        $this->simpan()->assertSessionMissing('peringatan');
    }

    public function test_work_order_tanpa_pengambilan_part_tidak_menimpa_nama_lama()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id, ['part_1_name' => 'Nama lama', 'part_1_price' => '5000']);
        // pengambilan milik Check Book lain tidak boleh ikut
        $this->ambil('Lensa', $this->checkBook('pic_lain'));

        // form mengirim kembali nilai yang sudah ada
        $this->simpan(['part_1_name' => 'Nama lama', 'part_1_price' => 'Rp. 5.000']);

        $this->assertSame('Nama lama', $this->workOrder()->part_1_name);
    }

    public function test_pencarian_grid_work_order_masih_menemukan_nama_part_yang_disalin()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id);
        $this->ambil('Elektroda Langka');
        $this->simpan();

        $respons = $this->actingAs($this->admin)->post(route('workorderlist'), [
            'draw' => 1,
            'start' => 0,
            'length' => 10,
            'order' => [['column' => 0, 'dir' => 'asc']],
            'columns' => [['data' => 'part_1_name']],
            'search' => ['value' => 'Elektroda Langka'],
        ], ['X-Requested-With' => 'XMLHttpRequest'])->assertOk();

        $this->assertStringContainsString('"part_1_name":"Elektroda Langka"', $respons->getContent());
    }

    public function test_form_edit_mengunci_hanya_nama_part_yang_datang_dari_stok()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id, ['part_1_name' => 'Manual']);
        $this->ambil('Lensa');

        $html = $this->form();

        $this->assertStringContainsString('dari catatan pengambilan stok', $html);
        // yang tampil adalah nama yang akan disimpan, supaya harga diketik untuk part yang benar
        $this->assertStringContainsString('value="Lensa"', $this->input($html, 'part_2_name'));
        $this->assertStringContainsString('readonly', $this->input($html, 'part_2_name'));
        $this->assertStringContainsString('value="Manual"', $this->input($html, 'part_1_name'));
        foreach (['part_1_name', 'part_3_name', 'part_4_name', 'part_2_price'] as $bebas) {
            $this->assertStringNotContainsString('readonly', $this->input($html, $bebas));
        }
    }

    public function test_form_edit_tanpa_pengambilan_tidak_mengunci_nama_part()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id);

        $html = $this->form();

        $this->assertStringNotContainsString('dari catatan pengambilan stok', $html);
        $this->assertStringNotContainsString('readonly', $this->input($html, 'part_1_name'));
    }

    public function test_harga_tanpa_nama_tidak_diwariskan_ke_part_dari_stok()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id, ['part_1_price' => '750000']);
        $this->ambil('Lensa');

        // sudah benar di form, dan tetap benar setelah disimpan
        $this->assertStringContainsString('value="Lensa"', $this->input($this->form(), 'part_2_name'));
        $this->simpanDariForm();

        $this->assertSame([null, 'Lensa', null, null], $this->namaSlot());
        $this->assertSame('750000', $this->workOrder()->part_1_price);
        $this->assertSame('0', $this->workOrder()->part_2_price);
    }

    public function test_form_menandai_part_dari_stok_yang_belum_berharga()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id, ['part_3_name' => 'Manual tanpa harga']);
        $this->ambil('Lensa');
        $this->ambil('Elektroda', null, ['diambil_pada' => '2026-12-11 10:00:00']);
        DB::table('work_orders')->update(['part_2_price' => '5000', 'part_2_name' => 'Elektroda']);

        $html = $this->form();

        $this->assertStringContainsString('Part 1: belum ada harga', $html);
        $this->assertStringContainsString('tidak akan tercetak di quotation', $this->bawahInput($html, 'part_1_price'));
        // sudah berharga, atau bukan dari stok: tidak ditandai
        foreach (['part_2_price', 'part_3_price', 'part_4_price'] as $nama) {
            $this->assertStringNotContainsString('quotation', $this->bawahInput($html, $nama));
        }
        $this->assertStringNotContainsString('Part 2: belum ada harga', $html);

        // hanya peringatan, menyimpan tetap bisa
        $this->simpanDariForm()->assertRedirect(route('workorder'));
    }

    public function test_form_menandai_slot_berharga_yang_namanya_kosong()
    {
        // harga nyasar di slot kosong: quotation mencetak angkanya tanpa keterangan
        $this->buatWorkOrder($this->checkBook->checkbook_id, [
            'part_1_name' => 'Manual', 'part_1_price' => '100',
            'part_2_price' => '750000',
            'part_4_price' => '0',
        ]);

        $html = $this->form();

        $this->assertStringContainsString('Part 2: ada harga tapi nama kosong', $html);
        $this->assertStringContainsString('tercetak di quotation dengan keterangan kosong', $html);
        // nama terisi, harga nol, dan slot kosong sama sekali tidak ditandai
        foreach ([1, 3, 4] as $no) {
            $this->assertStringNotContainsString('Part ' . $no . ': ada harga tapi nama kosong', $html);
        }

        // hanya peringatan, menyimpan tetap bisa
        $this->simpanDariForm()->assertRedirect(route('workorder'));
    }

    public function test_penanda_part_ikut_muncul_setelah_work_order_disimpan()
    {
        // part masuk slot di tengah siklus sunting: form belum pernah menampilkannya
        $this->buatWorkOrder($this->checkBook->checkbook_id);
        $this->ambil('Lensa');

        $respons = $this->simpan(['part_2_price' => 'Rp. 500.000']);

        $respons->assertSessionHas('perhatian');
        $this->actingAs($this->admin)->get(route('workorder'))
            ->assertSee('Part 1: belum ada harga')
            ->assertSee('Part 2: ada harga tapi nama kosong');
    }

    public function test_work_order_tanpa_penanda_tidak_memberi_pesan_perhatian()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id);
        $this->ambil('Lensa');

        $this->simpan(['part_1_name' => 'Lensa', 'part_1_price' => 'Rp. 100'])
            ->assertSessionMissing('perhatian');
    }

    public function test_form_menandai_part_yang_pengambilannya_dibatalkan()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id, ['part_3_name' => 'Manual']);
        $this->ambilLewatAlur('kabel_lcd');
        $this->simpanDariForm(['part_1_price' => 'Rp. 100']);
        $this->assertStringNotContainsString('sudah dikembalikan', $this->form());

        $this->batalLewatAlur();
        $html = $this->form();

        $this->assertStringContainsString('Part 1: sudah dikembalikan', $html);
        $this->assertStringContainsString('kosongkan bila tidak ditagihkan', $this->bawahInput($html, 'part_1_name'));
        $this->assertStringNotContainsString('readonly', $this->input($html, 'part_1_name'));
        $this->assertStringNotContainsString('dikembalikan', $this->bawahInput($html, 'part_3_name'));

        // admin mengosongkannya, tanda hilang
        $this->simpanDariForm(['part_1_name' => '', 'part_1_price' => '']);
        $this->assertStringNotContainsString('sudah dikembalikan', $this->form());
    }

    public function test_part_yang_dibatalkan_lalu_diambil_lagi_tidak_ditandai()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id);
        $this->ambilLewatAlur('kabel_lcd');
        $this->simpanDariForm();
        $this->batalLewatAlur();
        $this->ambilLewatAlur('kabel_lcd');

        $this->assertStringNotContainsString('sudah dikembalikan', $this->form());
    }

    public function test_hanya_slot_sebanyak_unit_yang_dibatalkan_yang_ditandai()
    {
        $this->buatWorkOrder($this->checkBook->checkbook_id);
        $this->ambilLewatAlur('kabel_lcd');
        $this->ambilLewatAlur('kabel_lcd');
        $this->simpanDariForm();
        $this->batalLewatAlur();

        $html = $this->form();

        $this->assertStringNotContainsString('dikembalikan', $this->bawahInput($html, 'part_1_name'));
        $this->assertStringContainsString('dikembalikan', $this->bawahInput($html, 'part_2_name'));
    }

    public function test_teks_jejak_batal_tidak_boleh_diubah()
    {
        // Teks ini format data yang tersimpan, bukan teks tampilan: setiap baris
        // sparepart_unit_logs lama dicocokkan persis dengannya. Mengubah kalimatnya
        // berarti memigrasikan data itu juga, kalau tidak tanda "sudah dikembalikan"
        // hilang diam-diam dan part yang batal bisa tertagih ke pelanggan.
        $this->assertSame('Batal ambil dari CB 1007', PartWorkOrder::jejakBatal(1007));
    }

    private function ambilLewatAlur(string $label)
    {
        $this->actingAs($this->admin)->postJson(route('sparepart.ambil.simpan'), [
            'sparepart_type_id' => $this->jenis[$label],
            'check_book_id' => $this->checkBook->id,
        ])->assertOk();
    }

    /** Batalkan pengambilan terakhir lewat alur yang asli, supaya jejaknya asli. */
    private function batalLewatAlur()
    {
        $unit = SparepartUnit::where('check_book_id', $this->checkBook->id)->orderBy('id', 'desc')->firstOrFail();

        $this->actingAs($this->admin)->deleteJson(route('sparepart.ambil.batal', $unit->id))->assertOk();
    }

    /** Markup dari satu input sampai label input berikutnya: tempat keterangannya tampil. */
    private function bawahInput(string $html, string $nama): string
    {
        $sisa = substr($html, strpos($html, $this->input($html, $nama)));

        return substr($sisa, 0, strpos($sisa, '<label'));
    }

    private function form(): string
    {
        return $this->actingAs($this->admin)
            ->get(route('workorder.edit', $this->checkBook->checkbook_id))
            ->assertOk()
            ->getContent();
    }

    /** Kirim balik isi slot part persis seperti yang ditampilkan form, plus ketikan admin. */
    private function simpanDariForm(array $ketikan = [])
    {
        $html = $this->form();
        $isian = [];

        for ($i = 1; $i <= 4; $i++) {
            foreach (['part_' . $i . '_name', 'part_' . $i . '_price'] as $nama) {
                preg_match('/value="([^"]*)"/', $this->input($html, $nama), $cocok);
                $isian[$nama] = html_entity_decode($cocok[1] ?? '', ENT_QUOTES);
            }
        }

        return $this->simpan($ketikan + $isian);
    }

    private function namaSlot(): array
    {
        $wo = $this->workOrder();

        return [$wo->part_1_name, $wo->part_2_name, $wo->part_3_name, $wo->part_4_name];
    }

    private function semuaSlot(): array
    {
        $wo = (array) $this->workOrder();
        $slot = [];

        for ($i = 1; $i <= 4; $i++) {
            $slot['part_' . $i . '_name'] = $wo['part_' . $i . '_name'];
            $slot['part_' . $i . '_price'] = $wo['part_' . $i . '_price'];
        }

        return $slot;
    }

    private function input(string $html, string $nama): string
    {
        $this->assertSame(1, preg_match('/<input[^>]*name="' . $nama . '"[^>]*>/s', $html, $cocok));

        return $cocok[0];
    }
}
