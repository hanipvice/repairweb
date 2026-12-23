<?php

namespace Tests\Feature;

use App\Models\CheckBook;
use App\Models\Officer;
use App\Models\Position;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\SeedsCheckbookFixture;
use Tests\TestCase;

class CheckbookFixtureTest extends TestCase
{
    use RefreshDatabase;
    use SeedsCheckbookFixture;

    public function test_fixture_memuat_tanggal_yang_urutan_hurufnya_berlawanan_dengan_urutan_waktunya()
    {
        $ids = $this->seedCheckbookFixture();
        $lama = CheckBook::where('checkbook_id', $ids['tanggal_lama'])->first();
        $baru = CheckBook::where('checkbook_id', $ids['tanggal_baru'])->first();

        $this->assertSame('28-Oct-2020', $lama->check_in_date);
        $this->assertSame('02-Apr-2024', $baru->check_in_date);
        // perangkapnya: secara huruf '02-Apr-2024' < '28-Oct-2020'
        $this->assertTrue($baru->check_in_date < $lama->check_in_date);
    }

    public function test_fixture_memuat_arc_count_yang_urutan_hurufnya_berlawanan()
    {
        $ids = $this->seedCheckbookFixture();
        $this->assertSame('9', CheckBook::where('checkbook_id', $ids['arc_9'])->first()->arccountsplicer);
        $this->assertSame('100', CheckBook::where('checkbook_id', $ids['arc_100'])->first()->arccountsplicer);
        $this->assertSame('n/a', CheckBook::where('checkbook_id', $ids['arc_bukan_angka'])->first()->arccountsplicer);
        // perangkapnya: secara huruf '9' > '100' (strcmp, karena operator > PHP membandingkan angka)
        $this->assertGreaterThan(0, strcmp(
            CheckBook::where('checkbook_id', $ids['arc_9'])->first()->arccountsplicer,
            CheckBook::where('checkbook_id', $ids['arc_100'])->first()->arccountsplicer
        ));
    }

    public function test_fixture_memuat_kolom_kosong_dan_officer_terhapus()
    {
        $ids = $this->seedCheckbookFixture();
        $this->assertSame('', CheckBook::where('checkbook_id', $ids['pic_kosong'])->first()->pic_name);
        $this->assertSame(0, CheckBook::where('checkbook_id', $ids['tanpa_payment_status'])->first()->payment_status_id);

        $cb = CheckBook::where('checkbook_id', $ids['officer_terhapus'])->first();
        $this->assertNotNull(Officer::withTrashed()->find($cb->received_by_id)->deleted_at);
    }

    public function test_fixture_memuat_officer_dua_posisi()
    {
        $this->seedCheckbookFixture();
        $sales = Position::where('nama_jabatan', 'Sales')->first();
        $recv  = Position::where('nama_jabatan', 'Reciever, Preparer')->first();

        $this->assertGreaterThan(0, Officer::where('position_id', $sales->id)->count());
        $this->assertGreaterThan(0, Officer::where('position_id', $recv->id)->count());
    }
}
