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
        $this->seedCheckbookFixture();
        $this->assertSame(CheckBook::count(), CheckbookQuery::base()->count());
    }

    public function test_query_dasar_tetap_menggandakan_apabila_satu_checkbook_punya_dua_work_order()
    {
        // menjaga agar asumsi 1:1 tidak diam-diam berubah: bila ini mulai gagal,
        // work_orders harus di-join lewat subquery, bukan leftJoin langsung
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
