<?php

namespace Tests\Feature;

use App\Http\Controllers\BaseProductController;
use App\Models\User;
use Illuminate\Http\Request;
use ReflectionClass;
use Tests\TestCase;

/**
 * Regresi untuk katalog Product1..Product20 yang kini mewarisi
 * BaseProductController.
 *
 * Seluruh pengujian hanya membaca: tidak ada baris yang ditulis, diubah,
 * atau dihapus. User yang dipakai sengaja tidak disimpan ke database.
 */
class ProductCatalogTest extends TestCase
{
    /**
     * @return array
     */
    public function brandProvider()
    {
        $brands = [];
        for ($n = 1; $n <= 20; $n++) {
            $brands["product{$n}"] = [$n];
        }

        return $brands;
    }

    private function administrator()
    {
        $user = new User([
            'name' => 'Penguji Administrator',
            'email' => 'penguji-admin@contoh.test',
        ]);
        $user->role = 'administrator';

        return $user;
    }

    private function viewer()
    {
        $user = new User([
            'name' => 'Penguji Viewer',
            'email' => 'penguji-viewer@contoh.test',
        ]);
        $user->role = 'viewer';

        return $user;
    }

    private function controllerFor($n)
    {
        $class = "App\\Http\\Controllers\\Product{$n}Controller";

        return new $class;
    }

    private function readProperty($object, $name)
    {
        $property = (new ReflectionClass($object))->getProperty($name);
        $property->setAccessible(true);

        return $property->getValue($object);
    }

    private function callProtected($object, $method, array $args = [])
    {
        $reflection = (new ReflectionClass($object))->getMethod($method);
        $reflection->setAccessible(true);

        return $reflection->invokeArgs($object, $args);
    }

    private function datatableRequest($columnCount, $search = '', $start = 0, $length = 10)
    {
        $columns = [['data' => 'id']];
        for ($i = 1; $i <= $columnCount; $i++) {
            $columns[] = ['data' => 'data' . $i];
        }

        $request = Request::create('/list', 'POST', [
            'draw' => 1,
            'start' => $start,
            'length' => $length,
            'order' => [['column' => 0, 'dir' => 'asc']],
            'columns' => $columns,
            'search' => ['value' => $search],
        ]);
        $request->headers->set('X-Requested-With', 'XMLHttpRequest');

        return $request;
    }

    /**
     * Seluruh controller katalog mewarisi induk yang sama.
     *
     * @dataProvider brandProvider
     */
    public function test_controller_mewarisi_base_product_controller($n)
    {
        $this->assertInstanceOf(
            BaseProductController::class,
            $this->controllerFor($n),
            "Product{$n}Controller harus mewarisi BaseProductController"
        );
    }

    /**
     * Konfigurasi wajib terisi dan konsisten dengan model serta view.
     *
     * @dataProvider brandProvider
     */
    public function test_konfigurasi_merk_lengkap($n)
    {
        $controller = $this->controllerFor($n);

        $slug = $this->readProperty($controller, 'slug');
        $this->assertSame("product{$n}", $slug);

        $this->assertIsInt($this->readProperty($controller, 'brandId'));
        $this->assertNotSame('', $this->readProperty($controller, 'brandName'));

        $formColumns = $this->readProperty($controller, 'formColumns');
        $this->assertNotEmpty($formColumns, "formColumns product{$n} tidak boleh kosong");

        // model yang diturunkan dari slug harus benar-benar ada
        $modelClass = $this->callProtected($controller, 'modelClass');
        $this->assertTrue(class_exists($modelClass), "{$modelClass} tidak ditemukan");

        // setiap kolom form harus termasuk fillable pada model
        $fillable = (new $modelClass)->getFillable();
        foreach (array_keys($formColumns) as $column) {
            $this->assertContains(
                $column,
                $fillable,
                "Kolom '{$column}' tidak ada di fillable {$modelClass}"
            );
        }

        // kelas export yang diturunkan dari slug harus ada
        $exportClass = $this->callProtected($controller, 'exportClass');
        $this->assertTrue(class_exists($exportClass), "{$exportClass} tidak ditemukan");
    }

