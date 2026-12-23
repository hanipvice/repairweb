<?php

namespace Tests\Feature;

use App\Models\CheckBook;
use App\Support\Checkbook\CheckbookQuery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\SeedsCheckbookFixture;
use Tests\TestCase;

class CheckbookBaseQueryTest extends TestCase
{
    use RefreshDatabase;
    use SeedsCheckbookFixture;

    public function test_query_dasar_tidak_menggandakan_baris()
    {
        // leftJoin work_orders memakai checkbook_id dan berpotensi menggandakan
        $ids = $this->seedCheckbookFixture();
        // kasus nyata produksi: paling banyak satu work order per check book
        DB::table('work_orders')->insert(['checkbook_id' => $ids['pic_budi']]);
        $this->assertSame(CheckBook::count(), CheckbookQuery::base()->count());
    }

    public function test_query_dasar_tetap_menggandakan_apabila_satu_checkbook_punya_dua_work_order()
    {
        // characterization test: leftJoin langsung ke work_orders menggandakan baris
        // bila satu check book punya lebih dari satu. Bila test ini gagal, strategi
        // join sudah berubah, jadi perbarui atau hapus test ini.
        $ids = $this->seedCheckbookFixture();
        // tidak ada WorkOrderFactory; sisipkan langsung
        DB::table('work_orders')->insert([
            ['checkbook_id' => $ids['pic_budi']],
            ['checkbook_id' => $ids['pic_budi']],
        ]);
        $this->assertGreaterThan(CheckBook::count(), CheckbookQuery::base()->count());
    }

    public function test_query_dasar_tidak_menyaring_deleted_at()
    {
        $ids = $this->seedCheckbookFixture();
        DB::table('check_books')->where('checkbook_id', $ids['pic_budi'])->update(['deleted_at' => now()]);

        $this->assertContains(
            $ids['pic_budi'],
            CheckbookQuery::base()->pluck('check_books.checkbook_id')->all(),
            'Query dasar mulai menyaring deleted_at; itu mengubah perilaku yang ada sekarang.'
        );
    }
}
