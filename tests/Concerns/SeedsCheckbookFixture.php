<?php

namespace Tests\Concerns;

use App\Models\AllProduct;
use App\Models\CheckBook;
use App\Models\Officer;
use App\Support\Checkbook\CheckbookFilter;
use App\Support\Checkbook\CheckbookQuery;
use Database\Seeders\ReferenceDataSeeder;

/**
 * Fixture deterministik untuk test filter Check Book. Setiap label adalah satu
 * baris dengan satu kekhasan; kolom lainnya memakai nilai dasar dari factory.
 *
 * checkbook_id sengaja dimulai dari 1001 agar tidak sama dengan check_books.id.
 *
 * setUp() di sini mengisi $ids. Kelas pemakai yang mendefinisikan setUp() sendiri
 * menimpanya, jadi harus memanggil seedCheckbookFixture() sendiri.
 */
trait SeedsCheckbookFixture
{
    /** @var array label => checkbook_id */
    protected $ids;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seedCheckbookFixture();
    }

    protected function seedCheckbookFixture(): array
    {
        // idempoten: setUp() sudah membuat fixture, pemanggilan ulang tidak menggandakan
        if ($this->ids !== null) {
            return $this->ids;
        }

        $this->seed(ReferenceDataSeeder::class);

        $penerima = Officer::factory()->create(['position_id' => 1]);
        $sales = Officer::factory()->create(['position_id' => 2]);
        $terhapus = Officer::factory()->create(['position_id' => 1]);
        $terhapus->delete();

        $baris = [
            'tanggal_lama' => ['check_in_date' => '28-Oct-2020'],
            'tanggal_baru' => ['check_in_date' => '02-Apr-2024'],
            'tanggal_kosong' => ['check_in_date' => ''],
            'arc_9' => ['arccountsplicer' => '9'],
            'arc_100' => ['arccountsplicer' => '100'],
            'arc_bukan_angka' => ['arccountsplicer' => 'n/a'],
            'pic_budi' => ['pic_name' => 'Budi'],
            'pic_lain' => ['pic_name' => 'Sari'],
            'pic_kosong' => ['pic_name' => ''],
            'tanpa_payment_status' => ['payment_status_id' => 0],
            'officer_terhapus' => ['received_by_id' => $terhapus->id],
            'mitra_persen' => [],
        ];

        $mitra = [
            'mitra_persen' => 'Diskon 50% Telkom',
            // memuat "50" tanpa "%": ikut lolos bila "%" diperlakukan sebagai wildcard
            'pic_lain' => 'Paket 500 Nusantara',
        ];

        $ids = [];
        $checkbookId = 1001;

        foreach ($baris as $label => $kekhasan) {
            $produk = AllProduct::factory()->create([
                'Serial Number' => 'SN-' . $checkbookId,
                'MITRA' => $mitra[$label] ?? 'Mitra Umum',
            ]);

            CheckBook::factory()->create($kekhasan + [
                'checkbook_id' => $checkbookId,
                'allproduct_id' => $produk->id,
                'received_by_id' => $penerima->id,
                'officer_id' => $sales->id,
            ]);

            $ids[$label] = $checkbookId++;
        }

        return $this->ids = $ids;
    }

    /**
     * Hanya memanggil apply(), TIDAK sanitize(): $filters harus sudah bersih. Test yang
     * menguji masukan cacat memanggil CheckbookFilter::sanitize() sendiri.
     */
    protected function jalankanFilter(array $filters): array
    {
        $query = CheckbookQuery::base();

        CheckbookFilter::apply($query, $filters);

        return $query->pluck('check_books.checkbook_id')->all();
    }
}