    /**
     * Halaman index tiap katalog bisa dirender oleh administrator.
     *
     * @dataProvider brandProvider
     */
    public function test_halaman_index_bisa_diakses_administrator($n)
    {
        $response = $this->actingAs($this->administrator())->get("/product{$n}");

        $response->assertStatus(200);
    }

    /**
     * Halaman index tetap bisa dibaca oleh viewer.
     *
     * @dataProvider brandProvider
     */
    public function test_halaman_index_tetap_terbaca_viewer($n)
    {
        $response = $this->actingAs($this->viewer())->get("/product{$n}");

        $response->assertStatus(200);
    }

    /**
     * Endpoint DataTables mengembalikan struktur yang diharapkan view.
     *
     * @dataProvider brandProvider
     */
    public function test_endpoint_datatables_mengembalikan_struktur_benar($n)
    {
        $controller = $this->controllerFor($n);
        $columns = $this->callProtected($controller, 'listColumnNames');
        $hidden = $this->readProperty($controller, 'hiddenRowKeys');

        $this->actingAs($this->administrator());

        $payload = json_decode(
            $controller->productlist($this->datatableRequest(count($columns))),
            true
        );

        $this->assertIsArray($payload, "product{$n}list harus mengembalikan JSON");
        foreach (['start', 'draw', 'iTotalRecords', 'iTotalDisplayRecords', 'aaData'] as $key) {
            $this->assertArrayHasKey($key, $payload, "kunci '{$key}' hilang pada product{$n}list");
        }

        $this->assertSame(1, $payload['draw']);
        $this->assertIsInt($payload['iTotalRecords']);

        if (empty($payload['aaData'])) {
            return;
        }

        $row = $payload['aaData'][0];
        $this->assertArrayHasKey('id', $row);
        $this->assertArrayHasKey('Action', $row);

        for ($i = 1; $i <= count($columns); $i++) {
            if (in_array($i, $hidden, true)) {
                $this->assertArrayNotHasKey(
                    'data' . $i,
                    $row,
                    "data{$i} product{$n} seharusnya disembunyikan"
                );

                continue;
            }

            $this->assertArrayHasKey(
                'data' . $i,
                $row,
                "data{$i} tidak ada pada baris product{$n}list"
            );
        }
    }

    /**
     * Tombol aksi pada grid dinonaktifkan untuk viewer dan aktif untuk
     * administrator.
     *
     * @dataProvider brandProvider
     */
    public function test_tombol_aksi_mengikuti_role($n)
    {
        $controller = $this->controllerFor($n);
        $columns = $this->callProtected($controller, 'listColumnNames');

        $this->actingAs($this->viewer());
        $viewerPayload = json_decode(
            $controller->productlist($this->datatableRequest(count($columns))),
            true
        );

        if (empty($viewerPayload['aaData'])) {
            $this->markTestSkipped("product{$n} tidak punya data untuk diuji");
        }

        $viewerAction = $viewerPayload['aaData'][0]['Action'];
        $this->assertStringContainsString('disabled', $viewerAction);
        $this->assertStringNotContainsString('onclick="conformdelete', $viewerAction);

        $controller = $this->controllerFor($n);
        $this->actingAs($this->administrator());
        $adminPayload = json_decode(
            $controller->productlist($this->datatableRequest(count($columns))),
            true
        );

        $adminAction = $adminPayload['aaData'][0]['Action'];
        $this->assertStringContainsString('onclick="conformdelete', $adminAction);
    }

    /**
     * Endpoint DataTables hanya melayani permintaan AJAX.
     *
     * @dataProvider brandProvider
     */
    public function test_endpoint_datatables_menolak_non_ajax($n)
    {
        $controller = $this->controllerFor($n);

        $request = Request::create('/list', 'POST', []);

        $this->actingAs($this->administrator());

        $this->assertNull($controller->productlist($request));
    }
}
