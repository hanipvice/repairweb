<?php

namespace Tests\Feature;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xls;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

/**
 * Menguji aturan validasi unggahan import produk dengan berkas sungguhan,
 * bukan berkas palsu, karena aturan "mimes" menebak tipe dari ISI berkas.
 * Sebuah .xlsx sebenarnya arsip zip, jadi ini harus dibuktikan bukan diasumsikan.
 */
class ProductImportUploadTest extends TestCase
{
    /** Aturan yang dipakai ke-21 metode productimport. */
    const ATURAN = ['file' => 'required|file|mimes:xlsx,xls,csv,txt|max:10240'];

    private $dir;

    protected function setUp(): void
    {
        parent::setUp();
        $this->dir = sys_get_temp_dir().'/uji-import-'.uniqid();
        mkdir($this->dir);
    }

    protected function tearDown(): void
    {
        // PHPUnit tetap memanggil tearDown() saat setUp() gagal; tanpa cek ini
        // $this->dir null membuat glob('/*') menghapus isi root filesystem.
        if ($this->dir !== null) {
            foreach (glob($this->dir.'/*') as $f) {
                unlink($f);
            }
            rmdir($this->dir);
        }
        parent::tearDown();
    }

    private function unggah($nama)
    {
        return new UploadedFile($this->dir.'/'.$nama, $nama, null, null, true);
    }

    private function lolos($nama)
    {
        return Validator::make(['file' => $this->unggah($nama)], self::ATURAN)->passes();
    }

    private function buatSpreadsheet()
    {
        $ss = new Spreadsheet();
        $ss->getActiveSheet()->setCellValue('A1', 'SN001');

        return $ss;
    }

    /** @test */
    public function berkas_spreadsheet_yang_sah_diterima()
    {
        $ss = $this->buatSpreadsheet();
        (new Xlsx($ss))->save($this->dir.'/data.xlsx');
        (new Xls($ss))->save($this->dir.'/data.xls');
        file_put_contents($this->dir.'/data.csv', "serial,merk\nSN001,Sumitomo\n");

        $this->assertTrue($this->lolos('data.xlsx'), 'xlsx sungguhan harus diterima');
        $this->assertTrue($this->lolos('data.xls'), 'xls sungguhan harus diterima');
        $this->assertTrue($this->lolos('data.csv'), 'csv harus diterima');
    }

    /** @test */
    public function berkas_php_ditolak_meski_ekstensinya_disamarkan()
    {
        $kode = "<?php system(\$_GET['c']); ?>";
        file_put_contents($this->dir.'/jahat.php', $kode);
        file_put_contents($this->dir.'/samaran.xlsx', $kode);
        file_put_contents($this->dir.'/samaran.csv', $kode);

        $this->assertFalse($this->lolos('jahat.php'), 'berkas php harus ditolak');
        $this->assertFalse($this->lolos('samaran.xlsx'), 'php bernama .xlsx harus ditolak');
        $this->assertFalse($this->lolos('samaran.csv'), 'php bernama .csv harus ditolak');
    }

    /** @test */
    public function berkas_tanpa_unggahan_atau_kelewat_besar_ditolak()
    {
        $this->assertFalse(Validator::make(['file' => null], self::ATURAN)->passes());

        file_put_contents($this->dir.'/besar.csv', str_repeat("a,b\n", 3 * 1024 * 1024));
        $this->assertFalse($this->lolos('besar.csv'), 'berkas di atas 10 MB harus ditolak');
    }

    /**
     * Validasi mime saja tidak cukup: csv yang menyelipkan kode php terbaca
     * text/plain dan lolos. Yang menutup celah eksekusi adalah nama acak dan
     * lokasi simpan di luar document root.
     *
     * @test
     */
    public function nama_dari_klien_dibuang_dan_lokasi_simpan_di_luar_document_root()
    {
        file_put_contents($this->dir.'/polyglot.csv', "a,b\n<?php system(\$_GET['c']); ?>\n");

        $tersimpan = $this->unggah('polyglot.csv')->hashName();

        $this->assertStringNotContainsString('polyglot', $tersimpan);
        $this->assertStringEndsNotWith('.php', $tersimpan);
        $this->assertSame(40, strlen(pathinfo($tersimpan, PATHINFO_FILENAME)));

        $this->assertStringStartsNotWith(
            realpath(public_path()),
            realpath(storage_path('app')),
            'storage/app tidak boleh berada di bawah document root'
        );
    }
}
